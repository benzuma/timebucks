<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\PaymentMethod;
use App\Models\RecentTransaction;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class TelegramTransactionMessageGenerator extends TelegramHelper
{
    public static function notify($type = null,  $amount = null, $address = null)
    {
        // return (new ToastNotificationHelper())->show($type,  $amount, $address);
    }


    public static function transactionMessage($transaction)
    {
        $message = "{$transaction->data['transactionId']} classified

{$transaction->data['amount']} Confirmed withdrawal to  {$transaction->data['name']} from {$transaction->data['country']}.

Appropriate method for the user is {$transaction->data['method']['name']}.

Delivered on {$transaction->telegram_date}.
Total delay time {$transaction->data['delay']}.

Watch to earn now {$transaction->data['videoLink']}
";

        error_log($message);

        return $message;
    }

    public static  function sendTransactionMessage($type = null,  $amount = null, $address = null)
    {
        $self = (new self);

        $country = $self->randomCountry();
        $name = $self->getRandomName($country);

        // dd($name);
        $typeText = $self->getTypeText($type);
        $addressText = $self->getEmailAddress($address);
        // $amountText = $self->getAmountText($amount, $typeText['type']);

        $method  =  $self->randomPaymentMethod($country['id']);
        // $method  =  PaymentMethod::first();
        $amounts = $self->getRandomAmount($country, $method);
        $randomVideo = Video::inRandomOrder()->first();

        $randomVideoLink = route('watch-video', ['id' => $randomVideo->code]);

        $amountText = $amounts['amountText'];

        $technology = fake()->boolean(60) ? 'Automatic' : 'Manual';
        $delay = fake()->numberBetween(15, 48) . ' Hours ' . fake()->numberBetween(0, 60) . ' Minutes';

        $flag = $country['flag'];
        $text = 'Approved ' . $typeText['text'] . ' ' . $amountText . ' ' . $addressText . ' (' . $method . ')';
        $savedData = $self->save($typeText, $addressText, $amountText, $method, $text, $flag, $country['name'], $country, $technology, $name, $delay, $randomVideoLink);

        self::sendMessage(self::transactionMessage($savedData));
        return $text;
    }

    public function getRandomName($country = null)
    {
        // $users = User::where('country_id', $country->id ?? null)->get();
        $filePath = storage_path('random_users.json');
        $jsonData = file_get_contents($filePath);
        $decodedData = json_decode($jsonData, true);
        $collection = collect($decodedData);

        // Define the flag URL you're looking for
        $flagUrl = $country->flag; // You can change this to any URL

        // Filter the collection to find the country with the matching flag
        $country = $collection->firstWhere('flag', $flagUrl);

        // Check if we found a country with the matching flag
        // if ($country) {
        // Get a random name from the 'names' array
        $randomName = collect($country['names'])->random();


        $firstname  =  explode(' ', collect($country['names'])->random())[0];

        return $firstname;
    }

    private function randomPaymentMethod($countryId)
    {
        $methods = PaymentMethod::get()->filter(function ($item, $key) use ($countryId) {
            return count($item['countries']) < 1 || in_array($countryId, $item['countries']);
        });

        $randomMethod = $methods->random();
        // dd($methods, $randomMethod->name);
        $randomMethod->name = strtolower($randomMethod['name']);
        return $randomMethod;
    }

    public function test($type = null,  $amount = null, $address = null)
    {
        $typeText = $this->getTypeText($type);
        $addressText = $this->getEmailAddress($address);
        $amountText = $this->getAmountText($amount, $typeText['type']);
        $method  =   PaymentMethod::inRandomOrder()->first()['name'];
        $country = $this->randomCountry();

        error_log($country);
        $flag = $country['flag'];
        $text = 'Approved ' . $typeText['text'] . ' ' . $amountText . ' ' . $addressText . ' (' . $method . ')';
        $savedData =    $this->save($typeText, $addressText, $amountText, $method, $text, $flag, $country['name']);
        // ToastNotificationBroadcast::dispatch($text, $savedData);

        // var_dump($savedData);
        // (new TelegramController())->sendMessage($savedData);


        RecentTransaction::find($savedData['id'])->delete();

        return $text;
    }

    private function getRandomAmount($country, $method)
    {

        // var_dump($method->countries);
        if (!$method->countries) {
            $data['amount'] = fake()->randomFloat(2, 750, 4000);
            $data['amountText'] = number_format($data['amount'], 2) . ' USD';
        } else {
            $data['amount'] = fake()->randomFloat(2, 750, 1500);
            $data['amountText'] = number_format(convertCurrency($data['amount'], 'USD', $country->currency)->amount, 2) . ' ' . $country->currency;
        }

        return $data;
    }


    // private function getAmountText($amount = null, $type)
    // {
    //     switch ($type) {
    //         case Transaction::PLAN_SUBSCRIPTION:
    //             $limit['min'] = 10000;
    //             $limit['max'] = 20000000;
    //             break;
    //         case Transaction::WITHDRAW:
    //             $limit['min'] = 500;
    //             $limit['max'] =  fake()->boolean(90) ? 2000 : 4000;
    //             break;
    //     }


    //     if (!$amount) {
    //         $amount = fake()->numberBetween($limit['min'], $limit['max']);
    //         if (Cache::has('recentWithdrawals')) {
    //             Cache::add('recentWithdrawals', $amount);
    //         } else {
    //             Cache::put('recentWithdrawals', $amount);
    //         }

    //         return '$' . number_format($amount);
    //     } else {
    //         if (Cache::has('recentWithdrawals')) {
    //             Cache::add('recentWithdrawals', $amount);
    //         } else {
    //             Cache::put('recentWithdrawals', $amount);
    //         }

    //         return number_format(((int) $amount)) . config('app.currency');
    //     }
    // }

    static function etherTransactions()
    {
        $apiKey = config('app.etherscan-api-key');
        $url = "https://api.etherscan.io/api";

        // Wallet address
        $walletAddress = "0xeba88149813bec1cccccfdb0dacefaaa5de94cb1";

        // API parameters
        $params = [
            'module' => 'account',
            'action' => 'txlist', // Fetch normal transactions
            'address' => $walletAddress,
            'startblock' => 0, // Start from the first block
            'endblock' => 99999999, // Up to the latest block
            'sort' => 'desc', // Get the latest transactions first
            'apikey' => $apiKey,
        ];

        // Make the HTTP request
        $response = Http::get($url, $params);

        // Parse the response
        $data = $response->json();

        // Filter for outgoing Ether transactions
        $outgoingEtherTransactions = array_filter($data['result'], function ($tx) use ($walletAddress) {
            return strtolower($tx['from']) === strtolower($walletAddress) // Sent from this wallet
                && $tx['input'] === '0x' // Ether transfer only
                && $tx['value'] > 0; // Non-zero Ether value
        });

        // Get the first 10 transactions
        $transactions = array_slice($outgoingEtherTransactions, 0, 50);

        // Add the amount in Ether for readability
        $transactions = array_map(function ($tx) {
            $data['time'] = Carbon::createFromTimestamp($tx['timeStamp']);
            $data['amount_in_ether'] = bcdiv($tx['value'], '1000000000000000000', 18); // Convert Wei to Ether
            $data['amount_in_usd'] = convertCurrency($data['amount_in_ether'], 'ETH', config('app.currency'))->amount;

            $data['to'] = $tx['to'];
            $data['hash'] = $tx['hash'];
            $data['formatedTime'] = $data['time']->format('jS  M Y H:i:s T');
            // $data['amount_in_usd']
            return $data;
        }, $transactions);




        $transactions = collect($transactions);

        $transactions = $transactions->filter(function ($item) {
            return $item != null && $item['time']->diffInSeconds(now()) < 60 * 50 && $item['amount_in_usd'] > 500 && $item['amount_in_usd'] < 3000;
        });


        return $transactions->first();
    }

    private function getTypeText($type)
    {

        $typeText = '';

        if (!$type) {
            $allowedTypes = [
                // Transaction::DEPOSIT,
                Transaction::WITHDRAW,
                // Transaction::WON_PROMO_CODE,
            ];

            $randomIndex = array_rand($allowedTypes);
            $type = $allowedTypes[$randomIndex];
        }


        switch ($type) {
            case Transaction::PLAN_SUBSCRIPTION:
                $typeText = 'deposit';
                break;
            case Transaction::WITHDRAW:
                $typeText = 'withdrawal';
                break;
                // case Transaction::WON_PROMO_CODE:
                //     $typeText = 'promo code winning';
                //     break;
        }

        return ['text' => $typeText, 'type' => $type];
    }

    private function getPhoneAddress($address = null)
    {
        if (!$address) {
            $countryCode = '+255';
            $phoneCode = (string) fake()->boolean(70) ? '7' : '1';
            $starterNumber = (string) fake()->numberBetween(10, 99);
            $blur = '×××';
            $numberEnding =  (string) fake()->numberBetween(100, 999);
            $addressText = $countryCode . $phoneCode . $starterNumber . $blur . $numberEnding;
        } else {
            if (substr($address, 0, 1) === "0") {
                $countryCode = '+255';
                $address = substr($address, 1);
                $starterNumber = substr($address, 0, 3);
                $blur = '×××';
                $numberEnding = substr($address, -3);
                $addressText = $countryCode . $starterNumber . $blur . $numberEnding;
            } else {
                $addressText = $address;

                if (substr($address, 0, 1) === "+") {
                    $address = substr($address, 1);
                    $starterNumber = '+' . substr($address, 0, 6);
                    $blur = '×××';
                    $numberEnding = substr($address, -3);
                    $addressText = $starterNumber . $blur . $numberEnding;
                } else {
                    $starterNumber = '+' . substr($address, 0, 6);

                    $blur = '×××';
                    $numberEnding = substr($address, -3);
                    $addressText = $starterNumber . $blur . $numberEnding;
                }
            }
        }

        return $addressText;
    }

    public function getEmailAddress($address = null)
    {
        if (!$address) {
            $fakeMail =  fake()->email();


            $emailDomains = [
                'gmail.com',
                'outlook.com',
                'yahoo.com',
                'icloud.com',
                'zoho.com',
            ];

            // Pick a random domain from the array
            $randomDomain = $emailDomains[array_rand($emailDomains)];


            [$name, $domain] =  explode('@', $fakeMail);
            $length = strlen($name);
            $midpoint = (int)($length / 2);

            $newName = substr($name, 0, $midpoint);
            $newName .= str_repeat('*', $length - $midpoint);

            $newEmail = $newName . '@' . $randomDomain;

            return $newEmail;
        } else {
            $fakeMail =  $address;

            [$name, $domain] =  explode('@', $fakeMail);
            $length = strlen($name);
            $midpoint = (int)($length / 2);

            $newName = substr($name, 0, $midpoint);
            $newName .= str_repeat('*', $length - $midpoint);

            $newEmail = $newName . '@' . $domain;

            return $newEmail;
        }
    }

    public static function night()
    {
        $now = Carbon::now();
        $nightStart = Carbon::createFromTime(0, 0, 0);
        $nightEnd = Carbon::createFromTime(4, 0, 0)->addDay();
        return $now->between($nightStart, $nightEnd);
    }

    private function transactionId()
    {
        return 'TN' . fake()->randomNumber(8);
    }


    private function  save(...$args)
    {
        $data = [];
        [$data['type'], $data['email'], $data['amount'], $data['method'], $data['text'], $data['flag'], $data['country'], $data['countryData'], $data['technology'], $data['name'], $data['delay'], $data['videoLink']] = $args;
        $data['type'] = $args[0]['text'];
        $data['transactionId'] = $this->transactionId();
        // dd($transaction);
        // dd($data);

        $transaction =   RecentTransaction::create([
            'data' => $data,
        ]);

        return $transaction;
    }

    private function randomCountry()
    {
        if (fake()->boolean(70)) {
            $country = User::select('countries.*', DB::raw('COUNT(users.id) as user_count'))
                ->join('countries', 'users.country_id', '=', 'countries.id')
                ->groupBy('countries.id') // Group by country ID instead of name
                ->orderByDesc('user_count')
                ->take(12)->inRandomOrder() // Assuming you want top 12 countries
                ->get();

            // if(!$country)

            if (count($country) < 1) {
                $country = Country::inRandomOrder()->firstOrFail();
            } else {
                $country = $country->random();
            }
        } else {
            $country =  Country::inRandomOrder()->firstOrFail();
        }


        return $country;
    }
}
