<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $guarded = [];

    private $totalDeposit = 0;

    protected $appends = [
        'data',
        'highest_withdrawal_amount_text',
        'discount_amount'
    ];

    public function getHighestWithdrawalAmountTextAttribute()
    {
        return number_format($this->highest_withdrawal_amount, 2);
    }

    public function getDiscountAmountAttribute()
    {

        return 222;
        $this->totalDeposit = Transaction::where('user_id', auth()->id())->where('type', Transaction::PLAN_SUBSCRIPTION)->where('status', Transaction::PROCESSING)->sum('amount');
        if ($this->totalDeposit > 0) {
            return number_format($this->totalDeposit > $this->amount ? 0 : $this->amount - $this->totalDeposit, 2);
        }

        return number_format($this->amount, 2);
    }

    public function getDataAttribute()
    {
        return explode(',', $this->specs);
    }
}
