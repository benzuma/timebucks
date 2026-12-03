<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];


    protected $appends = [
        'total_deposit',
        'wallet_due',
        'countdown_time',
        'wallet_gen',

    ];

    public function getCountdownTimeAttribute()
    {
        return Carbon::parse($this->activated_at)->addMinutes(60 * 24 * 1);
    }

    public function getWalletDueAttribute()
    {
        return Carbon::parse($this->payment_wallets_updated_at)->addDays(5)->format('F jS, Y h:i A');
    }

    public function getWalletGenAttribute()
    {
        return Carbon::parse($this->payment_wallets_updated_at)->format('F jS, Y h:i A');
    }
    protected $casts = [
        'payment_wallets' => 'array',
        'withdraw_tracking_countdown_date' => 'datetime',
        'uncategorized_watch_window_started_at' => 'datetime',
        'uncategorized_watch_limited_until' => 'datetime',

    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTotalDepositAttribute()
    {

        if ($this->user) {

            return   $this->user->transactions->where('type', Transaction::PLAN_SUBSCRIPTION)->where('status', Transaction::PROCESSING)->sum('amount');
        } else {
            return 0;
        }
    }
}
