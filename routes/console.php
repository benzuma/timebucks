<?php

use App\Http\Controllers\Helpers\NowPaymentHelper;
use App\Http\Controllers\Helpers\TelegramHelper;
use App\Http\Controllers\Helpers\TelegramTransactionMessageGenerator;
use App\Http\Controllers\VideosController;
use App\Http\Controllers\WithdrawalTrackingController;
use App\Models\TelegramAnnouncement;
use App\Models\Ticket;
use App\Models\Transaction;
use Faker\Provider\Lorem;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

// Artisan::command('inspire', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote')->hourly();



Artisan::command('approve-payments', function () {
    (new NowPaymentHelper())->confirmNowPaymentDeposit();
})->purpose('Approve crypto payments')->everyTenMinutes();

Artisan::command('app:telegram-withdrawal', function () {
    dispatch(function () {
        TelegramTransactionMessageGenerator::sendTransactionMessage();
    })->delay(fake()->numberBetween(60 * 5, 60 * 15));
})->everyThirtyMinutes();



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
    })->delay(fake()->numberBetween(120, 1200));
})->hourly();




Artisan::command('app:fake-comment', function () {
    VideosController::addFakeComment();
})->everyTenMinutes();


Artisan::command('app:test', function () {
    $tickets = Ticket::get();

    foreach ($tickets as $ticket) {
        $latestMessage = $ticket->messages->first();

        if (!$latestMessage->viewed && $latestMessage->sent_by === $ticket->user_id) {
            $ticket->update(['seen_by_admin' =>  false]);
        } else {
            $ticket->update(['seen_by_admin' =>  true]);
        }
    }
});
