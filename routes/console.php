<?php

use App\Http\Controllers\Helpers\NowPaymentHelper;
use App\Http\Controllers\Helpers\TelegramHelper;
use App\Http\Controllers\Helpers\TelegramTransactionMessageGenerator;
use Faker\Provider\Lorem;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// Artisan::command('inspire', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote')->hourly();



Artisan::command('approve-payments', function () {
    (new NowPaymentHelper())->confirmNowPaymentDeposit();
})->purpose('Approve crypto payments')->everyMinute();

Artisan::command('test', function () {
    TelegramTransactionMessageGenerator::sendTransactionMessage();
    // TelegramTransactionMessageGenerator::sendTransactionMessage();
    // TelegramTransactionMessageGenerator::sendTransactionMessage();
    // TelegramHelper::sendMessage("Hallooooo");
});
