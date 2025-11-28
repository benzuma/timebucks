<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Carbon\Carbon;
use Illuminate\Console\Command;

class QuieteTicketNotifications extends Command
{
    protected $signature = 'app:quiete-ticket-notifications';


    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tickets =  Ticket::where('created_at', ">", today()->day(1)->month(8)->year(2025))->get();

        foreach ($tickets as $ticket) {

            $latestMessage = $ticket->messages()->first();

            if ($latestMessage->sent_by && $latestMessage->sent_by != $ticket->user_id && Carbon::parse($latestMessage->created_at)->diffInMinutes(now()) > 60 * 6) {
                TicketMessage::create([
                    'content' => "There has been no update on this ticket for some time. We hope our previous response resolved your concern. Should you require any further clarification or assistance, please do not hesitate to reply to this ticket.",
                    'ticket_id' => $ticket->id,
                    'sent_by' => null,
                    'viewed' => false
                ]);
            }
        }
    }
}
