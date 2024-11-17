<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawTracking extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $appends = ['stages_data'];

    protected $casts = ['countdown_date' => 'datetime', 'stages' => 'array'];


    public function getStagesDataAttribute()
    {

        $stages = collect($this->stages);

        dd($stages->sortBy('stage'));
        // dd('ekkjedw');
        dd($this->stages);
    }

    public function user()
    {
        return  $this->belongsTo(User::class);
    }
}
