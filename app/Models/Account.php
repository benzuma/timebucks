<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = [
        'total_deposit'
    ];
    protected $casts = [
        'payment_wallets' => 'array',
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
