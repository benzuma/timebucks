<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Helpers\ModalsHelper;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\TicketNotification;
use App\Models\Transaction;
use App\Models\User;
use App\Rules\NotPhpScript;
use App\Support\ChatBot;
use App\Support\Translation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    /**
     * Work out the language a ticket message was written in and, when it is not
     * English, produce the English translation that admins read alongside the
     * original. Support replies are always English.
     *
     * @return array{lang: ?string, translated_content: ?string}
     */
    private function resolveMessageTranslation(string $content, bool $isSupport): array
    {
        if ($isSupport) {
            return ['lang' => 'en', 'translated_content' => null];
        }

        $userLang = auth()->user()->language ?: detectLanguageFromRequest() ?: 'en';

        if (Translation::isEnglish($userLang)) {
            return ['lang' => $userLang, 'translated_content' => null];
        }

        $result = Translation::translateIfDifferent($content, 'en');

        if ($result === null) {
            return ['lang' => $userLang, 'translated_content' => null];
        }

        return [
            'lang' => $result['source'] ?: $userLang,
            'translated_content' => $result['text'],
        ];
    }

    private function isSupportUser(User $user): bool
    {
        return in_array($user->email, config('app.admins'))
            || in_array($user->email, config('app.superadmins'))
            || in_array($user->email, config('app.customer-cares'));
    }

    public function userIndex(Request $request)
    {

        if (! in_array(auth()->user()->email, config('app.superadmins'))) {
            $data['user'] = User::find(auth()->id());
            $data['tickets'] = $data['user']->tickets()
                ->join('ticket_messages', 'tickets.id', '=', 'ticket_messages.ticket_id')
                ->select('tickets.*')
                ->orderBy(DB::raw('MAX(ticket_messages.created_at)'), 'desc')
                ->groupBy('tickets.id')
                ->get();

            $data['ticketNotifications'] = TicketNotification::where('status', true)->get()->map(function ($model) {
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
                    ->where(function ($query) {
                        // A new message leaves the column null rather than false,
                        // so "not yet viewed" is null or false — the same reading
                        // the UNREAD BOT CHATS filter and the card colour use.
                        $query->whereNull('ticket_messages.viewed')
                            ->orWhere('ticket_messages.viewed', false);
                    });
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
        Cookie::queue('ticketsPage', request()->fullUrl());

        return $this->adminTicketsQuery()->paginate(10);
    }

    /**
     * The desk's ticket query: the ordinary desk filters, plus the live and bot
     * ones, applied from whatever the list URL carries. It is shared by the list
     * itself and by the "next chat" step in a thread, so both read the same set
     * of chats in the same order. A live chat is not pulled out of the ordinary
     * filters — it carries its own filter as well, so nothing the desk already
     * works is ever hidden.
     */
    private function adminTicketsQuery()
    {
        $request = request();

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

        return Ticket::when($request->haveprocessingtransactions == 'true', function ($query) {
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

            ->when($request->havenoprocessingtransactions == 'true', function ($query) {
                $query->whereRelation('user.referral', 'has_postpaid_loan', '=', false);
            })

            ->when($request->havereferralloan == 'true', function ($query) {
                $query->whereRelation('user.referral', 'has_postpaid_loan', '=', true);
            })
            ->when($request->havetransactions == 'true', function ($query) {
                $query->has('user.transactions');
            })

            ->when($request->havereferralloanandwithdrawal == 'true', function ($query) {
                $query->whereRelation('user.referral', 'has_postpaid_loan', '=', true);
            })

            ->when($request->havereferralloanandwithdrawal == 'true', function ($query) {
                $query->whereHas('user.transactions', function ($query) {
                    $query->where('type', Transaction::WITHDRAW);
                }, '>', 0);
            })

            // havereferralloanandwithdrawal

            // Live chats: a person holds the chat. A member asked for one, or an
            // agent has just written and the quiet window has not yet closed.
            // The stamp is lifted only once the assistant takes the chat back, so
            // this set is exactly the chats the desk should watch.
            ->when($request->livechats == 'true', function ($query) {
                $query->whereNotNull('live_support_requested_at');
            })

            // Bot chats: the assistant, not a person, has the last word, so its
            // newest message is the one the member is waiting on. The unread set
            // narrows that to chats holding a member message the desk has not
            // opened yet.
            ->when($request->botchats == 'true', function ($query) {
                $query->whereRaw('(
                    select tm.is_bot
                    from ticket_messages tm
                    where tm.ticket_id = tickets.id
                    order by tm.created_at desc, tm.id desc
                    limit 1
                ) = 1');
            })

            ->when($request->unreadbotchats == 'true', function ($query) {
                $query->whereRaw('(
                    select tm.is_bot
                    from ticket_messages tm
                    where tm.ticket_id = tickets.id
                    order by tm.created_at desc, tm.id desc
                    limit 1
                ) = 1')->whereExists(function ($query) {
                    // A member message the desk has not read yet. The column is
                    // left null rather than false on new messages, so "not yet
                    // viewed" means null or false, not false alone.
                    $query->select(DB::raw(1))
                        ->from('ticket_messages')
                        ->whereColumn('ticket_messages.ticket_id', '=', 'tickets.id')
                        ->where('ticket_messages.sent_by', '=', DB::raw('tickets.user_id'))
                        ->where(function ($query) {
                            $query->whereNull('ticket_messages.viewed')
                                ->orWhere('ticket_messages.viewed', false);
                        });
                });
            })

            ->when($request->search, function ($query, $search) {
                $query->where('subject', 'like', "%$search%");
            })->orderBy('seen_by_admin', 'asc')
            ->oldest();
    }

    public function messageViewed($id)
    {

        $message = TicketMessage::find($id);

        if ($message->ticket->user_id != auth()->id() && ! in_array(auth()->user()->email, config('app.superadmins')) && ! in_array(auth()->user()->email, config('app.customer-cares'))) {
            abort(404);
        }

        $ticket = $message->ticket;
        if ($this->isSupportUser(auth()->user())) {
            TicketMessage::where('ticket_id', $message['ticket_id'])
                ->where('sent_by', $ticket['user_id'])
                ->update([
                    'viewed' => true,
                ]);

            $message->ticket()->update([
                'seen_by_admin' => true,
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
        if ($data['ticket']['user_id'] != auth()->id() && ! in_array(auth()->user()->email, config('app.superadmins')) && ! in_array(auth()->user()->email, config('app.customer-cares'))) {
            abort(404);
        }

        // For the ticket owner, detect and persist their language if it is
        // still missing (e.g. they registered before it was captured).
        if (! $this->isSupportUser(auth()->user())) {
            setUserLanguage();
        }

        $data['userModal'] = ModalsHelper::activeDashboardModal(User::findOrFail($data['ticket']['user_id']));

        // The desk works a filtered list and walks it chat by chat: work out the
        // next chat under the same filter, so the thread can offer a step straight
        // on without going back to the list. Only the desk gets this.
        $viewerIsDesk = in_array(auth()->user()->email, config('app.superadmins'))
            || in_array(auth()->user()->email, config('app.customer-cares'));

        $data['nextTicketId'] = $viewerIsDesk
            ? $this->nextTicketIdInFilter((int) $data['ticket']->id)
            : null;

        return view('pages.tickets-show', compact('data'));
    }

    /**
     * The id of the chat that follows the given one in the desk's list, under
     * whatever filter the request carries. Null when the chat is not in that set
     * or is the last of it, so a thread simply shows no next step.
     */
    private function nextTicketIdInFilter(int $id): ?int
    {
        $ids = $this->adminTicketsQuery()->pluck('id')->map(fn ($value) => (int) $value)->all();

        $position = array_search($id, $ids, true);

        if ($position === false) {
            return null;
        }

        return $ids[$position + 1] ?? null;
    }

    /**
     * The conversation as the viewer should see it right now, for the live
     * refresh that keeps the chat current without a page reload.
     */
    public function ticketMessages($id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->user_id != auth()->id()
            && ! in_array(auth()->user()->email, config('app.superadmins'))
            && ! in_array(auth()->user()->email, config('app.customer-cares'))) {
            abort(404);
        }

        return response()->json($this->threadPayload($ticket));
    }

    /**
     * Render the conversation, as the current viewer sees it, together with a
     * fingerprint the client compares to decide whether anything changed, and
     * the id of a reply that has just been read. Shared by the live refresh and
     * the no-reload message submit, so the two always agree on what is shown.
     */
    private function threadPayload(Ticket $ticket): array
    {
        $data['ticket'] = $ticket;

        $viewerIsSupport = in_array(auth()->user()->email, config('app.superadmins'))
            || in_array(auth()->user()->email, config('app.customer-cares'));

        $html = view('components.ticket-thread', compact('data', 'viewerIsSupport'))->render();

        // The conversation is on screen, so a reply the viewer has not read yet
        // is stamped seen on the way through.
        $latest = $ticket->messages()->first();

        $viewedId = null;

        if ($latest) {
            if ($viewerIsSupport) {
                if (! $ticket->seen_by_admin
                    || ($latest->sent_by == $ticket->user_id && ! $latest->viewed)) {
                    $viewedId = $latest->id;
                }
            } elseif ($latest->sent_by != $ticket->user_id && ! $latest->viewed) {
                $viewedId = $latest->id;
            }
        }

        return [
            'html' => $html,
            'fingerprint' => ($latest?->id ?? 0).':'.$ticket->messages()->count(),
            'viewed_id' => $viewedId,
        ];
    }

    public function editTicket(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'attachments' => 'nullable|array|max:10', // at most 10 files per request
            'attachments.*' => [
                'file',
                'max:5120', // KB => 5MB per file
                'mimes:jpg,jpeg,png,pdf,mp4', // extension check
                'mimetypes:image/jpeg,image/png,application/pdf,video/mp4', // content-type check
                new NotPhpScript,
            ],
        ]);

        $ticket = Ticket::findOrFail($request->ticket);

        if ($ticket->user_id != auth()->id() && ! in_array(auth()->user()->email, config('app.superadmins')) && ! in_array(auth()->user()->email, config('app.customer-cares'))) {
            abort(404);
        }

        if ($request->file('attachments')) {
            $savedFilePaths = [];
            foreach ($request->file('attachments') as $attachment) {
                $name = fake()->md5.'.'.$attachment->getClientOriginalExtension();
                array_push($savedFilePaths, $name);
                $path = $attachment->storeAs('public', $name);
            }
        }

        // dd($path);

        if ($this->isSupportUser(auth()->user())) {
            // NewTicketMessage::dispatch($ticket->user, 'You have received a new ticket message');
            // An agent writing makes the chat live: the desk now holds it, and
            // the assistant stands down until the agent has been quiet for the
            // full two-hour window. The stamp is what the LIVE filter and the
            // assistant's own quiet rule both read.
            $ticket->update(['seen_by_admin' => true, 'live_support_requested_at' => now()]);

            // dd($update);
        } else {
            $ticket->update(['seen_by_admin' => false]);
        }

        $translation = $this->resolveMessageTranslation($request->content, $this->isSupportUser(auth()->user()));

        $ticket->messages()->create([
            'content' => $request->content,
            'attachments' => $savedFilePaths ?? [],
            'sent_by' => auth()->id(),
            'lang' => $translation['lang'],
            'translated_content' => $translation['translated_content'],
            // Freeze the on-duty agent to this reply so older messages keep the
            // agent that sent them even after the rota rotates.
            'agent_name' => $this->isSupportUser(auth()->user()) ? activeAgent() : null,
        ]);

        // A member's own message is answered by the assistant while no person is
        // around, under the same rules the desk has always used: the assistant
        // checks its knowledge bank, and where no bank line covers the question
        // it writes a fresh answer. Its reply (and any "looking it up" line)
        // lands in the thread and shows on the member's next refresh. Anything
        // the assistant throws must never stop the member's own message landing.
        if (! $this->isSupportUser(auth()->user())) {
            try {
                ChatBot::handleIncoming($ticket, (string) $request->content);
            } catch (\Throwable $e) {
                Log::warning('Support assistant failed to answer: '.$e->getMessage());
            }
        }

        // Sent from the chat itself: hand back the conversation as it now
        // stands, so the page can redraw it in place with no reload.
        if ($request->expectsJson() || $request->ajax()) {
            $ticket->load('messages');

            return response()->json(array_merge(['ok' => true], $this->threadPayload($ticket)));
        }

        // The desk works a queue, so a reply returns them to the list to pick up
        // the next chat. A member stays in the conversation they are writing in,
        // so the chat never disappears from under them.
        if ($this->isSupportUser(auth()->user())) {
            $ticketsPage = Cookie::get('ticketsPage');

            if ($ticketsPage) {

                $ticketsPage = urldecode($ticketsPage);

                return redirect($ticketsPage);
            }

            // toastify()->success('Message sent.');
            return redirect()->route('support.ticket.user.view', ['page' => $request->cookie('paginationPage')]);
        }

        return redirect()->route('support.ticket.user.show', ['id' => $ticket->id]);
    }

    /**
     * The member pressed the assistant's "talk to a person" button: record the
     * request as the member's own words, acknowledge it, and hold the assistant
     * back until a person answers.
     */
    public function requestHuman(Request $request)
    {
        $ticket = Ticket::findOrFail($request->ticket);

        if ($ticket->user_id != auth()->id()) {
            abort(404);
        }

        ChatBot::requestHuman($ticket, auth()->user());

        if ($request->expectsJson() || $request->ajax()) {
            $ticket->load('messages');

            return response()->json(array_merge(['ok' => true], $this->threadPayload($ticket)));
        }

        return redirect()->route('support.ticket.user.show', $ticket->id);
    }

    public function create(Request $request)
    {

        $user = $request->user();

        $request->validate([
            'content' => 'required|string',
            'attachments' => 'nullable|array|max:10', // at most 10 files per request
            'attachments.*' => [
                'file',
                'max:5120', // KB => 5MB per file
                'mimes:jpg,jpeg,png,pdf,mp4', // extension check
                'mimetypes:image/jpeg,image/png,application/pdf,video/mp4', // content-type check
                new NotPhpScript,
            ],
        ]);

        if ($request->file('attachments')) {
            $savedFilePaths = [];
            foreach ($request->file('attachments') as $attachment) {
                $name = fake()->md5.'.'.$attachment->getClientOriginalExtension();
                array_push($savedFilePaths, $name);
                $path = $attachment->storeAs('public', $name);
            }
        }

        $translation = $this->resolveMessageTranslation($request->content, $this->isSupportUser($user));

        // The title field has been taken off the form, so the desk is given a
        // short heading drawn from the message itself — the English admins read
        // where the member wrote in another language, otherwise their own words.
        // Collapsed to a single line and cut to a readable length.
        $subject = Str::limit(
            trim(preg_replace('/\s+/', ' ', (string) ($translation['translated_content'] ?: $request->content))),
            60,
            ''
        );

        $ticket = $user->tickets()->create(['subject' => $subject, 'seen_by_admin' => false]);

        $ticket->messages()->create([
            'content' => $request->content,
            'attachments' => $savedFilePaths ?? [],
            'sent_by' => auth()->id(),
            'lang' => $translation['lang'],
            'translated_content' => $translation['translated_content'],
            'agent_name' => $this->isSupportUser($user) ? activeAgent() : null,
        ]);

        // A member's opening message is answered by the assistant exactly as one
        // sent later in the chat is: it posts its "looking it up" line at once —
        // which the chat reads as a typing indicator — and queues the answer to
        // follow. Without this the first message of a new chat was left
        // unanswered, so no typing ever showed. Anything the assistant throws
        // must never stop the member's own message landing.
        if (! $this->isSupportUser($user)) {
            try {
                ChatBot::handleIncoming($ticket, (string) $request->content);
            } catch (\Throwable $e) {
                Log::warning('Support assistant failed to answer: '.$e->getMessage());
            }
        }

        // A member stays in the conversation they just started, so they can keep
        // typing there instead of being dropped back to the ticket list. The
        // desk still returns to its working list to pick up the next chat.
        if ($this->isSupportUser($user)) {
            return redirect()->route('support.ticket.user.view');
        }

        return redirect()->route('support.ticket.user.show', ['id' => $ticket->id]);
    }

    public function customerSupport(Request $request, $email)
    {

        if (! in_array(auth()->user()->email, config('app.customer-cares')) && ! in_array(auth()->user()->email, config('app.superadmins'))) {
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

        $data['tickets'] = Ticket::orderBy('seen_by_admin', 'asc')  // Order by the computed 'viewed_by_admin' column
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
