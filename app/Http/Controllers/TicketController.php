<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TicketNotification;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function userIndex(Request $request)
    {


        if (!in_array(auth()->user()->email, config('app.superadmins'))) {
            $data['user'] = User::find(auth()->id());
            $data['tickets'] = $data['user']->tickets()
                ->join('ticket_messages', 'tickets.id', '=', 'ticket_messages.ticket_id')
                ->select('tickets.*')
                ->orderBy(DB::raw('MAX(ticket_messages.created_at)'), 'desc')
                ->groupBy('tickets.id')
                ->get();

            $data['ticketNotifications']  = TicketNotification::where('status', true)->get()->map(function ($model) {
                $model['content'] = TicketNotification::formatMessage($model);
                return $model;
            });

            // dd($data['ticketNotifications']);
            return view('pages.tickets', compact('data'));
        } else {
            $data['unreadTicketsCount'] = Ticket::when($request->haveprocessingtransactions == 'true', function ($query) {
                return $query->whereHas('user.transactions', function ($query) {
                    $query->where('status', Transaction::PROCESSING);
                }, '>', 0);
            })->when($request->referrals == 'true', function ($query) {
                return $query->whereHas('user.referees');
            })->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('ticket_messages')
                    ->whereColumn('ticket_messages.ticket_id', '=', 'tickets.id')
                    ->where('ticket_messages.sent_by', '=', DB::raw('tickets.user_id'))
                    ->where('ticket_messages.viewed', false);
            })->count();

            $data['tickets'] = $this->adminTickets();

            if ($request->header('api') == 'true') {
                return $data;
            }

            return view('admin.support.tickets', compact('data'));
        }



        return view('pages.tickets', compact('data'));
    }

    public function adminTickets()
    {
        $request  = request();


        Cookie::queue('ticketsPage', $request->fullUrl());


        // $data = Ticket::when($request->haveprocessingtransactions == 'true', function ($query) {
        //     $query->whereHas('user.transactions', function ($query) {
        //         $query->where('status', Transaction::PROCESSING);
        //     }, '>', 0);
        // })->when($request->noreferrals == 'true', function ($query) {
        //     $query->doesntHave('user.referees');
        // })->when($request->havenoprocessingtransactions == 'true', function ($query) {
        //     $query->whereHas('user.transactions', function ($query) {
        //         $query->where('status', Transaction::PROCESSING);
        //     }, '=', 0);
        // })
        //     ->when($request->havenoprocessingtransactions == 'true', function ($query) {
        //         $query->whereHas('user.transactions', function ($query) {
        //             $query->where('type', Transaction::WITHDRAW)->where('status', Transaction::PENDING);
        //         }, '>', 0);
        //     })
        //     ->when($request->havetransactions == 'true', function ($query) {
        //         $query->has('user.transactions');
        //     })

        //     ->when($request->search, function ($query, $search) {
        //         $query->where('subject', 'like',  "%$search%");
        //     })

        //     ->leftJoin('ticket_messages', function ($join) {
        //         $join->on('tickets.id', '=', 'ticket_messages.ticket_id')
        //             ->whereColumn('ticket_messages.sent_by', '=', 'tickets.user_id')
        //             ->where('ticket_messages.viewed', false);
        //     })
        //     ->select('tickets.*', DB::raw('MAX(ticket_messages.created_at) as latest_message'))
        //     ->groupBy('tickets.id')
        //     ->orderByDesc('latest_message')
        //     ->paginate(10);

        $data = Ticket::when($request->haveprocessingtransactions == 'true', function ($query) {
            $query->whereHas('user.transactions', function ($query) {
                $query->where('status', Transaction::PROCESSING);
            }, '>', 0);
        })->when($request->noreferrals == 'true', function ($query) {
            $query->doesntHave('user.referees');
        })->when($request->havenoprocessingtransactions == 'true', function ($query) {
            $query->whereHas('user.transactions', function ($query) {
                $query->where('status', Transaction::PROCESSING);
            }, '=', 0);
        })
            ->when($request->havenoprocessingtransactions == 'true', function ($query) {
                $query->whereHas('user.transactions', function ($query) {
                    $query->where('type', Transaction::WITHDRAW)->where('status', Transaction::PENDING);
                }, '>', 0);
            })
            ->when($request->havetransactions == 'true', function ($query) {
                $query->has('user.transactions');
            })

            ->when($request->search, function ($query, $search) {
                $query->where('subject', 'like',  "%$search%");
            })
            ->select('tickets.*', DB::raw('
            CASE
                WHEN EXISTS (
                    SELECT 1
                    FROM ticket_messages
                    WHERE ticket_messages.ticket_id = tickets.id
                    AND ticket_messages.sent_by = tickets.user_id  -- The message was sent by the user
                    AND ticket_messages.viewed = 0  -- The message is unviewed
                    ORDER BY ticket_messages.created_at DESC
                    LIMIT 1
                ) THEN 1
                ELSE 0
            END AS has_unviewed_message_by_user
        '))
            ->orderByDesc('has_unviewed_message_by_user')  // Tickets with unviewed messages sent by user come first
            ->orderByDesc('tickets.created_at')  // Optional: order by the creation date of tickets
            ->paginate(10);  // Paginate the results, adjust the number as needed

        return $data;
    }

    public function messageViewed($id)
    {

        $message = TicketMessage::find($id);

        if ($message->ticket->user_id != auth()->id()  &&  !in_array(auth()->user()->email, config('app.superadmins')) && !in_array(auth()->user()->email, config('app.customer-cares'))) {
            abort(404);
        }

        $ticket = $message->ticket;
        if (in_array(auth()->user()->email, config('app.superadmins'))) {
            TicketMessage::where('ticket_id', $message['ticket_id'])
                ->where('sent_by', $ticket['user_id'])
                ->update([
                    'viewed' => true,
                ]);


            $message->ticket()->update([
                'seen_by_admin' => true
            ]);
        } else {
            TicketMessage::where('ticket_id', $message['ticket_id'])
                ->where('sent_by', '!=', $ticket['user_id'])
                ->update([
                    'viewed' => true,
                ]);

            $count = session()->get('ticketNotifications');
            session('ticketNotifications', $count - 1);
        }

        return true;
    }



    public function createTicket()
    {
        return view('pages.create-ticket');
    }

    public function showTicket($id)
    {
        $data['ticket'] = Ticket::findOrFail($id);
        // dd($data['ticket']->messages);

        if ($data['ticket']['user_id'] != auth()->id()  &&  !in_array(auth()->user()->email, config('app.superadmins')) && !in_array(auth()->user()->email, config('app.customer-cares'))) {
            abort(404);
        }

        return view('pages.tickets-show', compact('data'));
    }

    public function editTicket(Request $request)
    {


        $user = $request->user();
        if (!in_array($user->email, config('app.admins'))) {
            $latestTicket = $user->tickets()->latest()->first();
            if ($latestTicket) {
                $latestMessage = $latestTicket->messages()->latest()->first();
                if ($latestMessage->sent_by == $user->id) {
                    return back()->with('fail', 'Please wait for a response to your previous question before submitting a new one.');
                }
            }
        }



        $request->validate([
            'content' => 'required|string',
            'attachments[]' => 'nullable|array',
        ]);


        $ticket = Ticket::find($request->ticket);

        if ($ticket->user_id != auth()->id() && !in_array(auth()->user()->email, config('app.superadmins')) && !in_array(auth()->user()->email, config('app.customer-cares'))) {
            abort(404);
        }


        if ($request->file('attachments')) {
            $savedFilePaths = [];
            foreach ($request->file('attachments') as $attachment) {
                $name =  fake()->md5 . '.' . $attachment->getClientOriginalExtension();
                array_push($savedFilePaths, $name);
                $path = $attachment->storeAs('public', $name);
            }
        }


        // dd($path);

        if (in_array(auth()->user()->email, config('app.admins'))) {
            // NewTicketMessage::dispatch($ticket->user, 'You have received a new ticket message');
            $ticket->update(['seen_by_admin' => true]);
        } else {
            $ticket->update(['seen_by_admin' => false]);
        }


        $ticket->messages()->create([
            'content' => $request->content,
            'attachments' => $savedFilePaths ?? [],
            'sent_by' => auth()->id(),
        ]);

        $ticketsPage = Cookie::get('ticketsPage');;



        // dd(session()->get('ticketsPage'));
        if ($ticketsPage) {

            $ticketsPage = urldecode($ticketsPage);
            return redirect($ticketsPage);
        }



        // toastify()->success('Message sent.');
        return redirect()->route('support.ticket.user.view', ['page' => $request->cookie('paginationPage')]);
    }

    public function create(Request $request)
    {

        $user = User::find(auth()->id());

        $latestTicket = $user->tickets()->latest()->first();
        if ($latestTicket) {

            $latestMessage = $latestTicket->messages()->latest()->first();
            if ($latestMessage->sent_by == $user->id) {
                return back()->with('fail', 'Please wait for a response to your previous question before submitting a new one.');
            }
        }




        $request->validate([
            'subject' => 'required|string',
            'content' => 'required|string',
            'attachments[]' => 'nullable|array',
        ]);



        if ($request->file('attachments')) {
            $savedFilePaths = [];
            foreach ($request->file('attachments') as $attachment) {
                $name =  fake()->md5 . '.' . $attachment->getClientOriginalExtension();
                array_push($savedFilePaths, $name);
                $path = $attachment->storeAs('public', $name);
            }
        }



        $user->tickets()->create(['subject' => $request->subject, "seen_by_admin" => false])->messages()->create([
            'content' => $request->content,
            'attachments' => $savedFilePaths ?? [],
            'sent_by' => auth()->id(),
        ]);


        // toastify()->success('Ticket created successfully');

        return redirect()->route('support.ticket.user.view');
    }

    public function customerSupport(Request $request, $email)
    {

        if (!in_array(auth()->user()->email, config('app.customer-cares')) && !in_array(auth()->user()->email, config('app.superadmins'))) {
            abort(404);
        }

        Cookie::queue('ticketsPage', $request->fullUrl());


        $data['unreadTicketsCount'] = Ticket::whereHas('user.transactions', function ($query) {
            $query->where('status', Transaction::PROCESSING)->where('type', Transaction::PLAN_SUBSCRIPTION);
        }, '=', 0)
            ->whereHas('user.transactions', function ($query) {
                $query->where('type', Transaction::WITHDRAW)->where('status', Transaction::PENDING);
            }, '>', 0)->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('ticket_messages')
                    ->whereColumn('ticket_messages.ticket_id', '=', 'tickets.id')
                    ->where('ticket_messages.sent_by', '=', DB::raw('tickets.user_id'))
                    ->where('ticket_messages.viewed', false);
            })->count();


        // $data['tickets'] = Ticket::whereHas('user.transactions', function ($query) {
        //     $query->where('status', Transaction::PROCESSING);
        // }, '=', 0)
        //     ->whereHas('user.transactions', function ($query) {
        //         $query->where('type', Transaction::WITHDRAW)->where('status', Transaction::PENDING);
        //     })->leftJoin('ticket_messages', function ($join) {
        //         $join->on('tickets.id', '=', 'ticket_messages.ticket_id')
        //             ->whereColumn('ticket_messages.sent_by', '=', 'tickets.user_id')
        //             ->where('ticket_messages.viewed', false);
        //     })
        //     ->select('tickets.*', DB::raw('MAX(ticket_messages.created_at) as latest_message'))
        //     ->groupBy('tickets.id')
        //     ->orderByDesc('latest_message')
        //     ->paginate(20);



        $data['tickets'] = Ticket::select('tickets.*', DB::raw('
        CASE
            WHEN EXISTS (
                SELECT 1
                FROM ticket_messages
                WHERE ticket_messages.ticket_id = tickets.id
                AND ticket_messages.viewed = 0
                AND ticket_messages.sent_by = ' . auth()->id() . '
                ORDER BY ticket_messages.created_at DESC
                LIMIT 1
            ) THEN 1
            ELSE 0
        END AS viewed_by_admin
    '))
            ->orderBy('viewed_by_admin', 'asc')  // Order by the computed 'viewed_by_admin' column
            ->latest()  // If you want to order by creation date as well
            ->paginate(10);  // Paginate the results




        if ($request->header('api') == 'true') {
            return $data;
        }


        return view('pages.admin.customer-support', compact('data'));
    }



    public function showTicketNotification($id)
    {
        $data['ticket'] = TicketNotification::findOrFail($id);
        $data['ticket']['content'] = TicketNotification::formatMessage($data['ticket']);


        return view('pages.show-ticket-notification', compact('data'));
    }

    public function instantCustomerSupport()
    {
        return view('pages.instant-customer-support');
    }
}
