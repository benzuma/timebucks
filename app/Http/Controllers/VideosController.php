<?php

namespace App\Http\Controllers;

use App\Jobs\WatchTimeJob;
use App\Models\Account;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Referral;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoUser;
use Illuminate\Http\Request;

class VideosController extends Controller
{
    public function watch($id)

    {

        $data['video'] =  Video::where('code', $id)->firstOrFail();
        $data['categories'] =  Category::with('videos')->whereId($data['video']->category_id)->get()->map(function ($item) {

            $item->name = 'Related videos';
            return $item;
        });

        $data['comments'] = Comment::where('video_id', $data['video']['id'])->where(function ($query) {
            $query->where('active', true)->orWhere('user_id', auth()->id());
        })->with('user')->latest()->get();

        $data['watchTime'] = (int) auth()->user()->account->watch_time;
        return view('pages.watch-video', compact('data'));
    }


    private $data;
    public function watchTime(Request $request)
    {

        $data = [
            'user' => $request->user(),
            'videoId' => $request->videoId,
            'time' => $request->time,
        ];

        if (fake()->boolean(50)) {
            WatchTimeJob::dispatch($data);
        } else {
            $this->data = $data;
            $user = User::findOrFail($this->data['user']['id']);
            $video = Video::where('code', $this->data['videoId'])->firstOrFail();
            $userVideo = VideoUser::where('user_id', $user['user_id'])->where('video_id', $video['id'])->first();

            if (!$userVideo) {
                VideoUser::create([
                    'user_id' => $user['id'],
                    'video_id' => $video->id
                ]);
            }

            $account =  Account::where('user_id', $user->id)->first();

            if ($account) {
                Account::where('user_id', $user->id)->update([
                    'watch_time' => $this->data['time'] + $account->watch_time,
                    'balance' => (($this->data['time'] / 60) * 0.75) + $account->balance,
                ]);
            }

            $referrerId = $user->referral->referrer_id;

            if ($referrerId) {
                $referralAccount = Account::where('user_id', $referrerId)->first();
                Account::where('user_id', $referrerId)->update([
                    'balance' => (($this->data['time'] / 60) * 0.75
                        * 0.2) +   $referralAccount->balance,
                ]);

                Referral::where('user_id', $user['id'])->update(['completed' => true]);
            }
        }


        return true;
    }

    public function createComment(Request $request)
    {
        $request->validate([
            'video' => 'required',
            'content' => 'required',
            // 'user'=>'required',
        ]);
        // sleep(5);

        $video =  Video::where('code', $request->video)->firstOrFail()->comments()->create([
            'content' => $request->content,
            'user_id' => auth()->id()
        ]);

        $video = Video::where('code', $request->video)->firstOrFail();
        return   $video->comments()->where(function ($query) {
            return $query->where('active', true)->orWhere('user_id', auth()->id());
        })->with('user')->latest()->get();

        return true;
    }



    // public static function
}
