<?php

use App\Events\ChatroomOnlineUsers;
use App\Events\NewChatroomMessage;
use App\Http\Controllers\ChatroomController;
use App\Http\Controllers\Helpers\CountryHelper;
use App\Http\Controllers\Helpers\NowPaymentHelper;
use App\Http\Controllers\Helpers\TelegramHelper;
use App\Http\Controllers\Helpers\TelegramTransactionMessageGenerator;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TelegramAdvertsController;
use App\Http\Controllers\VideosController;
use App\Http\Controllers\WithdrawalTrackingController;
use App\Models\Chatroom;
use App\Models\Comment;
use App\Models\FacebookAdvert;
use App\Models\FacebookGroup;
use App\Models\FakeComment;
use App\Models\Referral;
use App\Models\ReferralPlan;
use App\Models\TelegramAnnouncement;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use Faker\Provider\Lorem;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schedule;

// Artisan::command('inspire', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote')->hourly();


Artisan::command('approve-payments', function () {
    (new NowPaymentHelper())->confirmNowPaymentDeposit();
})->purpose('Approve crypto payments')->everyTenMinutes();

Artisan::command('app:telegram-withdrawal', function () {
    // dispatch(function () {
    TelegramTransactionMessageGenerator::sendTransactionMessage();
    // })->delay(fake()->numberBetween(2 * 60, 20 * 60));
})->cron('*/20 * * * *');



Artisan::command('app:approve-recent-transaction', function () {
    dispatch(function () {
        TelegramTransactionMessageGenerator::approveRecentTransactions();
    })->delay(fake()->numberBetween(2 * 60, 20 * 60));
})->cron('*/25 * * * *');



Artisan::command('app:send-telegram-message', function () {
    dispatch(function () {
        $announcements = TelegramAnnouncement::where('active', true)->get();

        $completedAnnouncements = Cache::has('announcements') ?  [...Cache::get('announcements')] : [];
        $announcement = $announcements->random();

        $completedAnnouncements = array_filter($completedAnnouncements, function ($value) use ($announcements) {

            return $announcements->where('id', $value)->first();
        });

        if (count($completedAnnouncements) < $announcements->count()) {
            while (in_array($announcement['id'], $completedAnnouncements)) {
                $announcement = $announcements->random();
            }
        } else {
            $completedAnnouncements = [];
        }

        array_push($completedAnnouncements, $announcement['id']);
        Cache::put('announcements', $completedAnnouncements);

        if (count($announcement['images']) > 0) {

            var_dump($announcement['images']);

            foreach ($announcement['images'] as $image) {
                TelegramHelper::sendImage(url('/storage/' . $image));
            }
        }

        if ($announcement['content']) {
            var_dump($announcement['content']);

            TelegramHelper::sendMessage($announcement['content']);
        }
    })->delay(fake()->numberBetween(60 * 5, 60 * 29));
})->everyThirtyMinutes();




Artisan::command('app:fake-comment', function () {
    dispatch(function () {
        VideosController::addFakeComment();
    })->delay(fake()->randomFloat(1, 60 * 2, 60 * 8));
})->everyTenMinutes();



Artisan::command('app:set-agent', function () {
    $agents = collect(config('app.ticket-agent-names'));
    $completedAgents = Cache::has('completedAgents') ?  [...Cache::get('completedAgents')] : [];
    $agent = $agents->random();

    $completedAgents = array_filter($completedAgents, function ($value) use ($agents) {

        return $agents->where('id', $value)->first();
    });

    if (count($completedAgents) < $agents->count()) {
        while (in_array($agent, $completedAgents)) {
            $announcement = $agents->random();
        }
    } else {
        $completedAgents = [];
    }


    array_push($completedAgents, $agent);
    Cache::put('completedAgents', $completedAgents);
    Cache::put('activeAgent', $agent);
})->everySixHours();



Artisan::command('test-usdt', function () {

    // Wallet address
    $walletAddress = "TWS1onJnNTg8tJHomceqxBxTsUB1DHh7PV";

    // API endpoint
    $url = "https://apilist.tronscan.org/api/token_trc20/transfers";
    $params = [
        'limit' => 200, // Number of transactions to fetch
        'start' => 0,   // Start index (for pagination)
        'address' => $walletAddress,
    ];

    // Make the HTTP request
    $response = Http::get($url, $params);

    // Parse the response
    $data = $response->json();

    foreach ($data as $x) {
        var_dump($x);
    }

    dd($data);
    if (isset($data['token_transfers'])) {
        // Filter for outgoing USDT transactions
        $usdtTransactions = array_filter($data['token_transfers'], function ($tx) use ($walletAddress) {
            return strtolower($tx['from_address']) === strtolower($walletAddress) // Outgoing transactions
                && strtolower($tx['symbol']) === 'usdt'; // USDT-TRC20 token
        });

        // Get the first 10 outgoing transactions
        $transactions = array_slice($usdtTransactions, 0, 10);

        // Format the amount in USDT for readability
        $transactions = array_map(function ($tx) {
            $tx['amount_in_usdt'] = bcdiv($tx['value'], '1000000', 6); // TRC-20 uses 6 decimals
            return $tx;
        }, $transactions);

        dd($transactions); // Display the filtered transactions
    } else {
        dd(['error' => $data['message'] ?? 'Unknown error']);
    }
});



Artisan::command('app:set-countries', function () {
    (new CountryHelper)();
});


Artisan::command('set-null-postpaid-referrals', function () {
    Referral::where('has_postpaid_loan', null)->update([
        'has_postpaid_loan' => false,
    ]);
});


Artisan::command('app:correcct-postpaid-referrals', function () {
    (new TeamController())->correctPostpaidReferrals();
})->everySixHours();


Artisan::command('app:correcct-postpaid-referrals-for {email}', function ($email) {
    (new TeamController())->correctPostpaidReferralsFor($email);
})->everySixHours();


// Artisan::command('app:add-postpaid-referral-comments', function () {
//     dispatch(function () {

//         TeamController::addFakePostpaidComments();
//     })->delay(fake()->numberBetween(60 * 0.5, 2 * 60));
// })->everyThreeMinutes();
Artisan::command('app:post-random-message', function () {
    $group =  FacebookGroup::random();
    $post =  FacebookAdvert::random();
    system('cd  facebook-post-bot && npm run post -- ' . $group->url  . ' "' . $post->content . '"');
});


Artisan::command('app:send-telegram-advert', function () {
    TelegramAdvertsController::sendAdverts();

    dispatch(function () {
        TelegramAdvertsController::deleteMessages();
    })->delay(4 * 60);
})->everyThirtyMinutes();


Artisan::command('app:test-chatroom', function () {
    Chatroom::where('created_at', '>', now()->hour(20)->minute(0))->delete();
});



Artisan::command('app:chatroom-online-users', function () {
    dispatch(function () {
        ChatroomOnlineUsers::dispatch();
    })->delay(fake()->numberBetween(5, 20));
})->everyFiveSeconds();

Artisan::command('app:clear-chatroom', function () {
    Chatroom::truncate();
    Cache::delete('currentChatroomFile');
    Cache::delete('chatroomIsActive');
    Cache::delete('chatroomIsEnabled');
});


Schedule::command("app:handle-chatroom-files")->everyFiveMinutes();


Artisan::command('app:test-cache {key?} {value?}', function () {
    $key = $this->argument('key');
    $value = $this->argument('value');

    if (!$value) {
        dd(cache($key));
    } else {


        if ($value == 'false') {
            $value = false;
        }

        if ($value == 'true') {
            $value = true;
        }

        cache([$key => $value]);

        // cache([$key => $value]);
    }
});



Artisan::command('app:deactivate-chat', function () {

    cache(["chatroomIsActive" => false]);
});



Artisan::command('app:delete-fake-comments', function () {
    FakeComment::where('type', FakeComment::POSTPAID_MARKETER)->delete();
});


Schedule::command('app:user-ip-address')->everyFiveMinutes();


Schedule::command('app:quiete-ticket-notifications')->everyTenMinutes();



Artisan::command('app:moderate-pending-comments', function () {
    Comment::where('active', 0)
        ->limit(100)
        ->chunkById(50, function ($comments) {
            dispatch(function () use ($comments) {
                foreach ($comments as $comment) {
                    $comment->applyModerationRules();
                    $comment->saveQuietly(); // avoids observer/event overhead
                }
            });
        });
});




Artisan::command('app:test', function () {



    Chatroom::where('user_id', '>', 0)->delete();

    Chatroom::where('id', '>', 0)->update([
        'status' => Chatroom::APPROVED,
    ]);
});
