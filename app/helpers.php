<?php

use App\Http\Controllers\Helpers\CountryHelper;
use App\Models\Country;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;


function handleCorrections()
{
    if (!auth()->check()) {
        return;
    }

    $user = auth()->user();
    if (!$user->referral) {
        $user->referral()->create([
            'code' => fake()->randomNumber(8),
        ]);
    }



    if (!$user->account) {
        $user->account()->create();
    }



    if (!$user->uuid) {
        $user->update([
            'uuid' => Str::uuid()->toString(),
        ]);
    }
}

function ticketNotifications()
{
    if (auth()->check()) {
        $tickets = auth()->user()->tickets;
        $count = $tickets->where('not_viewed_by_user', true)->count();
        return $count + TicketNotification::where('status', true)->count();
    }
}

function convertUrlsToLinks($text)
{
    // Regular expression to find URLs
    $pattern = '/(https?:\/\/[^\s]+)/';

    // Replace URLs with anchor tags
    $replacement = '<a href="$1" target="_blank">$1</a>';

    return preg_replace($pattern, $replacement, $text);
}

function getCurrencyRates($currency = 'KES')
{
    $data = [];
    $rates = getRates();
    $currencyRate = $rates[$currency];

    foreach ($rates as $key => $rate) {
        $data[$key] = $rate / $currencyRate;
    }

    return $data;
}


function userCurrency()
{
    return auth()->user()->country->currency ?? 'USD';
}

function userConversionRate()
{
    return (float) getRates()[userCurrency()];
}

function convertCurrency($amount, $from, $to)
{

    $rates = getCurrencyRates(strtoupper($from));

    return (object) [
        'constant' => (float) $rates[strtoupper($to)] ?? 1,
        'currency' => $to,
        'amount' => $amount * (float) $rates[strtoupper($to)]
    ];
}



function getRates()
{
    $rates = Cache::get('rates');
    if ($rates == null) {
        $rates = CountryHelper::getRates();
        Cache::put('rates', $rates);
    }

    return $rates;
}


function setUserCountry()
{

    try {

        if (auth()->check() && !auth()->user()->ip_address) {
            User::find(auth()->id())->update(['ip_address' => request()->ip()]);
        }


        if (auth()->check()) {
            $response = Http::get('http://ip-api.com/json/' . request()->ip());
            $country =  Country::where('name', 'like', '%' . (isset($response->json()['country']) ? $response->json()['country'] : 'heheh') . '%')->first();

            if ($country) {
                User::find(auth()->id())->update(['ip_address' => request()->ip(), 'country_id' => $country['id'] ?? null]);
            }
        }
    } catch (Exception $e) {
        return false;
    }
}
