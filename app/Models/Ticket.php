<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'id' => 'int',
    ];

    protected $appends = [
        'date',
        'message_count',
        // 'viewed_by_admin',
        'not_viewed_by_user'
    ];

    public function getMessageCountAttribute()
    {
        return $this->messages->count();
    }

    const SENDER_COLUMN = 'sender_id';
    const RECEIVER_COLUMN = 'receiver_id';

    public function messages()
    {
        // Newest first, and — when a message and the assistant's own reply
        // land in the same second — the later row wins, decided by id. Without
        // the id tie-break the two order arbitrarily, and the assistant's
        // "looking it up" line stops reading as the newest word, so the typing
        // indicator it drives is swallowed.
        return $this->hasMany(TicketMessage::class)->latest()->latest('id');
    }

    // public function getViewedByAdminAttribute()
    // {
    //     $latestMessage =  $this->messages->first();

    //     return !$latestMessage->viewed && $latestMessage->sent_by != $this->id;
    // }

    public function getNotViewedByUserAttribute()
    {
        $firstMessage =  $this->messages->first();
        return $firstMessage ? $firstMessage['sent_by'] != $this->user_id && !$firstMessage['viewed'] : 0;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function getDateAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }
}
