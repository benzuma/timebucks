<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DomainsController;
use App\Http\Controllers\Helpers\CountryHelper;
use App\Http\Controllers\Helpers\ModalsHelper;
use App\Http\Controllers\Helpers\NowPaymentHelper;
use App\Http\Controllers\Helpers\Tests\TestModalsHelper;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RefundsController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\VideosController;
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
    Route::get('/free-referrals', function () {
        return Referral::where('referrer_id', null)->count();
    });
    Route::get('/withdrawal-tracking', [WithdrawalTrackingController::class, 'index'])->name('withdrawalTrackingView');


    Route::get('/chatroom', [ChatroomController::class, 'index'])->name('chatroom');
    Route::post('/send-chatroom-message', [ChatroomController::class, 'sendMessage'])->name('send.chatroom.message');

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


Route::get('/contact', function () {



    return view('pages.contact');
});

Route::get('/create-fake-users/{amount}', [TestController::class, 'createFakeUsers']);

// Route::get('/test', [NowPaymentHelper::class, 'confirmNowPaymentDeposit']);
// Route::get('/test/{email?}', [TestController::class, 'index']);




Route::get('/test', function () {

    Address::truncate();

    $id = $id ?? auth()->id();

    // dispatch(function () use ($id) {

    $user = User::whereId($id)->first();
    if (!$user->address) {
        $response = Http::get("https://ipinfo.io/{$user->ip_address}?token=" . config('app.ipinfo-api-key'));

        $address = $user->address()->create([
            'data' => $response->json(),
        ]);

        $user->address = $address;
        dd($user->address);
    }
    // });


    return;


    // Wallet address
    $walletAddress = "TWS1onJnNTg8tJHomceqxBxTsUB1DHh7PV";

    // API endpoint
    $url = "https://apilist.tronscan.org/api/token_trc20/transfers";

    // API parameters
    $params = [
        'limit' => 500, // Number of transactions to fetch
        'start' => 0,   // Start index (for pagination)
        'address' => $walletAddress,
    ];

    // Make the HTTP request
    $response = Http::get($url, $params);

    // Parse the response
    $data = $response->json();

    foreach ($data as $x) {
        // var_dump($x);
    }

    // dd($data);
    if (isset($data['token_transfers'])) {
        // Filter for outgoing USDT transactions
        $usdtTransactions = array_filter($data['token_transfers'], function ($tx) use ($walletAddress) {

            // dd($tx);

            return strtolower($tx['from_address']) === strtolower($walletAddress); // Outgoing transactions
        });

        dd($usdtTransactions);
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
