<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawTracking extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = ['countdown_date' => 'datetime'];

    public function user()
    {
        return  $this->belongsTo(User::class);
    }
}
