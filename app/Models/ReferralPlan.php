<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralPlan extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];
    private $totalDeposit = 0;

    protected $appends = [
        'data',
        'discount_amount'
    ];


    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function fakeComments()
    {
        return $this->hasMany(FakeComment::class);
    }

    public function getDiscountAmountAttribute()
    {

        $this->totalDeposit = Transaction::where('user_id', auth()->id())->where('type', Transaction::REFERRAL_PLANS)->where('status', Transaction::PROCESSING)->sum('amount');
        if ($this->totalDeposit > 0) {
            return $this->totalDeposit > $this->amount ? 0 : $this->amount - $this->totalDeposit;
        }

        return $this->amount;
    }


    public function getDataAttribute()
    {
        return explode(',', $this->specs);
    }
}
