<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketMessage extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'attachments' => 'array',
    ];

    protected $appends = [
        'date',
        'content'
    ];

    public function getContentAttribute($content)
    {
        return convertUrlsToLinks($content);
    }

    public function sentBy()
    {
        return $this->belongsTo(User::class, 'sent_by', 'id');
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function getDateAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }
}
