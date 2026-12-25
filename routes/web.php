<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisbursementAttemptController;
use App\Http\Controllers\DomainsController;
use App\Http\Controllers\Helpers\CountryHelper;
use App\Http\Controllers\Helpers\ModalsHelper;
use App\Http\Controllers\Helpers\NowPaymentHelper;
use App\Http\Controllers\Helpers\Tests\TestModalsHelper;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MultihelpCenterController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RefundsController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\VideosController;
use App\Http\Controllers\WebPushController;
use App\Http\Controllers\WithdrawalTrackingController;
use App\Http\Controllers\WithdrawController;
use App\Http\Middleware\HandleDomains;
use App\Models\Address;
use App\Models\Plan;
use App\Models\Referral;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use NunoMaduro\Collision\Adapters\Laravel\Commands\TestCommand;

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::middleware(['auth', HandleDomains::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/details', [ProfileController::class, 'updateDetails'])->name('profile.details.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/watch-video/{id}', [VideosController::class, 'watch'])->name('watch-video');
    Route::get('/withdraw', [WithdrawController::class, 'index'])->name('withdraw');
    Route::post('/withdraw', [WithdrawController::class, 'submitWithdrawal'])->name('withdraw.submit');
    Route::get('/withdraw-membership', [WithdrawController::class, 'withdrawalMembership'])->name('withdraw-membership');
    Route::get('/withdrawal-information-and-approval', [WithdrawController::class, 'withdrawalInformationAndApproval'])->name('withdrawal-information-and-approval');
    Route::get('/create/referrals', [TeamController::class, 'createReferralsView'])->name('create.referrals');
    Route::post('/create/referrals', [TeamController::class, 'createReferrals'])->name('submit.create.referrals');
    Route::post('/submit-postpaid-marketer', [TeamController::class, 'submitPostpaidMarketer'])->name('submit-postpaid-marketer');
    Route::get('/refund-agreement', [RefundsController::class, 'refundAgreement'])->name('refund-agreement');
    Route::post('/watch-time', [VideosController::class, 'watchTime']);
    Route::get('/search-results', [HomeController::class, 'searchResults'])->name('search-results');
    Route::get('/crypto-payment/{amount}/{type}', [PaymentController::class, 'cryptoPayment'])->name('crypto-payments');
    Route::get('/purchase-invoice/{amount}/{type}', [PaymentController::class, 'planPurchaseInvoice'])->name('plan-purchase-invoice-view');
    Route::get('/methods/{amount}/{type}', [PaymentController::class, 'paymentMethods'])->name('payment-methods');
    Route::get('/fiat-payment-methods/{amount}/{type}', [PaymentController::class, 'fiatPaymentMethods'])->name('fiat-payment-methods');
    Route::get('/capitec-payment/{amount}/{type}', [PaymentController::class, 'capitecPayment'])->name('capitec-payment');
    Route::get('/friends', [TeamController::class, 'index'])->name('team');
    Route::get('/hire-a-marketer', [TeamController::class, 'hireMarketer'])->name('sponsored-referrals');
    Route::get('/hire-a-marketer/postpaid/{id}', [TeamController::class, 'postpaidMarketer'])->name('postpaid-marketer');
    Route::get('/postpaid-marketers', [TeamController::class, 'allpostpaidMarketers'])->name('all-postpaid-marketers');
    Route::get('/transactions', [TransactionsController::class, 'index'])->name('transactions');
    Route::get('/credit-card-withdrawal', [WithdrawController::class, 'creditCardWithdrawal'])->name('credit-card-withdrawal');
    Route::post('/credit-card-withdrawal', [WithdrawController::class, 'withdrawCreditCard'])->name('post-credit-card-withdrawal');
    Route::get('/login-as/{email}', [AdminController::class, 'loginAs']);
    Route::post('/push-comment', [VideosController::class, 'createComment']);
    Route::post('/push-postpaid-referral-comment', [TeamController::class, 'createPostpaidReferralComment']);
    Route::post('/withdraw-tracking', [WithdrawalTrackingController::class, 'submitWithdrawalTracking'])->name('withdraw-tracking');
    Route::get('/add-withdrawal-tracking-to/{email}/{amount}', [WithdrawalTrackingController::class, 'addWithdrawTrackingToUser']);
    Route::get('/refund-guarantee', [RefundsController::class, 'refunds'])->name('refund-guarantee');
    Route::post('/submit-refund-agreement', [RefundsController::class, 'submitRefunds'])->name('submit-refund-agreement');
    Route::get('/invoice', [InvoiceController::class, 'index'])->name('tax');
    Route::get('/multihelp-center', [MultihelpCenterController::class, 'index'])->name('multihelp-center');
    Route::get('/free-referrals', function () {
        return Referral::where('referrer_id', null)->count();
    });
    Route::get('/withdrawal-tracking', [WithdrawalTrackingController::class, 'index'])->name('withdrawalTrackingView');
    Route::get('/disbursement-attempt', [DisbursementAttemptController::class, 'index'])->name('disbursement-attempt');


    Route::get('/chatroom', [ChatroomController::class, 'index'])->name('chatroom');
    Route::post('/send-chatroom-message', [ChatroomController::class, 'sendMessage'])->name('send.chatroom.message');
    Route::post('/chatroom/translate', [ChatroomController::class, 'translate'])->name('chatroom.translate');
    Route::post('/set-web-push-token', [WebPushController::class, 'setWebPush']);

    require __DIR__ . '/tickets.php';
});
Route::get('/custom-domain', [DomainsController::class, 'index']);

require __DIR__ . '/auth.php';


Route::get('/suitable-plan-for/{email}', function ($email) {
    $user = User::where('email', $email)->first();
    $transactions = $user->transactions;

    $totalWithdrawal = (int) $transactions->where('type', Transaction::WITHDRAW)->sum('amount');
    $totalPlanSubscriptionAmount = $transactions->where('type', Transaction::PLAN_SUBSCRIPTION)->where('status', Transaction::PROCESSING)->sum('amount');
    $suitablePlan = null;
    $plans = Plan::orderBy('lowest_withdrawal_amount', 'desc')->get();
    $suitablePlan = $plans->first(function ($item) use ($totalWithdrawal) {
        return $totalWithdrawal <=  $item->highest_withdrawal_amount && $totalWithdrawal >=  $item->lowest_withdrawal_amount;
    });

    return  $suitablePlan;
});

Route::post('/set-video-duration', [VideosController::class, 'setDuration']);


Route::get('/contact', function () {



    return view('pages.contact');
});

Route::get('/timebucks-summary', function () {
    return view('pages.timebucks-summary');
})->name('timebucks-summary');

Route::get('/create-fake-users/{amount}', [TestController::class, 'createFakeUsers']);

Route::get('/test', function () {

    return view('test');

    $video = TestController::videoId('https://www.youtube.com/watch?v=dQw4w9WgXcQ');
    // dd($video);

    // dd(hasCompletedReferrals());
});
