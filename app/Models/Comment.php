<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $guarded = [];



    public const VIDEO = 1;

    public const POSTPAID_MARKETER = 2;

    public const TYPES = [
        FakeComment::VIDEO => "VIDEO",
        FakeComment::POSTPAID_MARKETER => "POSTPAID MARKETER"
    ];


    public function referralPlan()
    {
        return $this->belongsTo(ReferralPlan::class);
    }

    public function getTypeAttribute($type)
    {
        return FakeComment::TYPES[$type];
    }

    protected $appends = [
        'date',
    ];

    public function getDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('M d, Y g:i A');
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
