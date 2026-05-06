<?php

namespace App\Observers;

use App\Models\Chatroom;
use App\Services\MessageModerator;

class ChatroomObserver
{




    public function creating(Chatroom $chat): void
    {

        return;


        if ($chat->status == Chatroom::APPROVED) {
            return;
        }

        $text = (string) ($chat->message ?? '');
        $result = MessageModerator::analyzeText($text);

        $chat->status = $result['is_negative']
            ? Chatroom::FLAGGED
            : Chatroom::APPROVED;

        if ($chat->status === Chatroom::FLAGGED) {
            $chat->flag_reason = 'keyword:' . implode(',', array_slice($result['hits'], 0, 10));
        }
    }



    /**
     * Handle the Chatroom "created" event.
     */
    public function created(Chatroom $chatroom): void
    {
        //
    }

    /**
     * Handle the Chatroom "updated" event.
     */
    public function updated(Chatroom $chatroom): void
    {
        //
    }

    /**
     * Handle the Chatroom "deleted" event.
     */
    public function deleted(Chatroom $chatroom): void
    {
        //
    }

    /**
     * Handle the Chatroom "restored" event.
     */
    public function restored(Chatroom $chatroom): void
    {
        //
    }

    /**
     * Handle the Chatroom "force deleted" event.
     */
    public function forceDeleted(Chatroom $chatroom): void
    {
        //
    }
}
