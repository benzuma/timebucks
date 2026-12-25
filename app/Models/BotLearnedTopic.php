<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A topic the assistant taught itself from a member's question: the words that
 * route to it and the paraphrases to answer with, both written on the spot by
 * the generation service (see {@see \App\Support\FallbackAnswerer}). It is kept
 * apart from the hand-written bank and only answers once a person has approved
 * it, so the assistant never speaks unchosen words to a member.
 */
class BotLearnedTopic extends Model
{
    protected $guarded = [];

    protected $casts = [
        'answers' => 'array',
        'persona' => 'integer',
        'hits' => 'integer',
    ];

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
