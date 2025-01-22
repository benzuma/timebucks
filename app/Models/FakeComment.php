<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FakeComment extends Model
{
    use HasFactory;

    public const VIDEO = 1;

    public const POSTPAID_MARKETER = 2;

    public const TYPES = [
        FakeComment::VIDEO => "VIDEO",
        FakeComment::POSTPAID_MARKETER => "POSTPAID MARKETER"
    ];

    public function getTypeAttribute($type)
    {
        return FakeComment::TYPES[$type];
    }

    protected $guarded = [];


    protected $appends = [
        'date',
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function getDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('M d, Y g:i A');
    }
}
