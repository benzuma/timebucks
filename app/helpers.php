<?php

use App\Http\Controllers\Helpers\CountryHelper;
use Illuminate\Support\Facades\Cache;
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


function userCurrency()
{
    return auth()->user()->country->currency ?? 'USD';
}

function userConversionRate()
{
    return (float) getRates()[userCurrency()];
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
