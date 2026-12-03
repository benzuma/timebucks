<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];


    protected $appends = [
        'link',
        // 'completed'
        'date'
    ];

    public function getDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('F jS, Y');
    }

    public function getLinkAttribute()
    {
        return  url('/register') . '?ref=' . $this->code;
    }

    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referrer_id', 'id');
    }

    public function account()
    {
        return $this->hasOne(Account::class, 'user_id', 'user_id');
    }


    public function country()
    {
        return $this->hasOne(Country::class, 'user_id', 'user_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
