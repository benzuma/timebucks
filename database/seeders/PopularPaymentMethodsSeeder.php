<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

/**
 * Seeds a Nocturne-style catalogue of payout methods.
 *
 * It (1) enriches the methods that already exist with a currency, a "family"
 * (bank / mobile / wallet / coin / card), a local-currency flag, correct input
 * fields and limits, and (2) guarantees that EVERY country has at least one
 * country-specific local payout rail so the withdrawal form can be scoped per
 * country and paid out in the local currency.
 *
 * The seeder is idempotent - it can be re-run safely (use the "Reload popular
 * methods" action in the admin panel or `php artisan db:seed --class=...`).
 */
class PopularPaymentMethodsSeeder extends Seeder
{
    /** Only the fields each method actually needs, per family: label => input type. */
    public const FIELDS = [
        'bank' => [
            'Account Holder Name' => 'text',
            'Account Number' => 'text',
            'Bank Name' => 'text',
        ],
        'bank_iban' => [
            'Account Holder Name' => 'text',
            'IBAN' => 'text',
            'Bank Name' => 'text',
        ],
        'mobile' => [
            'Account Holder Name' => 'text',
            'Mobile Money Number' => 'text',
        ],
        'wallet' => [
            'Account Email' => 'email',
        ],
        'exchange' => [
            'Account ID' => 'text',
            'Account Holder Name' => 'text',
        ],
        'card' => [
            'Card Holder Name' => 'text',
            'Card Number' => 'text',
            'Expiry (MM/YY)' => 'text',
        ],
        // Cryptocurrency collects a coin + wallet address through the dedicated
        // coin picker, so it needs no key/value fields here.
        'coin' => [],
    ];

    /** Default instructions per family. */
    public const INSTRUCTIONS = [
        'bank' => '<p>Provide the bank account where you want to receive your payout. The account holder name must match your verified name. Bank transfers are usually completed within 3&ndash;7 business days.</p>',
        'mobile' => '<p>Enter the mobile money number registered in your own name. Payouts are usually received within 24 hours.</p>',
        'wallet' => '<p>Enter the email address linked to your wallet. Make sure the account name matches your verified name.</p>',
        'coin' => '<p>Choose the coin you want to be paid in, then paste your wallet address. Always double-check the network &mdash; funds sent to the wrong network cannot be recovered.</p>',
        'card' => '<p>Enter the card registered in your own name. Card payouts may take 3&ndash;7 business days to reflect.</p>',
    ];

    /** Nicer local-bank rail names for major payout markets. */
    private const BANK_NAMES = [
        'united states' => 'ACH Bank Transfer',
        'united kingdom' => 'Faster Payments',
        'germany' => 'SEPA Bank Transfer',
        'france' => 'SEPA Bank Transfer',
        'spain' => 'SEPA Bank Transfer',
        'italy' => 'SEPA Bank Transfer',
        'netherlands' => 'SEPA Bank Transfer',
        'portugal' => 'SEPA Bank Transfer',
        'ireland' => 'SEPA Bank Transfer',
        'belgium' => 'SEPA Bank Transfer',
        'austria' => 'SEPA Bank Transfer',
        'finland' => 'SEPA Bank Transfer',
        'greece' => 'SEPA Bank Transfer',
        'canada' => 'Interac e-Transfer',
        'australia' => 'PayID Bank Transfer',
        'india' => 'UPI Bank Transfer',
        'brazil' => 'PIX',
        'mexico' => 'SPEI',
        'nigeria' => 'NGN Bank Transfer',
        'south africa' => 'Instant EFT',
        'philippines' => 'InstaPay',
    ];

    /** Families that settle in the user's local currency. */
    private const LOCAL_FAMILIES = ['bank', 'mobile'];

    /** Global withdrawal bounds (see config/payout.php). */
    private const MIN_USD = 750;
    private const MAX_USD = 3000;

    /** Method names treated as the single curated cryptocurrency rail. */
    private const CRYPTO_METHODS = ['Cryptocurrency', 'USDT (Tron Network)'];

    public function run(): void
    {
        $countries = Country::withoutGlobalScopes()->get();
        $byId = $countries->keyBy('id');

        $methods = PaymentMethod::withoutGlobalScopes()->get();

        // 1. Enrich everything that already exists (also fixes misclassified rows).
        foreach ($methods as $method) {
            $this->enrich($method, $byId);
        }

        // Country ids that already have a country-specific local (bank/mobile) rail.
        $covered = [];
        foreach ($methods as $method) {
            $family = $method->getRawOriginal('family') ?: $this->inferFamily($method);
            if (!in_array($family, self::LOCAL_FAMILIES, true)) {
                continue;
            }
            foreach ($method->countries ?? [] as $id) {
                $covered[(string) $id] = true;
            }
        }

        // 2. Guarantee every country has at least one country-specific local rail.
        foreach ($countries as $country) {
            if (isset($covered[(string) $country->id])) {
                continue;
            }
            $this->createLocalRail($country);
            $covered[(string) $country->id] = true;
        }
    }

    /**
     * Normalise a method's family, currency, local flag, limits and fields.
     */
    private function enrich(PaymentMethod $method, $byId): void
    {
        $family = $method->getRawOriginal('family') ?: $this->inferFamily($method);

        // Curated corrections.
        if (in_array($method->name, self::CRYPTO_METHODS, true)) {
            $family = 'coin';
        }
        if ($method->name === 'Binance') {
            $family = 'wallet'; // an exchange rail, not a coin wallet
        }

        // The USDT rail is superseded by the coin picker on the crypto method.
        $retire = $method->name === 'USDT (Tron Network)';

        $currency = $method->getRawOriginal('currency');
        $ids = array_values($method->countries ?? []);
        if (!$currency && count($ids) === 1 && isset($byId[$ids[0]])) {
            $currency = strtoupper($byId[$ids[0]]->currency ?: '') ?: null;
        }

        // A method is "local" when it always settles in the user's own currency.
        $isLocal = false;
        if (in_array($family, self::LOCAL_FAMILIES, true)) {
            $isLocal = $currency === null || $currency !== 'USD';
        }
        if ($family === 'wallet' && $currency && $currency !== 'USD') {
            $isLocal = true;
        }
        if ($family === 'coin' || $family === 'card') {
            $isLocal = false;
        }

        // Recommended limits for this specific method (bounded by the global range).
        [$limitMin, $limitMax] = $this->limitsFor($method->name, $family);

        $updates = [
            'family' => $family,
            'currency' => $currency,
            'is_local' => $isLocal,
        ];

        if ($limitMax < self::MIN_USD) {
            // "Special" rail: its natural ceiling sits below the global minimum,
            // so it stays available but only within 90%-100% of that ceiling.
            $ratio = (float) config('payout.special_min_ratio', 0.9);
            $updates['min_usd'] = round($limitMax * $ratio, 2);
            $updates['max_usd'] = $limitMax;
        } else {
            $updates['min_usd'] = max(self::MIN_USD, $limitMin);
            $updates['max_usd'] = min(self::MAX_USD, $limitMax);
        }

        // Every popular rail is offered; only the superseded USDT rail is retired.
        $updates['is_available'] = !$retire;

        if ($method->getRawOriginal('fee_usd') === null) {
            $updates['fee_usd'] = 0;
        }
        if ($method->getRawOriginal('fee_pct') === null) {
            $updates['fee_pct'] = 0;
        }

        // Only request the fields each method actually needs.
        if ($family === 'coin') {
            $updates['parameter'] = self::FIELDS['coin'];
        } elseif ($family === 'bank') {
            $updates['parameter'] = strtoupper((string) $currency) === 'EUR'
                ? self::FIELDS['bank_iban']
                : self::FIELDS['bank'];
        } elseif ($family === 'card') {
            $updates['parameter'] = self::FIELDS['card'];
        } elseif ($family === 'mobile') {
            $updates['parameter'] = self::FIELDS['mobile'];
        } elseif ($family === 'wallet') {
            $updates['parameter'] = $method->name === 'Binance'
                ? self::FIELDS['exchange']
                : self::FIELDS['wallet'];
        }

        $method->forceFill($updates)->saveQuietly();
    }

    private function createLocalRail(Country $country): void
    {
        $currency = strtoupper($country->currency ?: 'USD');
        $name = self::BANK_NAMES[$this->key($country->name)] ?? 'Local Bank Transfer';

        $alreadyExists = PaymentMethod::withoutGlobalScopes()
            ->where('name', $name)
            ->where('countries', json_encode([$country->id]))
            ->exists();

        if ($alreadyExists) {
            return;
        }

        PaymentMethod::create([
            'name' => $name,
            'family' => 'bank',
            'currency' => $currency,
            'countries' => [$country->id],
            'parameter' => $currency === 'EUR' ? self::FIELDS['bank_iban'] : self::FIELDS['bank'],
            'instructions' => self::INSTRUCTIONS['bank'],
            'is_available' => true,
            'is_local' => $currency !== 'USD',
            'min_usd' => self::MIN_USD,
            'max_usd' => self::MAX_USD,
            'fee_usd' => 0,
            'fee_pct' => 0,
        ]);
    }

    private function inferFamily(PaymentMethod $method): string
    {
        $name = strtolower((string) $method->name);
        $keys = strtolower(implode(' ', array_keys($method->parameter ?? [])));

        if (str_contains($name, 'card') || preg_match('/cvv|expir|card number/', $keys)) {
            return 'card';
        }
        if (preg_match('/usdt|btc|bitcoin|tron|crypto|binance|coin|ethereum|network|trust ?wallet/', $name)) {
            return 'coin';
        }
        if (preg_match('/paypal|skrill|payoneer|venmo|paylib|whish/', $name)) {
            return 'wallet';
        }
        if (preg_match('/iban|\bbank\b/', $keys) || preg_match('/\bbank\b|n26/', $name)) {
            return 'bank';
        }
        if (preg_match('/address|wallet/', $keys) && !str_contains($keys, 'email')) {
            return 'coin';
        }

        return 'mobile';
    }

    private function key(?string $name): string
    {
        $name = strtolower(trim((string) $name));
        $name = str_replace(['&', "'", '’', ',', '.', '-'], ' ', $name);

        return trim(preg_replace('/\s+/', ' ', $name));
    }

    /**
     * Recommended [min, max] USD limits for a method, from config/payout.php.
     * Falls back to the family default, then to the global bounds.
     */
    private function limitsFor(string $name, string $family): array
    {
        $key = preg_replace('/[^a-z0-9]/', '', strtolower($name));

        $methodLimit = config('payout.method_limits.' . $key);
        if (is_array($methodLimit)) {
            return [(float) $methodLimit['min'], (float) $methodLimit['max']];
        }

        $familyLimit = config('payout.family_limits.' . $family);
        if (is_array($familyLimit)) {
            return [(float) $familyLimit['min'], (float) $familyLimit['max']];
        }

        return [self::MIN_USD, self::MAX_USD];
    }
}
