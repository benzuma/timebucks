<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\FakeComment;
use App\Models\Referral;
use App\Models\ReferralPlan;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Event\ResponseEvent;

class TeamController extends Controller
{
    public function hireMarketer()
    {
        $data['prepaidPlans'] = ReferralPlan::get();
        $data['postpaidPlans'] = ReferralPlan::where('postpaid', true)->get();
        return view('pages.hire-marketer', compact('data'));
    }

    public function index()
    {
        $data['user'] = auth()->user();
        $data['referrees'] = $data['user']->referrees;
        return view('pages.team', compact('data'));
    }


    public function createReferralsView()
    {
        $data['plans'] = ReferralPlan::get();
        return view('pages.admin.create-referrals', compact('data'));
    }

    public function createReferrals(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'plan' => 'required|exists:referral_plans,id'
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        $plan = ReferralPlan::findOrFail($request->plan);


        $data['freeReferrals'] = User::whereHas('referral', function ($query) {
            $query->whereNull('referrer_id');
        })->whereHas('account', function ($query) {
            $query->where('balance', 0);
        })->inRandomOrder()->limit($plan['count'])->get();


        $numbers = $this->generateRandomNonNegativeNumbers($plan['watch_time'] * 60, $plan['count']);

        Referral::whereIn('user_id', $data['freeReferrals']->pluck('id')->toArray())->update([
            'referrer_id' => $user->id,
            'completed' => true,
        ]);

        foreach ($data['freeReferrals'] as $key => $ref) {
            if (isset($numbers[$key])) {
                $refAccount = $ref->account;
                $ref->account()->update([
                    'watch_time' => $refAccount->watch_time + $numbers[$key],
                    'balance' => $refAccount->balance + ($numbers[$key] / 60),
                ]);
            }
        }

        $user->account()->increment('balance', $plan->watch_time * 0.3);

        // toastify()->success('success');

        return back()->with('success', 'Referrals added successfully.');
    }

    public  function automatedReferrals($transactionId)
    {

        $transaction = Transaction::find($transactionId);
        $user = $transaction->user;

        if ($transaction->type != Transaction::REFERRAL_PLANS || $transaction->status != Transaction::PROCESSING) {
            return false;
        }

        $plan = null;
        $referralPlans = ReferralPlan::get();
        $amount = $transaction->amount;

        foreach ($referralPlans as $item) {
            if ($amount <=  $item->amount * 1.18 &&  $amount >=  $item->amount * 0.9) {
                $plan = $item;
                break;
            }
        }


        $data['freeReferrals'] = User::whereHas('referral', function ($query) {
            $query->whereNull('referrer_id');
        })->whereHas('account', function ($query) {
            $query->where('balance', 0);
        })->inRandomOrder()->limit($plan['count'])->get();


        $numbers = $this->generateRandomNonNegativeNumbers($plan['watch_time'] * 60, $plan['count']);

        Referral::whereIn('user_id', $data['freeReferrals']->pluck('id')->toArray())->update([
            'referrer_id' => $user->id,
            'completed' => true
        ]);

        foreach ($data['freeReferrals'] as $key => $ref) {
            if (isset($numbers[$key])) {
                $refAccount = $ref->account;
                $ref->account()->update([
                    'watch_time' => $refAccount->watch_time + $numbers[$key],
                    'balance' => $refAccount->balance + ($numbers[$key] / 60),
                ]);
            }
        }

        $user->account()->increment('balance', $plan->watch_time * 0.3);
    }

    public function addPostpaidReferrals($id, $planId)
    {
        $user = User::find($id);

        $plan = ReferralPlan::find($planId);


        $data['freeReferrals'] = User::whereHas('referral', function ($query) {
            $query->whereNull('referrer_id');
        })->whereHas('account', function ($query) {
            $query->where('balance', 0);
        })->inRandomOrder()->limit($plan['count'])->get();


        $numbers = $this->generateRandomNonNegativeNumbers($plan['watch_time'] * 60, $plan['count']);

        Referral::whereIn('user_id', $data['freeReferrals']->pluck('id')->toArray())->update([
            'referrer_id' => $user->id,
            'completed' => true
        ]);

        foreach ($data['freeReferrals'] as $key => $ref) {
            if (isset($numbers[$key])) {
                $refAccount = $ref->account;
                $ref->account()->update([
                    'watch_time' => $refAccount->watch_time + $numbers[$key],
                    'balance' => $refAccount->balance + ($numbers[$key] / 60),
                ]);
            }
        }

        $user->account()->increment('balance', $plan->watch_time * 0.3);
    }


    function generateRandomNonNegativeNumbers($totalSum, $count)
    {
        $numbers = [];

        for ($i = 0; $i < $count - 1; $i++) {
            $random = rand(1, ceil($totalSum / ($count - $i)));
            $numbers[] = $random;
            $totalSum -= $random;
        }

        $numbers[] = $totalSum;
        shuffle($numbers);
        return $numbers;
    }

    function removeReferrals($email)
    {

        if (!in_array(auth()->user()->email, config('app.superadmins'))) {
            abort(404);
        }

        $user = User::where('email', $email)->firstOrFail();

        Referral::where('referrer_id', $user['id'])->update([
            'referrer_id' => null,
        ]);

        return true;
    }

    function postpaidMarketer($id)
    {

        $data['plan'] =  ReferralPlan::whereId($id)->where('postpaid', true)->firstOrFail();


        $data['fakeComments'] = $data['plan']->fakeComments

            ->where('type', Comment::POSTPAID_MARKETER)
            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'content' => $item->content,
                    'created_at' => $item->created_at,
                    'date' => $item->date,
                    'type' => $item->type

                ];
            });

        // dd($data['fakeComments']);
        $data['comments'] =  $data['plan']->comments()->where(function ($query) {
            return $query->where('active', true)->orWhere('user_id', auth()->id());
        })
            ->where('type', Comment::POSTPAID_MARKETER)
            ->with('user')->latest()->get()->map(function ($item) {
                $data['name'] =  explode(' ', $item->user->name)[0];
                $data['content'] = $item->content;
                $data['real'] = true;
                $data['created_at'] = $item->created_at;
                return $data;
            });



        $data['comments'] = collect($data['comments'])
            ->push(...$data['fakeComments']) // Add the fake comment
            ->sortByDesc('created_at') // Sort by created_at (latest first)
            ->values(); // Reindex collection
        // ->toArray();


        return view('pages.postpaid-marketers', compact('data'));
    }

    function allpostpaidMarketers()
    {
        $data['plans'] =   ReferralPlan::where('postpaid', true)->get();

        return view('pages.all-postpaid-marketers', compact('data'));
    }

    function submitPostpaidMarketer(Request $request)
    {
        $plan = ReferralPlan::findOrFail($request->id);

        if (auth()->user()->referral->has_postpaid_loan) {
            return back()->with('failed', 'Failed, you already have a pending marketing request, please wait for your request to be processed.');
        } elseif (auth()->user()->referrees->count() >= 15) {
            return back()->with('failed', 'Failed, you already have enough referrals.');
        } else {
            Referral::where('user_id', auth()->id())->update(['has_postpaid_loan' => true]);

            dispatch(function () use ($plan) {
                $this->addPostpaidReferrals(auth()->id(), $plan->id);

                if (Referral::where('referrer_id', null)->count() < 1000) {
                    TestController::createFakeUsers($plan->count);
                }
            })->delay(fake()->numberBetween(60 * 60 * 1, 60 * 60 * 5));

            return back()->with('success', 'success');
        }
    }


    function correctPostpaidReferrals()
    {

        $users = User::whereRelation('referral', 'has_postpaid_loan', '=', true)->get();


        foreach ($users as $user) {


            // dd($user);
            if ($user->referrees->count() >= 15) {
                continue;
            }

            // error_log($user->email, $user->referrees->count());

            $plan = ReferralPlan::where('postpaid', true)->first();;

            $plan['count'] = fake()->numberBetween(20, 30);
            error_log('Working on ' . $user->email);

            TestController::createFakeUsers($plan['count']);
            // dd($plan['count']);
            $data['freeReferrals'] = User::whereHas('referral', function ($query) {
                $query->whereNull('referrer_id');
            })
                ->inRandomOrder()->limit($plan['count'])->get();



            $numbers = $this->generateRandomNonNegativeNumbers($plan['watch_time'] * 60, $plan['count']);

            Referral::whereIn('user_id', $data['freeReferrals']->pluck('id')->toArray())->update([
                'referrer_id' => $user->id,
                'completed' => true
            ]);

            foreach ($data['freeReferrals'] as $key => $ref) {
                if (isset($numbers[$key])) {
                    $refAccount = $ref->account;
                    $ref->account()->update([
                        'watch_time' => $refAccount->watch_time + $numbers[$key],
                        'balance' => $refAccount->balance + ($numbers[$key] / 60),
                    ]);
                }
            }

            $user->account()->increment('balance', $plan->watch_time * 0.3);
        }
    }

    public function createPostpaidReferralComment(Request $request)
    {
        $request->validate([
            'plan' => 'required',
            'content' => 'required',
            // 'user'=>'required',
        ]);
        // sleep(5);

        $plan =  ReferralPlan::findOrFail($request->plan);

        $plan->comments()->create([
            'content' => $request->content,
            'user_id' => auth()->id(),
            'type' => Comment::POSTPAID_MARKETER,
        ]);

        // return $video->fakeComments;

        $data['fakeComments'] = $plan->fakeComments
            ->where('type', Comment::POSTPAID_MARKETER)
            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'content' => $item->content,
                    'created_at' => $item->created_at
                ];
            });

        $plan =  ReferralPlan::findOrFail($request->plan);
        $data['realComments'] =  $plan->comments()->where(function ($query) {
            return $query->where('active', true)->orWhere('user_id', auth()->id());
        })
            ->where('type', Comment::POSTPAID_MARKETER)
            ->with('user')->latest()->get()->map(function ($item) {
                $data['name'] =  explode(' ', $item->user->name)[0];
                $data['content'] = $item->content;
                $data['real'] = true;
                $data['created_at'] = $item->created_at;
                return $data;
            });


        return collect($data['realComments'])
            ->push(...$data['fakeComments']) // Add the fake comment
            ->sortByDesc('created_at') // Sort by created_at (latest first)
            ->values() // Reindex collection
            ->toArray();
    }

    public function correctPostpaidReferralsFor($email)
    {
        $user = User::where('email', $email)->first();

        if ($user->referrees->count() >= 15) {
            dd('This user has referrees');
            return;
        }



        $plan = ReferralPlan::where('postpaid', true)->first();;

        $plan['count'] = fake()->numberBetween(20, 30);

        // dd($plan['count']);
        $data['freeReferrals'] = User::whereHas('referral', function ($query) {
            $query->whereNull('referrer_id');
        })
            ->inRandomOrder()->limit($plan['count'])->get();

        // dd($data['freeReferrals']);


        $numbers = $this->generateRandomNonNegativeNumbers($plan['watch_time'] * 60, $plan['count']);

        $referrals =  Referral::whereIn('user_id', $data['freeReferrals']->pluck('id')->toArray())->update([
            'referrer_id' => $user->id,
            'completed' => true
        ]);

        // dd($referrals);

        foreach ($data['freeReferrals'] as $key => $ref) {
            if (isset($numbers[$key])) {
                $refAccount = $ref->account;
                $ref->account()->update([
                    'watch_time' => $refAccount->watch_time + $numbers[$key],
                    'balance' => $refAccount->balance + ($numbers[$key] / 60),
                ]);
            }
        }

        $user->account()->increment('balance', $plan->watch_time * 0.3);

        dd('Successfully added referrals for ' . $email);
    }

    public static function addFakePostpaidComments()
    {
        $commentsJsonFilePath = storage_path('fake_postpaid_referrals_comments.json');
        $commentsJsonData = file_get_contents($commentsJsonFilePath);
        $decodedCommentsData = json_decode($commentsJsonData, true);
        $commentsCollection = collect($decodedCommentsData);


        $usersJsonFilePath = storage_path('random_users.json');
        $usersJsonData = file_get_contents($usersJsonFilePath);
        $decodedUserData = json_decode($usersJsonData, true);
        $usersCollection = collect($decodedUserData);

        $randomUserName  = explode(' ', fake()->randomElement(fake()->randomElement($usersCollection)['names']))[0];
        $selectedCommentsGroup = $commentsCollection->random();

        $selectedComment = fake()->randomElement($commentsCollection['comments']);

        $fakeComment =  FakeComment::create([
            'name' => $randomUserName,
            'content' => $selectedComment,
            'referral_plan_id' => ReferralPlan::inRandomOrder()->first()->id,
            'type' => FakeComment::POSTPAID_MARKETER

        ]);
    }
}
