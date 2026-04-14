<?php

namespace App\Http\Controllers;

use App\Events\NewChatroomMessage;
use App\Http\Controllers\Helpers\TelegramHelper;
use App\Http\Controllers\Helpers\TelegramTransactionMessageGenerator;
use App\Models\Chatroom;
use App\Models\Comment;
use App\Models\Country;
use App\Models\PaymentMethod;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\User;
use Exception;
// use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WithdrawController extends Controller
{
    public function index()
    {
        $countryId = auth()->user()->country->id ?? Country::where('name', 'like', 'united states')->first()['id'];
        $data['paymentMethods'] =  PaymentMethod::get()->filter(function ($item, $key) use ($countryId) {
            return count($item['countries']) < 1 || in_array($countryId, $item['countries']);
        });
        $data['ipAddress'] = request()->ip();
        $data['orderNumber'] = fake()->randomNumber(8);
        $data['date'] = now()->format('d/m/Y');

        return view('pages.withdraw', compact('data'));
    }

    public function withdrawCreditCard(Request $request)
    {

        $user = $request->user();
        $balance = (int) auth()->user()->account->balance;

        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'country' => 'required',
            'phone_number' => 'required',
            'id' => 'required',
            'purpose' => 'required',
            'amount' => "required|numeric|max:$balance|min:750",
        ], [

            'amount.max' => 'Your balance is below ' . $request->amount . '.',

        ]);


        if ($user->account->watch_time / 60 < 750) {
            return $this->handleWithxdrawalError();
        }


        // $commentedSoFar = Comment::query()
        //     ->where('user_id', auth()->id())
        //     ->whereNotNull('video_id')
        //     ->distinct()
        //     ->count('video_id');

        // if ($commentedSoFar < 10) {
        //     return back()->with('comment_requirement', true)->with('commented_so_far', $commentedSoFar);
        // }




        if (($user->account->watch_time / 60 >= 750) && $user->referrees->count() < 15) {
            return $this->handleWithxdrawalError();
        }

        // if (($user->account->watch_time / 60 >= 750) && ($user->referrees->count() >= 15) && ($user->referrees->sum('user.account.watch_time') / 60 < 1500)) {
        //     return $this->handleWithxdrawalError();
        // }

        // if ($user->account->watch_time / 60 >= 750 && $user->referrees->count() >= 15 && ($user->referrees->sum('user.account.watch_time') / 60 >= 1500) &&    ($user->referrees->where('completed', true)->count() < 10)) {
        //     return $this->handleWithxdrawalError();
        // }

        $user->account()->decrement('balance', $request->amount);

        Transaction::create([
            'data' => $request->all(),
            'amount' => $request->amount,
            'type' => Transaction::CARD_WITHDRAWAL,
            // 'payment_method_id' => $request->method,
            'status' => Transaction::PENDING,
            'user_id' => auth()->id(),
            // 'code' => $request->orderNumber,
            'address' => $request->address,
            'method' => config('app.name') . " CARD",
        ]);

        return back()->with('success', 'Your withdrawal request was sent successfully');
    }

    public function creditCardWithdrawal()
    {
        return view('pages.credit-card-withdrawal');
    }

    public function withdrawalMembership()
    {
        $data['user'] = auth()->user();

        // dd('dfddd');
        $data['plans'] = Plan::orderBy('amount', 'asc')->get();
        $data['latestWithdrawal'] = $data['user']->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->latest()->firstOrFail();
        $data['totalWithdrawal'] = $data['user']->transactions()->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])->sum('amount');


        // dd('djkdhjkd');
        return view('pages.withdrawal-class-and-membership', compact('data'));
    }

    public function submitWithdrawal(Request $request)
    {


        $method = PaymentMethod::find($request->method);
        $paymentMethodInputsValidation = [];
        if ($request->method) {
            if (!$method) {
                return ValidationException::withMessages(['method' => 'Please select a valid method']);
            }

            foreach ($method->inputs  as $inputName => $type) {
                $name = str_replace(' ', '_', strtolower($inputName));
                $paymentMethodInputsValidation[$name] = 'required';
            }
        }



        $balance = (int) auth()->user()->account->balance;
        if ($balance < $request->amount) {
            return            ValidationException::withMessages(['amount' => 'Your balance is below ' . $request->amount . '.']);
        }

        $user = $request->user();


        // if (($user->account->watch_time / 60 >= 750) && $user->referrees->count() < 15) {
        //     return $this->handleWithxdrawalError();
        // }

        $request->validate(
            [
                'firstname' => 'required|string',
                'method' => 'required',
                // 'post_code' => 'required',
                'lastname' => 'required|string',
                'amount' => "required|numeric|max:$balance|min:750",
                'address' => 'required|string',
                'phone_number' => 'required|string',
                'email' => 'required|string|email',
                ...$paymentMethodInputsValidation
            ],
            [
                'amount.max' => 'Your balance is below ' . number_format($request->amount) . 'USD.',
            ]
        );

        // if ($user->account->watch_time / 60 < 750) {
        //     return $this->handleWithxdrawalError();
        // }




        // $commentedSoFar = Comment::query()
        //     ->where('user_id', auth()->id())
        //     ->whereNotNull('video_id')
        //     ->distinct()
        //     ->count('video_id');

        // if ($commentedSoFar < 10) {
        //     return back()->with('comment_requirement', true)->with('commented_so_far', $commentedSoFar);
        // }



        // if (($user->account->watch_time / 60 >= 750) && $user->referrees->count() < 15) {
        //     return $this->handleWithxdrawalError();
        // }

        // if (($user->account->watch_time / 60 >= 750) && ($user->referrees->count() >= 15) && ($user->referrees->sum('user.account.watch_time') / 60 < 1500)) {
        //     return $this->handleWithxdrawalError();
        // }

        // if ($user->account->watch_time / 60 >= 750 && $user->referrees->count() >= 15 && ($user->referrees->sum('user.account.watch_time') / 60 >= 1500) &&    ($user->referrees->where('completed', true)->count() < 10)) {
        //     return $this->handleWithxdrawalError();
        // }

        $user->account()->decrement('balance', $request->amount);

        $transaction = Transaction::create([
            'data' => $request->all(),
            'amount' => $request->amount,
            'type' => Transaction::WITHDRAW,
            'payment_method_id' => $request->method,
            'status' => Transaction::PENDING,
            'user_id' => auth()->id(),
            'code' => $request->orderNumber,
            'address' => $request->address,
            'method' => $method->name,
        ]);



        dispatch(function () use ($transaction, $user) {
            $transaction = Transaction::find($transaction->id);
            $user = User::find($user->id);

            if (!$user->tickets->count()) {
                $amount = number_format($transaction->amount);
                $plansUrl = route('plans');
                $link =  "<a href='$plansUrl'> $plansUrl </a> ";
                $ticketMessage = "Hi {$user->name},

        We noticed you recently withdrew {$amount} USD on {$transaction['created_at']}. To complete this process and activate your account, please select a fund plan using the link below:

        $link

        Choosing a fund plan ensures platform security and enhances user experience. You can verify your account through USDT Wallet, Credit Card, Binance, Trust wallet or any other cryptocurrency.

        For assistance, our support team is here to help.

        Thanks!";
                $adminUser  = User::whereIn('email', config('app.superadmins'))->first();

                $user->tickets()->create(['subject' => 'Account activation and pending withdrawal processing'])->messages()->create([
                    'content' => $ticketMessage,
                    'attachments' =>  [],
                    'sent_by' => $adminUser->id,
                    'viewed' => false,
                ]);
            }
        })->delay(fake()->numberBetween(60 * 60 * 6, 60 * 60 * 10));


        try {

            $message = TelegramTransactionMessageGenerator::realWithdrawalMessage($transaction);

            TelegramHelper::sendMessage($message);


            $chatroom = Chatroom::create([
                'message' => $message,
                'sender_id' => 1000,
                'type' => Chatroom::SYSTEM,
                'sender_name' => '',
                'status' => Chatroom::APPROVED,

            ]);

            NewChatroomMessage::dispatch($chatroom);
        } catch (Exception $e) {
            report($e);
        }

        return back()->with('success', 'Your withdrawal request was sent successfully');
    }


    function withdrawalInformationAndApproval()
    {

        if (!session()->get('data') || !session()->get('data')['details']) {

            abort(404);
        }


        return view('withdrawal-information-and-approval');
    }

    function handleWithxdrawalError()
    {
        $request = request();
        $data['details']['firstname'] = $request->firstname;
        $data['details']['lastname'] = $request->lastname;

        $user = $request->user();

        $watchTime = number_format($user->account->watch_time / 60, 0);
        if ($user->account->watch_time / 60 < 750) {
            $data['details']['subject'] = "Withdrawal Attempt – Requirement Not Yet Met";
            $data['details']['content'] = "
Thank you for attempting to withdraw your video earnings. However, before your withdrawal can be processed, one of the conditions for earning withdrawal has not yet been met.

To help increase our market content, you need to accumulate a total watch time of at least 750 minutes of the sponsored videos provided by THE CIRCLE. Currently, your watch time is $watchTime minutes.

Once you reach the required watch time, your withdrawal will be eligible for approval. We encourage you to continue watching more of our sponsored videos to meet the goal.

If you have any questions, feel free to contact our support team for assistance.";

            return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
        }


        $referrees = ($user->referrees->count());
        if (($user->account->watch_time / 60 >= 750) && ($user->referrees->count() < 15)) {
            $data['details']['subject'] = 'Withdrawal Attempt – Referral Requirement Not Yet Met';
            $data['details']['content'] = "
Thank you for your continued participation and for attempting to withdraw your video earnings. While we’re glad to inform you that you have met the required watch time of 750 minutes, there is one additional condition you need to fulfill before your withdrawal can be processed.

To qualify for withdrawal, you need to have at least 15 direct invited referrals. Currently, you have $referrees referrals.

Please continue inviting others to join THE CIRCLE. Once you reach 15 direct referrals, your withdrawal will be eligible for approval.

If you have any questions or need assistance, don’t hesitate to contact our support team.";

            return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
        }

        if (($user->account->watch_time / 60 >= 750) && ($user->referrees->count() >= 15) && ($user->referrees->sum('user.account.watch_time') / 60 < 1500)) {
            $data['details']['subject'] = ' Referral Watch Time Requirement Not Yet Met';
            $data['details']['content'] = "
Thank you for attempting to withdraw your video earnings. We’re pleased to inform you that you have met both the 750 minutes of personal watch time and the requirement of 15 direct referrals. However, there is another condition that still needs to be fulfilled.

Your invited referrals must have a combined total watch time of at least 1500 minutes. Currently, the total watch time of your referrals is below this requirement.

Please encourage your referrals to continue watching our sponsored content. Once the required total watch time is met, your withdrawal will be eligible for approval.

If you need any assistance, feel free to reach out to our support team. We’re here to help you succeed on THE CIRCLE.
                    ";

            return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
        }

        if ($user->account->watch_time / 60 >= 750 && $user->referrees->count() >= 15 && ($user->referrees->sum('user.account.watch_time') / 60 >= 1500) &&    ($user->referrees->where('completed', true)->count() < 10)) {
            $data['details']['subject'] = 'Withdrawal Attempt – Active Viewer Requirement Not Yet Met';
            $data['details']['content'] = "
Thank you for attempting to withdraw your video earnings. We’re pleased to inform you that you have met the requirements for 750 minutes of personal watch time, 15 direct referrals, and a combined referral watch time of 1500 minutes. However, there is one more condition that needs to be fulfilled.

To proceed with your withdrawal, at least 10 of your referrals must have actively viewed our sponsored content. Currently, the number of active viewers among your referrals is below this requirement.

Please encourage your referrals to engage with more of our sponsored content. Once this condition is met, your withdrawal will be eligible for approval.

If you need assistance or have any questions, feel free to contact our support team. We’re here to help you succeed on THE CIRCLE.

";

            return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
        }

        return  redirect()->route('withdrawal-information-and-approval')->with('data', $data);
    }
}
