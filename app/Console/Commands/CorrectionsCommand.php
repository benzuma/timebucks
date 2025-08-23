<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Console\Command;

class CorrectionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:corrections-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        // dd(fake()->ipv4);
        User::where('ip_address', null)->update(['ip_address' => fake()->ipv4]);

        // $users = User::get();

        // foreach ($users as $user) {
        //     $totalReferralEarnings = ($user->referrees->sum('account.watch_time') * 0.2 * 0.75 / 60);
        //     $totalWithdrawal = $user->transactions->where('type', Transaction::WITHDRAW)->sum('amount');
        //     $watchTimeMinutes = $user->account->watch_time * 0.75 / 60;

        //     $user->account()->update([
        //         'balance' => $totalReferralEarnings + $watchTimeMinutes - $totalWithdrawal,
        //     ]);
        // }
    }
}
