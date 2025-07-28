<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CountryHelper extends Controller
{
    public function __invoke()
    {
        // Country::truncate();

        if (Country::count() > 0) {
            return Country::get();
        }

        $data = Cache::get('api');
        if (!$data) {
            $response = Http::withOptions([
                'verify' => false,  // Disable SSL certificate verification
            ])->get('https://restcountries.com/v3.1/all?fields=name,flags,currencies');
            // $response =  Http::get('https://restcountries.com/v3.1/all?fields=name,flags,currencies');
            // dd($response);

            Cache::put('api', $response->json());
            $data = Cache::get('api');

            // dd($response);
        }

        foreach ($data as $item) {
            if ($item['currencies']) {

                $countryData = [
                    'currency' => array_keys($item['currencies'])[0],
                    'flag' => $item['flags']['svg'],
                    'name' => $item['name']['common']
                ];

                Country::create($countryData);
            }
        }

        return Country::get();
    }



    public static function getRates()
    {
        $url = "https://api.coinbase.com/v2/exchange-rates?currency=USD";
        $response =  Http::get($url)->json();
        $rates = $response['data']['rates'];
        return $rates;
    }

    public static function updateFlagsToPng()
    {
        // if (Country::count() > 0) {
        //     return Country::get();
        // }

        $data = Cache::get('api');
        if (!$data) {
            $response =  Http::get('https://restcountries.com/v3.1/all?fields=name,flags,currencies');
            Cache::put('api', $response->json());
            $data = Cache::get('api');
        }


        foreach ($data as $item) {
            if ($item['currencies']) {

                // $countryData = [
                //     'currency' => array_keys($item['currencies'])[0],
                //     'flag' => $item['flags']['svg'],
                //     'name' => $item['name']['common']
                // ];

                Country::where('name', $item['name']['common'])->update(['flag' => $item['flags']['png']]);
            }
        }

        return Country::get();
    }

    public static function handleUserAddress($id = null)
    {
        $id = $id ?? auth()->id();


        if ($id) {

            dispatch(function () use ($id) {
                $user = User::where('id', $id)->first();
                if (!$user->address) {
                    $response = Http::get("https://ipinfo.io/{$user->ip_address}?token=" . config('app.ipinfo-api-key'));
                    $address = $user->address()->create([
                        'data' => $response->json(),
                    ]);

                    $user->address = $address;
                }
            });
        }
    }
}
