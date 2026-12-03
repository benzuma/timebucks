<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chatroom extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;


    protected $guarded = [];

    protected $appends = ['date', 'datetime', 'status_text'];

    protected $casts = [
        'data' => 'array'
    ];

    const SYSTEM = 1;
    const USER = 2;

    const TYPE_TEXT = [
        self::SYSTEM => "SYSTEM",
        self::USER => "USER",
    ];

    const STATUS_TEXT = [
        0 => "FLAGGED",
        1 => "PENDING",
        2 => "APPROVED",
    ];

    const FLAGGED = 0;
    const PENDING = 1;
    const APPROVED = 2;

    public function getStatusTextAttribute()
    {
        return self::STATUS_TEXT[$this->status];
    }


    public function getSenderNameAttribute($value)
    {
        return $this->sender_id === 1 ? 'Customer support' : $value;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function getMessageAttribute($message)
    {

        if (preg_match_all('/@(\d+)/', $message, $matches)) {
            $message = $message;
            $numbers = $matches[1];
            foreach ($numbers as $number) {
                $latestUserChat = Chatroom::where('conversation_id', $this->conversation_id)
                    ->where('sender_id', (int) $number)
                    ->first();
                $message =  str_replace('@' . $number, $latestUserChat->sender_name ?? '', $message);
            }

            return $message;
        } else {
            return $message;
        }
    }

    public function getDatetimeAttribute()
    {
        return Carbon::parse($this->created_at)->toIso8601String();
    }

    public function getDateAttribute()
    {

        $time = Carbon::parse($this->created_at);

        $now = Carbon::now();

        if ($time->isToday()) {
            return $time->format('g:i A'); // e.g. 3:45 PM
        } elseif ($time->isYesterday()) {
            return 'Yesterday';
        } elseif ($time->greaterThanOrEqualTo($now->startOfWeek())) {
            return $time->format('l'); // e.g. Monday
        } else {
            return $time->format('d/m/Y'); // e.g. 10/04/2023
        }
    }
}
