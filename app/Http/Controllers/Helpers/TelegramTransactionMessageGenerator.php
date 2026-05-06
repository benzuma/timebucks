<?php

namespace App\Http\Controllers\Helpers;

use App\Events\NewChatroomMessage;
use App\Http\Controllers\Controller;
use App\Models\Chatroom;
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
use Mockery\Generator\Method;

class TelegramTransactionMessageGenerator extends TelegramHelper
{

    private $country;
    private $etherTransaction;

    public static function notify($type = null,  $amount = null, $address = null)
    {
        // return (new ToastNotificationHelper())->show($type,  $amount, $address);
    }


    private function transactionMessage($transaction)
    {

        // dd($transaction->data['method']);
        $additionalEtherText =  $this->etherTransaction ? "
Details of the Etherium transaction
Transaction hash: {$this->etherTransaction['hash']}

Sending address: {$this->etherTransaction['from']}

Received addrss: {$this->etherTransaction['to']}

Confirmation link: {$this->etherTransaction['url']}
" : null;


        $message = "⏳ *Withdrawal Request Under Review* — Transaction ID: {$transaction->data['transactionId']}

Your withdrawal request has been received and is currently under review.

    💰 *Amount:* {$transaction->data['amount']}
    👤 *Recipient Name:* {$transaction->data['name']}
    🌍 *Country of Origin:* {$transaction->data['country']}
    💳 *Payment Method:* {$transaction->data['method']['name']}

📅 Date: {$transaction->telegram_date}
⏱ Expected Processing Delay: {$transaction->data['delay']}

🎬 *Continue earning by watching:* {$transaction->data['videoLink']}";

        // {$additionalEtherText}


        //         $message = "{$transaction->data['transactionId']} classified: New Pending Withdrawal

        // {$transaction->data['amount']} Confirmed withdrawal to  {$transaction->data['name']} from {$transaction->data['country']}.

        // Appropriate method for the user is {$transaction->data['method']['name']}.

        // Delivered on {$transaction->telegram_date}.
        // Total delay time {$transaction->data['delay']}.
        // $additionalEtherText

        // Watch to earn now {$transaction->data['videoLink']}
        // ";

        error_log($message);

        return $message;
    }

    public static function realWithdrawalMessage($transaction)
    {

        $randomVideo = Video::inRandomOrder()->first();



        // $randomVideoLink = route('watch-video', ['id' => $randomVideo->code]);
        $randomVideoLink = config('app.url') . '/watch-video/' . $randomVideo->code;
        $delay = fake()->numberBetween(15, 48) . ' Hours ' . fake()->numberBetween(0, 60) . ' Minutes';

        $message = "⏳ *New Withdrawal Request Under Review* — Transaction ID: TN{$transaction->fake_id}

        A new withdrawal request has been successfully initiated.

            💰 *Amount:* {$transaction->amount}
            👤 *Recipient Name:* {$transaction->user->name}
            🌍 *Country of Origin:* {$transaction->user->country->name}
            💳 *Payment Method:* {$transaction->method}

        📅 Date: {$transaction->telegram_date}
        ⏱ Expected Processing Delay: {$delay}

        🎬 *Continue earning by watching:* {$randomVideoLink}";

        return $message;
    }

    public static  function sendTransactionMessage($type = null,  $amount = null, $address = null)
    {
        $self = (new self);

        $country = $self->randomCountry();
        $name = $self->getRandomName($country);
        $typeText = $self->getTypeText($type);
        $addressText = $self->getEmailAddress($address);
        // $etherTransaction = $self->etherTransactions() ?? null;
        $etherTransaction = null;

        if ($etherTransaction) {
            $method = PaymentMethod::where('name', 'like', "%crypto%")->first();
        } else {
            $method  =  $self->randomPaymentMethod($country['id']);
        }

        $amounts = $etherTransaction ? $etherTransaction['amounts'] : $self->getRandomAmount($country, $method);
        $randomVideo = Video::inRandomOrder()->first();

        $randomVideoLink = route('watch-video', ['id' => $randomVideo->code]);

        $amountText = $amounts['amountText'];

        $technology = fake()->boolean(60) ? 'Automatic' : 'Manual';
        $delay = fake()->numberBetween(15, 48) . ' Hours ' . fake()->numberBetween(0, 60) . ' Minutes';

        $flag = $country['flag'];
        $text = 'Approved ' . $typeText['text'] . ' ' . $amountText . ' ' . $addressText . ' (' . $method . ')';
        $savedData = $self->save($typeText, $addressText, $amountText, $method, $text, $flag, $country['name'], $country, $technology, $name, $delay, $randomVideoLink, RecentTransaction::PENDING);



        $message = $self->transactionMessage($savedData);
        $chatroom = Chatroom::create([
            'message' => $message,
            'sender_id' => 1000,
            'type' => Chatroom::SYSTEM,
            'sender_name' => '',
            'status' => Chatroom::APPROVED,

        ]);
        self::sendMessage($message);

        NewChatroomMessage::dispatch($chatroom);

        return $text;
    }

    static function approveRecentTransactions()
    {
        $transaction = RecentTransaction::where('status', RecentTransaction::PENDING)
            ->inRandomOrder()
            ->first();
        $transaction->status = RecentTransaction::COMPLETED;
        $transaction->save();
        $randomVideo = Video::inRandomOrder()->first();

        $randomVideoLink = route('watch-video', ['id' => $randomVideo->code]);


        $data = $transaction['data'];

        $message = "✅ *Withdrawal Approved* — Transaction ID: {$transaction->data['transactionId']}

Your withdrawal request has been reviewed and approved. The payment has been processed successfully.

    💰 *Amount:* {$transaction->data['amount']}
    👤 *Recipient Name:* {$transaction->data['name']}
    🌍 *Country of Origin:* {$transaction->data['country']}
    💳 *Payment Method:* {$transaction->data['method']['name']}

📅 Date: {$transaction->delivered_at}

🎬 *Continue earning by watching:* {$randomVideoLink}";

        $chatroom = Chatroom::create([
            'message' => $message,
            'sender_id' => 1000,
            'type' => Chatroom::SYSTEM,
            'sender_name' => '',
            'status' => Chatroom::APPROVED,

        ]);

        self::sendMessage($message);


        NewChatroomMessage::dispatch($chatroom);
    }

    public function getRandomName($country = null)
    {


        $country = $country ?? Country::inRandomOrder()->first();
        $filePath = storage_path('random_users.json');
        $jsonData = file_get_contents($filePath);
        $decodedData = json_decode($jsonData, true);
        $collection = collect($decodedData);

        $flagUrl = $country->flag; // You can change this to any URL

        $country = $collection->firstWhere('flag', $flagUrl);

        $names = collect($country['names']);

        $firstname  =  null;
        for ($i = 0; $i < 20; $i++) {
            $nameParts = explode(' ', $names->random());
            if (count($nameParts) > 1) {
                $firstname = $nameParts[1];
                break;
            }
        }

        $secondName = null;
        for ($i = 0; $i < 20; $i++) {
            $nameParts = explode(' ', $names->random());
            if (count($nameParts) > 1) {
                $secondName = $nameParts[1];
                break;
            }
        }

        // dd($firstname);
        return  fake()->boolean(fake()->numberBetween(20, 80)) ? $firstname : $firstname . ' ' . $secondName;

        // // $users = User::where('country_id', $country->id ?? null)->get();
        // $filePath = storage_path('random_users.json');
        // $jsonData = file_get_contents($filePath);
        // $decodedData = json_decode($jsonData, true);
        // $collection = collect($decodedData);

        // // Define the flag URL you're looking for
        // $flagUrl = $country->flag; // You can change this to any URL

        // $country = $collection->firstWhere('flag', $flagUrl);

        // $randomName = collect($country['names'])->random();


        // $firstname  =  explode(' ', collect($country['names'])->random())[0];

        // return $firstname;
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
        // $typeText = $this->getTypeText($type);
        // $addressText = $this->getEmailAddress($address);
        // // $amountText = $this->getAmountText($amount, $typeText['type']);
        // $method  =   PaymentMethod::inRandomOrder()->first()['name'];
        // $country = $this->randomCountry();

        // error_log($country);
        // $flag = $country['flag'];
        // $text = 'Approved ' . $typeText['text'] . ' ' . $amountText . ' ' . $addressText . ' (' . $method . ')';
        // $savedData =    $this->save($typeText, $addressText, $amountText, $method, $text, $flag, $country['name']);
        // ToastNotificationBroadcast::dispatch($text, $savedData);

        // var_dump($savedData);
        // (new TelegramController())->sendMessage($savedData);


        // RecentTransaction::find($savedData['id'])->delete();

        // return $text;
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



    public function etherTransactions()
    {
        $apiKey = config('app.etherscan-api-key');
        $url = "https://api.etherscan.io/v2/api?chainid=1";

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

        $countryCurrency = strtolower($this->country->currency);

        $etheriumRates = Http::get("https://api.coingecko.com/api/v3/simple/price?ids=ethereum&vs_currencies=$countryCurrency,usd")->json()['ethereum'];
        // dd($etheriumRates['ethereum']);

        $data = $response->json();

        // dd($countryCurrency, $data);
        // Filter for outgoing Ether transactions
        $outgoingEtherTransactions = array_filter($data['result'], function ($tx) use ($walletAddress) {
            return strtolower($tx['from']) === strtolower($walletAddress) // Sent from this wallet
                && $tx['input'] === '0x' // Ether transfer only
                && $tx['value'] > 0; // Non-zero Ether value
        });

        // Get the first 10 transactions
        $transactions = array_slice($outgoingEtherTransactions, 0, 50);

        // Add the amount in Ether for readability
        $transactions = array_map(function ($tx) use ($etheriumRates, $countryCurrency) {
            $data['time'] = Carbon::createFromTimestamp($tx['timeStamp']);
            $data['amount_in_ether'] = bcdiv($tx['value'], '1000000000000000000', 18); // Convert Wei to Ether
            $data['amount_in_usd'] = $data['amount_in_ether'] * $etheriumRates['usd'];

            $data['to'] = $tx['to'];
            $data['from'] = $tx['from'];
            $data['hash'] = $tx['hash'];
            $data['formatedTime'] = $data['time']->format('jS  M Y H:i:s T');

            $data['url'] = 'https://etherscan.io/tx/' .   $data['hash'];

            $data['amounts'] = [
                'amount' => $data['amount_in_ether'],
                'amountText' => number_format($data['amount_in_ether'], 2) . 'ETH' . " (" . number_format($data['amount_in_ether'] * $etheriumRates['usd'], 2) . "USD)",
            ];

            return $data;
        }, $transactions);


        $transactions = collect($transactions);

        $transactions = $transactions->filter(function ($item) {
            return $item != null && $item['time']->diffInSeconds(now()) < 60 * 2 && $item['amount_in_usd'] > 500 && $item['amount_in_usd'] < 3000;
        });

        $transaction = $transactions->first();

        if (!$transaction) {
            return  null;
        }

        $transactionExists = RecentTransaction::where('data', 'like', "%{$transaction['hash']}%")->first();

        $this->etherTransaction = $transactionExists ? null : $transaction;

        // dd($this->etherTransaction);
        // dd($transaction);
        return  $this->etherTransaction;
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
        [$data['type'], $data['email'], $data['amount'], $data['method'], $data['text'], $data['flag'], $data['country'], $data['countryData'], $data['technology'], $data['name'], $data['delay'], $data['videoLink'], $data['status']] = $args;
        $data['type'] = $args[0]['text'];
        $data['transactionId'] = $this->transactionId();

        $data['etherTransaction'] = $this->etherTransaction;

        // dd($transaction);
        // dd($data);

        $transaction =   RecentTransaction::create([
            'data' => $data,
            'status' => RecentTransaction::PENDING
        ]);

        return $transaction;
    }

    private function randomCountry()
    {
        if (fake()->boolean(70)) {
            $country = User::select('countries.*', DB::raw('COUNT(users.id) as user_count'))
                ->join('countries', 'users.country_id', '=', 'countries.id')
                ->where('users.created_at', '>=', Carbon::now()->subDays(10)) // Filter users created in the last 10 days

                ->groupBy('countries.id') // Group by country ID instead of name
                ->orderByDesc('user_count')
                ->take(9)->inRandomOrder() // Assuming you want top 12 countries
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

        $this->country = $country;


        return $country;
    }
}
