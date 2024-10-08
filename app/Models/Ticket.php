<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'id' => 'int',
    ];

    protected $appends = [
        'date',
        'message_count',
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
        return $this->hasMany(TicketMessage::class)->latest();
    }

    public function getNotViewedByUserAttribute()
    {
        // ->where('sent_by', '!=', $this->user_id)
        $firstMessage =  $this->messages->first();

        // dd($firstMessage['sent_by'] != $this->user_id);

        // dd($firstMessage['sent_by'] == $this->user_id);
        return $firstMessage['sent_by'] != $this->user_id && !$firstMessage['viewed'];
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
