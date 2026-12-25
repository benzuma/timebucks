<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Support\ChatBot;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Hand the chat to a live agent when the assistant could not answer in time.
 *
 * It is queued behind the "looking it up" line with a short delay, and when it
 * comes due it checks first: if the written answer has already landed, or a
 * person has replied, it does nothing. Otherwise the chat is stamped live for
 * the desk and the member is told a live agent will look into the issue and
 * come back with the answer — so no member is left waiting on a reply the
 * assistant may never manage to write.
 */
class RequestLiveIfUnanswered implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $ticketId,
        public int $afterMessageId,
    ) {
        //
    }

    public function handle(): void
    {
        $ticket = Ticket::find($this->ticketId);

        if (! $ticket || ! $ticket->user) {
            return;
        }

        // Already live — a person was asked for, or the hand-off has run.
        if ($ticket->live_support_requested_at) {
            return;
        }

        // The written answer landed after the "looking it up" line, so the
        // member has been answered and there is nothing to hand over.
        $answered = $ticket->messages()
            ->where('is_bot', true)
            ->where('id', '>', $this->afterMessageId)
            ->where('bot_topic', '!=', 'looking_up')
            ->exists();

        if ($answered) {
            return;
        }

        // A person has already replied since — the desk has the chat already.
        $personAnswered = $ticket->messages()
            ->where('is_bot', false)
            ->whereNotNull('sent_by')
            ->where('sent_by', '!=', $ticket->user_id)
            ->where('id', '>', $this->afterMessageId)
            ->exists();

        if ($personAnswered) {
            return;
        }

        // The search window has closed with no answer: the chat is live, and
        // the member is told a person is taking it on.
        $ticket->forceFill([
            'live_support_requested_at' => now(),
            'seen_by_admin' => false,
        ])->save();

        ChatBot::announceLiveFollowup($ticket);
    }
}
