<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FakeComment extends Model
{
    use HasFactory;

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
