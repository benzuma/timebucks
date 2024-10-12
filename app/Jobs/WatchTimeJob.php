<?php

namespace App\Jobs;

use App\Models\Account;
use App\Models\Referral;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoUser;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class WatchTimeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected $data)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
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
                'balance' => ($this->data['time'] / 60) + $account->balance,
            ]);
        }

        $referrerId = $user->referral->referrer_id;

        if ($referrerId) {
            $referralAccount = Account::where('user_id', $referrerId)->first();
            Account::where('user_id', $referrerId)->update([
                'balance' => (($this->data['time'] / 60) * 0.3) +   $referralAccount->balance,
            ]);

            Referral::where('user_id', $user['id'])->update(['completed' => true]);
        }
    }
}
