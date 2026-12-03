<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;
    protected $guarded = [];

    protected $appends = [
        'status_text',
        'type_text',
        'tax_date',
        'date',
        'time',
        'fake_id',
        'older_than_three_days',
        'telegram_date',

    ];

    public function getTelegramDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('D, jS \of M, Y H:i:s T');
    }

    public function getFakeIdAttribute()
    {
        return $this->id + 37833435;
    }
    protected $casts = [
        'data' => 'array',
    ];

    public function getOlderThanThreeDaysAttribute()
    {
        return Carbon::parse($this->created_at)->diffInMinutes(now()) > 60 * 48;
    }

    public function getDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('F jS, Y');
    }

    public function getTimeAttribute()
    {
        return Carbon::parse($this->created_at)->format('h:i A');
    }


    const WITHDRAW = 1;
    const PLAN_SUBSCRIPTION = 4;
    const SIGNUP_BONUS = 2;

    const REFERRAL = 3;
    const TAX = 5;
    const MANUAL_WITHDRAWAL = 6;


    const REFERRAL_PLANS = 7;
    const  YOUTUBER_PLANS = 8;
    const  MANUAL_REPORT = 9;
    const IMMEDIATE_CUSTOMER_SUPPORT = 10;
    const ALTERNATIVE_PUSH = 11;
    const REFUND_GUARANTEE = 12;
    const WITHDRAWAL_TRACKING = 13;
    const CARD_WITHDRAWAL = 14;
    const REFERRAL_LOAN = 15;
    const REFUND_AGREEMENT = 16;
    const CHATROOM_PREMIUM = 17;


    const PENDING = 1;
    const CANCELLED = 4;
    const PROCESSING = 3;
    const COMPLETED = 2;

    const STATUS_TEXT = [
        Transaction::PENDING => 'UNDER REVIEW',
        Transaction::CANCELLED => 'REVOKED',
        Transaction::PROCESSING => 'PROCESSING',
        Transaction::COMPLETED => 'FULFILLED',
    ];

    const TYPE_TEXT = [
        Transaction::WITHDRAW => 'WITHDRAWAL',
        Transaction::PLAN_SUBSCRIPTION => 'PLAN SUBSCRIPTION',
        Transaction::REFERRAL_PLANS => 'REFERRAL PLAN',
        Transaction::SIGNUP_BONUS => 'SIGN UP BONUS',
        Transaction::YOUTUBER_PLANS => 'YOUTUBER PLANS',
        Transaction::REFERRAL => 'REFERRAL COMMISSION',
        Transaction::TAX => 'TAX',
        Transaction::MANUAL_WITHDRAWAL => 'MANUAL WITHDRAWAL',
        Transaction::MANUAL_REPORT => 'MANUAL REPORT',
        Transaction::IMMEDIATE_CUSTOMER_SUPPORT => "IMMEDIATE CUSTOMER SUPPORT",
        self::ALTERNATIVE_PUSH => "ALTERNATIVE PUSH",
        self::REFUND_GUARANTEE => "REFUND GUARANTEE",
        Transaction::WITHDRAWAL_TRACKING => 'WITHDRAW TRACKING',
        Transaction::CARD_WITHDRAWAL => "CARD WITHDRAWAL",
        Transaction::REFERRAL_LOAN => "REFERRAL LOAN",
        self::REFUND_AGREEMENT => 'REFUND AGREEMENT',
        self::CHATROOM_PREMIUM => "CHATROOM PREMIUM",
    ];


    public function getStatusTextAttribute()
    {
        return Transaction::STATUS_TEXT[$this->status] ?? 'UNKNOWN';
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function getTypeTextAttribute()
    {
        return Transaction::TYPE_TEXT[$this->type] ?? 'UNKNOWN';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }





    public function getTaxDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('d/m/Y');
    }
}
