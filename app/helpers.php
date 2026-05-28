<?php

use App\Http\Controllers\Helpers\CountryHelper;
use App\Http\Controllers\Helpers\ModalsHelper;
use App\Models\Country;
use App\Models\TicketNotification;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

if (!function_exists('handleCorrections')) {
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
}

if (!function_exists('activeAgent')) {

    function activeAgent()
    {
        return cache()->get('activeAgent') ?? fake()->randomElement(config('app.ticket-agent-names'));
    }
}




if (!function_exists('ticketNotifications')) {

    function ticketNotifications()
    {
        if (auth()->check()) {
            $tickets = auth()->user()->tickets;
            $count = $tickets->where('not_viewed_by_user', true)->count();
            return $count + TicketNotification::where('status', true)->count();
        }
    }
}



if (!function_exists('convertUrlsToLinks')) {
    function convertUrlsToLinks($text)
    {
        // Regular expression to find URLs
        $pattern = '/(https?:\/\/[^\s]+)/';

        // Replace URLs with anchor tags
        $replacement = '<a href="$1" target="_blank">$1</a>';

        return preg_replace($pattern, $replacement, $text);
    }
}

if (!function_exists('getCurrencyRates')) {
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
}


if (!function_exists('userCurrency')) {
    function userCurrency()
    {
        return auth()->user()->country->currency ?? 'USD';
    }
}


if (!function_exists('userCountryName')) {
    function userCountryName()
    {
        return auth()->user()->country->name ?? '';
    }
}

if (!function_exists('userConversionRate')) {
    function userConversionRate()
    {
        return (float) getRates()[userCurrency()];
    }
}

if (!function_exists('convertCurrency')) {
    function convertCurrency($amount, $from, $to)
    {

        $rates = getCurrencyRates(strtoupper($from));

        return (object) [
            'constant' => (float) $rates[strtoupper($to)] ?? 1,
            'currency' => $to,
            'amount' => $amount * (float) $rates[strtoupper($to)]
        ];
    }
}


if (!function_exists('getRates')) {
    function getRates()
    {
        $rates = Cache::get('rates');
        if ($rates == null) {
            $rates = CountryHelper::getRates();
            Cache::put('rates', $rates);
        }

        return $rates;
    }
}


if (!function_exists('setUserCountry')) {
    function setUserCountry()
    {

        try {

            if (auth()->check() && !auth()->user()->ip_address) {
                User::find(auth()->id())->update(['ip_address' => request()->ip()]);
            }


            // if (auth()->check() && !auth()->user()->country_id) {
            //     $response = Http::get('http://ip-api.com/json/' . request()->ip());
            //     $country =  Country::where('flag', 'like', 'https://flagcdn.com/' . (isset($response->json()['country']) ? strtolower($response->json()['countryCode']) : 'us') . '.svg')->first();


            //     if ($country) {
            //         User::find(auth()->id())->update(['ip_address' => request()->ip(), 'country_id' => $country['id'] ?? null]);
            //     }
            // }


            if (auth()->check() && !auth()->user()->country_id) {
                $response = Http::get('http://ip-api.com/json/' . request()->ip());
                $country =  Country::where('flag', 'like', 'https://flagcdn.com/' . (isset($response->json()['country']) ? strtolower($response->json()['countryCode']) : 'us') . '.svg')->first();


                if ($country) {
                    User::find(auth()->id())->update(['ip_address' => request()->ip(), 'country_id' => $country['id'] ?? null]);
                }
            }
        } catch (Exception $e) {
            return false;
        }
    }
}




function activeModal()
{
    return  ModalsHelper::activeDashboardModal();
}


function hasWebPush()
{
    return request()->user()->sw;
}


function hasCompletedReferrals($user = null)
{
    $user = $user ?? auth()->user();
    $userCountry = $user->country;
    $referrees = $user->referrees();
    if ($referrees->count() < 20) {


        $crossCountryCount = $referrees
            ->whereHas('user.country', function ($q) use ($userCountry) {
                $q->whereNotNull('id')          // change "country" to your column name
                    ->where('id', '!=', $userCountry->id); // change "id" to the column name of the country ID
            })
            ->count();



        return [
            'completed' => false,
            'remainingOtherCountry' => 5 - $crossCountryCount,
            'remainingSameCountry' => 20 - $referrees->count(),
        ];
    } else {
        return [
            'completed' => true,
        ];
    }
}


if (!function_exists('hasWithdrawal')) {
    function hasWithdrawal($user = null)
    {

        if (!auth()->check()) {
            return false;
        }

        $user = $user ?? auth()->user();

        return $user->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->exists();
    }
}
