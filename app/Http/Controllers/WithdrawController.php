<?php

namespace App\Http\Controllers;

use App\Events\NewChatroomMessage;
use App\Http\Controllers\Helpers\TelegramHelper;
use App\Http\Controllers\Helpers\TelegramTransactionMessageGenerator;
use App\Models\Chatroom;
use App\Models\Comment;
use App\Models\Country;
use App\Models\PaymentMethod;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\User;
use Exception;
// use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WithdrawController extends Controller
{
    public function index(Request $request)
    {
        $defaultCountry = auth()->user()->country
            ?? Country::where('name', 'like', 'united states')->first();

        $selectedCountryId = $request->integer('country') ?: $defaultCountry?->id;
        $country = Country::find($selectedCountryId) ?? $defaultCountry;
        $selectedCountryId = $country?->id;

        $data['countries'] = Country::orderBy('name')->get(['id', 'name', 'currency', 'flag']);
        $data['country'] = $country;
        $data['selectedCountryId'] = $selectedCountryId;
        $data['countryCurrency'] = strtoupper($country->currency ?? 'USD') ?: 'USD';
        $data['localRate'] = $this->rateFor($data['countryCurrency']);
        $data['minWithdrawalUsd'] = (float) config('payout.min_withdrawal_usd', 750);
        $data['maxWithdrawalUsd'] = (float) config('payout.max_withdrawal_usd', 3000);
        $data['specialMinRatio'] = (float) config('payout.special_min_ratio', 0.9);
        $data['cryptoCoins'] = config('payout.crypto_coins', []);
        $data['cryptoIconBase'] = config('payout.crypto_icon_base');
        $data['brandIcons'] = config('payout.brand_icons', []);
        $data['brandIconBase'] = config('payout.brand_icon_base');

        $data['paymentMethods'] = PaymentMethod::where('is_available', 1)->get()->filter(function ($item) use ($selectedCountryId) {
            $ids = array_map('strval', $item->countries ?? []);

            return count($ids) < 1 || in_array((string) $selectedCountryId, $ids, true);
        })->values();

        $data['ipAddress'] = request()->ip();
        $data['orderNumber'] = fake()->randomNumber(8);
        $data['date'] = now()->format('d/m/Y');

        return view('pages.withdraw', compact('data'));
    }

    /**
     * How many units of the given currency equal 1 USD (Coinbase rate).
     */
    private function rateFor(?string $currency): float
    {
        $currency = strtoupper((string) $currency) ?: 'USD';

        if ($currency === 'USD') {
            return 1.0;
        }

        $rates = getRates();

        return isset($rates[$currency]) && (float) $rates[$currency] > 0
            ? (float) $rates[$currency]
            : 1.0;
    }

    public function withdrawCreditCard(Request $request)
    {

        $user = $request->user();
        $balance = (int) auth()->user()->account->balance;

        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'country' => 'required',
            'phone_number' => 'required',
            'id' => 'required',
            'purpose' => 'required',
            'amount' => "required|numeric|max:$balance|min:750",
        ], [

            'amount.max' => 'Your balance is below ' . $request->amount . '.',

        ]);


        if ($user->account->watch_time / 60 < 750) {
            return $this->handleWithxdrawalError();
        }


        // $commentedSoFar = Comment::query()
        //     ->where('user_id', auth()->id())
        //     ->whereNotNull('video_id')
        //     ->distinct()
        //     ->count('video_id');

        // if ($commentedSoFar < 10) {
        //     return back()->with('comment_requirement', true)->with('commented_so_far', $commentedSoFar);
        // }




        if (($user->account->watch_time / 60 >= 750) && $user->referrees->count() < 15) {
            return $this->handleWithxdrawalError();
        }

        // if (($user->account->watch_time / 60 >= 750) && ($user->referrees->count() >= 15) && ($user->referrees->sum('user.account.watch_time') / 60 < 1500)) {
        //     return $this->handleWithxdrawalError();
        // }

        // if ($user->account->watch_time / 60 >= 750 && $user->referrees->count() >= 15 && ($user->referrees->sum('user.account.watch_time') / 60 >= 1500) &&    ($user->referrees->where('completed', true)->count() < 10)) {
        //     return $this->handleWithxdrawalError();
        // }

        $user->account()->decrement('balance', $request->amount);

        Transaction::create([
            'data' => $request->all(),
            'amount' => $request->amount,
            'type' => Transaction::CARD_WITHDRAWAL,
            // 'payment_method_id' => $request->method,
            'status' => Transaction::PENDING,
            'user_id' => auth()->id(),
            // 'code' => $request->orderNumber,
            'address' => $request->address,
            'method' => config('app.name') . " CARD",
        ]);

        return back()->with('success', 'Your withdrawal request was sent successfully');
    }

    public function creditCardWithdrawal()
    {
        return view('pages.credit-card-withdrawal');
    }

    public function withdrawalMembership()
    {
        $data['user'] = auth()->user();

        // dd('dfddd');
        $data['plans'] = Plan::orderBy('amount', 'asc')->get();
        $data['latestWithdrawal'] = $data['user']->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->latest()->firstOrFail();
        $data['totalWithdrawal'] = $data['user']->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->sum('amount');


        // dd('djkdhjkd');
        return view('pages.withdrawal-class-and-membership', compact('data'));
    }

    public function submitWithdrawal(Request $request)
    {


        $method = PaymentMethod::find($request->method);

        if (!$method) {
            throw ValidationException::withMessages(['method' => 'Please select a valid method']);
        }

        // Cryptocurrency methods ask for a coin + wallet address instead of the
        // generic key/value detail fields.
        $isCrypto = strtolower((string) $method->family) === 'coin';

        $paymentMethodInputsValidation = [];
        if (!$isCrypto) {
            foreach ($method->inputs as $inputName => $type) {
                $name = str_replace(' ', '_', strtolower($inputName));
                $paymentMethodInputsValidation[$name] = 'required';
            }
        }

        $request->validate(
            [
                'firstname' => 'required|string',
                'method' => 'required',
                // 'post_code' => 'required',
                'lastname' => 'required|string',
                'amount' => 'nullable|numeric|min:0',
                'local_amount' => 'nullable|numeric|min:0',
                'address' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string|email',
                ...$paymentMethodInputsValidation
            ]
        );

        // Validate the cryptocurrency selection (coin + address).
        $cryptoCoin = null;
        $cryptoNetwork = null;
        $walletAddress = null;

        if ($isCrypto) {
            $coin = collect(config('payout.crypto_coins', []))
                ->firstWhere('symbol', strtoupper((string) $request->crypto_coin));

            if (!$coin) {
                throw ValidationException::withMessages(['crypto_coin' => 'Please choose a coin to withdraw.']);
            }

            // The address is "sensed" against the selected coin's own pattern.
            $rules = ['required', 'string', 'min:10'];
            if (!empty($coin['pattern'])) {
                $rules[] = 'regex:#' . $coin['pattern'] . '#';
            }

            $request->validate(
                ['wallet_address' => $rules],
                ['wallet_address.regex' => 'That does not look like a valid ' . $coin['symbol'] . ' (' . ($coin['network'] ?? '') . ') wallet address.']
            );

            $cryptoCoin = $coin['symbol'];
            $cryptoNetwork = $coin['network'] ?? null;
            $walletAddress = $request->wallet_address;
        }

        $user = $request->user();

        // Local methods let the user type the amount in their own currency; we
        // convert it with the live rate to debit the USD balance.
        $isLocalMethod = (bool) $method->is_local;
        $localCurrency = strtoupper((string) ($request->local_currency ?: $method->currency ?: ''));
        $localAmount = null;
        $rate = null;
        $usdAmount = round((float) $request->amount, 2);

        if ($isLocalMethod && $request->filled('local_amount')) {
            if (!$localCurrency) {
                $localCurrency = strtoupper((string) ($user->country->currency ?? 'USD'));
            }
            $rate = $this->rateFor($localCurrency);
            $localAmount = round((float) $request->local_amount, 2);
            $usdAmount = $rate > 0 ? round($localAmount / $rate, 2) : $localAmount;
        }

        $balance = (float) $user->account->balance;

        if ($usdAmount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Please enter a valid amount.']);
        }

        if ($balance < $usdAmount) {
            throw ValidationException::withMessages(['amount' => 'Your balance is below ' . number_format($usdAmount, 2) . ' USD.']);
        }

        // Global limits, narrowed by any per-method limit set in the admin panel.
        $globalMin = (float) config('payout.min_withdrawal_usd', 750);
        $globalMax = (float) config('payout.max_withdrawal_usd', 3000);
        $methodMin = (float) ($method->min_usd ?: 0);
        $methodMax = (float) ($method->max_usd ?: 0);

        if ($methodMax > 0 && $methodMax < $globalMin) {
            // "Special" rail: its ceiling is below the global minimum, so it is
            // accepted only within 90%-100% of that ceiling.
            $ratio = (float) config('payout.special_min_ratio', 0.9);
            $effectiveMin = round($methodMax * $ratio, 2);
            $effectiveMax = $methodMax;
        } else {
            $effectiveMin = max($globalMin, $methodMin);
            $effectiveMax = $methodMax > 0 ? min($globalMax, $methodMax) : $globalMax;

            if ($effectiveMax < $effectiveMin) {
                $effectiveMax = $effectiveMin;
            }
        }

        if ($usdAmount < $effectiveMin) {
            throw ValidationException::withMessages(['amount' => 'The minimum withdrawal for ' . $method->name . ' is ' . number_format($effectiveMin, 2) . ' USD.']);
        }

        if ($usdAmount > $effectiveMax) {
            throw ValidationException::withMessages(['amount' => 'The maximum withdrawal for ' . $method->name . ' is ' . number_format($effectiveMax, 2) . ' USD.']);
        }

        // if ($user->account->watch_time / 60 < 750) {
        //     return $this->handleWithxdrawalError();
        // }




        // $commentedSoFar = Comment::query()
        //     ->where('user_id', auth()->id())
        //     ->whereNotNull('video_id')
        //     ->distinct()
        //     ->count('video_id');

        // if ($commentedSoFar < 10) {
        //     return back()->with('comment_requirement', true)->with('commented_so_far', $commentedSoFar);
        // }



        // if (($user->account->watch_time / 60 >= 750) && $user->referrees->count() < 15) {
        //     return $this->handleWithxdrawalError();
        // }

        // if (($user->account->watch_time / 60 >= 750) && ($user->referrees->count() >= 15) && ($user->referrees->sum('user.account.watch_time') / 60 < 1500)) {
        //     return $this->handleWithxdrawalError();
        // }

        // if ($user->account->watch_time / 60 >= 750 && $user->referrees->count() >= 15 && ($user->referrees->sum('user.account.watch_time') / 60 >= 1500) &&    ($user->referrees->where('completed', true)->count() < 10)) {
        //     return $this->handleWithxdrawalError();
        // }

        $user->account()->decrement('balance', $usdAmount);

        $transaction = Transaction::create([
            'data' => array_merge($request->all(), [
                'usd_amount' => $usdAmount,
                'local_amount' => $localAmount,
                'local_currency' => $isLocalMethod ? $localCurrency : null,
                'exchange_rate' => $rate,
                'crypto_coin' => $cryptoCoin,
                'crypto_network' => $cryptoNetwork,
                'wallet_address' => $walletAddress,
            ]),
            'amount' => $usdAmount,
            'type' => Transaction::WITHDRAW,
            'payment_method_id' => $method->id,
            'status' => Transaction::PENDING,
            'user_id' => auth()->id(),
            'code' => $request->orderNumber,
            'address' => $request->address,
            'method' => $method->name,
        ]);



        dispatch(function () use ($transaction, $user) {
            $transaction = Transaction::find($transaction->id);
            $user = User::find($user->id);

            if (!$user->tickets->count()) {
                $amount = number_format($transaction->amount);
                $plansUrl = route('plans');
                $link =  "<a href='$plansUrl'> $plansUrl </a> ";
                $ticketMessage = "Hi {$user->name},

        We noticed you recently withdrew {$amount} USD on {$transaction['created_at']}. To complete this process and activate your account, please select a fund plan using the link below:

        $link

        Choosing a fund plan ensures platform security and enhances user experience. You can verify your account through USDT Wallet, Credit Card, Binance, Trust wallet or any other cryptocurrency.

        For assistance, our support team is here to help.

        Thanks!";
                $adminUser  = User::whereIn('email', config('app.superadmins'))->first();

                $user->tickets()->create(['subject' => 'Account activation and pending withdrawal processing'])->messages()->create([
                    'content' => $ticketMessage,
                    'attachments' =>  [],
                    'sent_by' => $adminUser->id,
                    'viewed' => false,
                ]);
            }
        })->delay(fake()->numberBetween(60 * 60 * 6, 60 * 60 * 10));


        try {

            $message = TelegramTransactionMessageGenerator::realWithdrawalMessage($transaction);

            TelegramHelper::sendMessage($message);


            $chatroom = Chatroom::create([
                'message' => $message,
                'sender_id' => 1000,
                'type' => Chatroom::SYSTEM,
                'sender_name' => '',
                'status' => Chatroom::APPROVED,

            ]);

            NewChatroomMessage::dispatch($chatroom);
        } catch (Exception $e) {
            report($e);
        }

        return back()->with('success', 'Your withdrawal request was sent successfully');
    }


    function withdrawalInformationAndApproval()
    {

        if (!session()->get('data') || !session()->get('data')['details']) {

            abort(404);
        }


        return view('withdrawal-information-and-approval');
    }

    function handleWithxdrawalError()
    {
        $request = request();
        $data['details']['firstname'] = $request->firstname;
        $data['details']['lastname'] = $request->lastname;

        $user = $request->user();

        $watchTime = number_format($user->account->watch_time / 60, 0);
        if ($user->account->watch_time / 60 < 750) {
            $data['details']['subject'] = "Withdrawal Attempt – Requirement Not Yet Met";
            $data['details']['content'] = "
Thank you for attempting to withdraw your video earnings. However, before your withdrawal can be processed, one of the conditions for earning withdrawal has not yet been met.

To help increase our market content, you need to accumulate a total watch time of at least 750 minutes of the sponsored videos provided by THE CIRCLE. Currently, your watch time is $watchTime minutes.

Once you reach the required watch time, your withdrawal will be eligible for approval. We encourage you to continue watching more of our sponsored videos to meet the goal.

If you have any questions, feel free to contact our support team for assistance.";

            return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
        }


        $referrees = ($user->referrees->count());
        if (($user->account->watch_time / 60 >= 750) && ($user->referrees->count() < 15)) {
            $data['details']['subject'] = 'Withdrawal Attempt – Referral Requirement Not Yet Met';
            $data['details']['content'] = "
Thank you for your continued participation and for attempting to withdraw your video earnings. While we’re glad to inform you that you have met the required watch time of 750 minutes, there is one additional condition you need to fulfill before your withdrawal can be processed.

To qualify for withdrawal, you need to have at least 15 direct invited referrals. Currently, you have $referrees referrals.

Please continue inviting others to join THE CIRCLE. Once you reach 15 direct referrals, your withdrawal will be eligible for approval.

If you have any questions or need assistance, don’t hesitate to contact our support team.";

            return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
        }

        if (($user->account->watch_time / 60 >= 750) && ($user->referrees->count() >= 15) && ($user->referrees->sum('user.account.watch_time') / 60 < 1500)) {
            $data['details']['subject'] = ' Referral Watch Time Requirement Not Yet Met';
            $data['details']['content'] = "
Thank you for attempting to withdraw your video earnings. We’re pleased to inform you that you have met both the 750 minutes of personal watch time and the requirement of 15 direct referrals. However, there is another condition that still needs to be fulfilled.

Your invited referrals must have a combined total watch time of at least 1500 minutes. Currently, the total watch time of your referrals is below this requirement.

Please encourage your referrals to continue watching our sponsored content. Once the required total watch time is met, your withdrawal will be eligible for approval.

If you need any assistance, feel free to reach out to our support team. We’re here to help you succeed on THE CIRCLE.
                    ";

            return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
        }

        if ($user->account->watch_time / 60 >= 750 && $user->referrees->count() >= 15 && ($user->referrees->sum('user.account.watch_time') / 60 >= 1500) &&    ($user->referrees->where('completed', true)->count() < 10)) {
            $data['details']['subject'] = 'Withdrawal Attempt – Active Viewer Requirement Not Yet Met';
            $data['details']['content'] = "
Thank you for attempting to withdraw your video earnings. We’re pleased to inform you that you have met the requirements for 750 minutes of personal watch time, 15 direct referrals, and a combined referral watch time of 1500 minutes. However, there is one more condition that needs to be fulfilled.

To proceed with your withdrawal, at least 10 of your referrals must have actively viewed our sponsored content. Currently, the number of active viewers among your referrals is below this requirement.

Please encourage your referrals to engage with more of our sponsored content. Once this condition is met, your withdrawal will be eligible for approval.

If you need assistance or have any questions, feel free to contact our support team. We’re here to help you succeed on THE CIRCLE.

";

            return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
        }

        return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
    }
}
