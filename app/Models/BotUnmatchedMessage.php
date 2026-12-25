<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A message the assistant could not place on a topic — one it met with nothing
 * but its acknowledgement. The member's own words are kept as written, with who
 * wrote them and which assistant was reading, so the desk has a running list of
 * what to teach the assistant next. See {@see \App\Support\ChatBot}.
 */
class BotUnmatchedMessage extends Model
{
    protected $guarded = [];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
