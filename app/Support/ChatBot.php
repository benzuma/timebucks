<?php

namespace App\Support;

use App\Http\Controllers\Helpers\NowPaymentHelper;
use App\Jobs\AnswerFallback;
use App\Jobs\RecheckUncreditedDeposit;
use App\Jobs\RequestLiveIfUnanswered;
use App\Models\BotLearnedTopic;
use App\Models\BotUnmatchedMessage;
use App\Models\PaymentMethod;
use App\Models\Referral;
use App\Models\Plan;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * The assistant that covers the gap in the user chat (support tickets).
 *
 * It stands in for the desk while no person is around, in the member's own
 * language, in words paraphrased per member. It is not a person and does not
 * pretend to be one: its replies are marked as the assistant's own, so the
 * thread shows them under the assistant's name and badge rather than an
 * agent's.
 *
 * When it speaks, in one place:
 *
 *  1. Only to the member's last word. A person (or the assistant itself) having
 *     written last means the gap is already closed and the assistant stays out.
 *  2. Never once a person has been asked for, until that person answers — save
 *     for a single acknowledgement at the moment of the request.
 *  3. Never within two hours of a person's last word; the desk has the floor
 *     for that long after every human reply.
 *  4. With a "request a person" button from the fifth reply onwards. Once a
 *     person's last word is more than two hours old the tally starts over, the
 *     assistant chats normally again, and the member may ask for a person once
 *     more.
 *
 * Which assistant a member meets depends on the account: before any withdrawal
 * they meet the first; once a withdrawal of more than a dollar exists on the
 * account — whatever its status — they meet the second, which speaks from the
 * step the dashboard modal the member is currently on. The wording of both, and
 * the answer flow that comes later, live in {@see ChatBotKnowledge}; this class
 * only decides whether to speak and how.
 */
class ChatBot
{
    /** The assistant a member meets before any withdrawal on the account. */
    public const BEFORE_WITHDRAWAL = 1;

    /** The assistant a member meets once a withdrawal exists on the account. */
    public const AFTER_WITHDRAWAL = 2;

    /**
     * The second assistant's loan track: a member who has withdrawn and still
     * carries the referral (marketing) loan meets the same assistant, speaking
     * from its loan bank. It mirrors the dashboard's postpaid-marketer steps
     * (ModalsHelper::sixthModal() and seventhModal()), so the loan answers are
     * only ever spoken to a member actually at that step.
     */
    public const AFTER_WITHDRAWAL_LOAN = 3;

    /**
     * The second assistant's fund-plan track: a member who has withdrawn, owes
     * no referral loan (or has cleared it), and has not yet been mapped into a
     * withdrawal (fund) plan meets the same assistant, speaking from its
     * fund-plan bank. It mirrors the dashboard's classification step
     * (ModalsHelper::eighthModal()), so the fund-plan answers are only ever
     * spoken to a member actually at that step.
     */
    public const AFTER_WITHDRAWAL_PLAN = 4;

    /**
     * The second assistant's plan-upgrade track: a member who has withdrawn and
     * has already paid part of a fund plan, but not yet enough to complete the
     * plan their total withdrawal calls for. It mirrors the dashboard's "wrong
     * class" step (ModalsHelper::ninethModal()), so the upgrade answers are only
     * ever spoken to a member actually at that step.
     */
    public const AFTER_WITHDRAWAL_UPGRADE = 5;

    /**
     * The second assistant's TrackSync track: a member whose fund plan is
     * complete and whose pre-payout tracking scan is running — it mirrors the
     * dashboard's tracking steps (ModalsHelper::eleventhModal() and the
     * completion window of twelfthModal()), so the TrackSync answers are only
     * ever spoken to a member actually at that step. TrackSync follows the
     * classification step and comes before the tax desk, so its number is lower
     * than the tax step's.
     */
    public const AFTER_WITHDRAWAL_TRACKSYNC = 6;

    /**
     * The second assistant's tax track: a member whose tracking scan is
     * complete and who is now at the tax step, with nothing yet paid. It mirrors
     * the dashboard's "Tax Payment Due" step (ModalsHelper::thirteenthModal()),
     * so the tax answers are only ever spoken to a member actually at that step.
     */
    public const AFTER_WITHDRAWAL_TAX = 7;

    /**
     * The second assistant's tax-balance track: a member who has started paying
     * the tax — a tax transaction is in processing — but has not yet paid
     * enough for the tax desk to clear. It sits inside the same dashboard step
     * as the tax track (ModalsHelper::thirteenthModal()), so the remaining-
     * balance answers are only ever spoken to a member actually at that step.
     */
    public const AFTER_WITHDRAWAL_TAX_BALANCE = 8;

    /**
     * The second assistant's MultiHelp track: a member whose tax has been
     * cleared and whose latest tax payment is at least eighteen hours old, so
     * the dashboard opens the MultiHelp Center booking step. It mirrors
     * ModalsHelper::multihelpModal(), so the case-desk answers — what the desk
     * is and how to book a live meeting — are only ever spoken to a member
     * actually at that step.
     */
    public const AFTER_WITHDRAWAL_MULTIHELP = 9;

    /**
     * Whether the assistant may speak an answer it wrote for itself. On: an
     * authored bank line always wins, and where none covers the question the
     * assistant falls back on the answers the writing step has learned and a
     * reviewer has approved — so the bank grows as the desk trains it in the
     * Bot Trainer.
     */
    public const SPEAK_LEARNED_TOPICS = true;

    /**
     * The topics that keep their stored words. Every other answer is written
     * fresh each time by the answer-writing step, with the bank line for the
     * topic handed to it as the knowledge the reply is written from (see
     * App\Support\FallbackAnswerer): the assistant does not speak a stored
     * line, it speaks a new wording of one. Only the greetings, the small talk
     * and the contact line below stay fixed — they are never reworded. The
     * legitimacy statement is not among them: it too is written fresh from its
     * bank line, so a message that pairs a trust or scam worry with another
     * question is answered on both rather than met with the statement alone.
     *
     * A greeting is kept here on purpose. It carries nothing of its own for the
     * writer to reword, while the writer is handed the member's own stage facts
     * on every call (see FallbackAnswerer::stageFacts()), the withdrawal
     * conditions among them. Handed a bare hello and a page of those figures,
     * the writer has been seen to answer the hello with the conditions instead
     * of the greeting — so a hello is spoken from the bank, as its own reply,
     * and never sent to the writer at all. The small talk that asks after the
     * assistant is kept the same way.
     *
     * The answer to a member asking how to contact or reach us (contact_here)
     * is kept here too: it carries nothing of the member's own, and it must
     * stay exactly as written — the assistant handles every issue itself, so
     * the member is told to write their question here and nothing sends them to
     * the chatroom or any other channel for it.
     *
     * @var array<int, string>
     */
    public const FIXED_TOPICS = [
        'greeting',
        'greeting_morning',
        'greeting_afternoon',
        'greeting_evening',
        'how_are_you',
        'contact_here',
    ];

    /**
     * The one fixed topic the payment walkthrough is spoken under, so the
     * ticket shows it is mid-guide and the next screenshot the member sends is
     * read as the next step of that same walkthrough rather than as a fresh
     * question. Set by App\Jobs\AnswerFallback and read back by
     * {@see midPaymentGuide()}.
     */
    public const PAYMENT_GUIDE_TOPIC = 'payment_guide';

    /**
     * The one fixed topic the assistant asks for the wallet address a payment
     * was made to under, when a member says funds they sent have not landed.
     * The next message on the thread is read as that address, the deposit is
     * looked up, and a redeposit to one of the member's own addresses is added
     * there and then (see {@see handleUncreditedDeposit()}).
     */
    public const PAYMENT_ADDRESS_TOPIC = 'payment_address_ask';

    /** How many assistant replies before the "request a person" button. */
    private const CHATS_BEFORE_HUMAN_OFFER = 10;

    /** How long the assistant keeps quiet after a person's last word. */
    private const HUMAN_QUIET_MINUTES = 120;

    /**
     * How long the assistant may spend looking a fresh answer up before the
     * chat is handed to a live agent. Once this window passes with no answer
     * written, the member is told a person will take it on rather than left
     * waiting on a reply that may not come.
     */
    private const LIVE_FALLBACK_MINUTES = 4;

    /**
     * How many times the member must have sent the very same question before
     * the assistant stops trying words alone and invites a screenshot: on the
     * replies after this many, the written answer carries the invitation. More
     * than three repeats, so a member who has asked four times is asked to show
     * the screen instead of asking again.
     */
    private const REPEAT_NUDGE_AFTER = 3;

    /**
     * The most images lifted from one message and handed to the writing step.
     * Mirrors FallbackAnswerer::MAX_IMAGES — the extra names here are filtered
     * before they are ever queued, so the job carries no more than it can read.
     */
    private const MAX_IMAGE_ATTACHMENTS = 2;

    /** The smallest withdrawal request the desk accepts, in dollars. */
    private const USD_MIN = 750;

    /** The largest withdrawal request the desk accepts, in dollars. */
    private const USD_MAX = 3000;

    /**
     * The flat marketer (referral) loan fee, in dollars, that a member who has
     * taken the postpaid marketing service owes. Mirrors ModalsHelper's own
     * figure: the loan clears at 90% of it (see hasOutstandingReferralLoan()).
     */
    private const REFERRAL_LOAN_AMOUNT = 100.0;

    /**
     * Words too common to name a payout method on their own. They sit in
     * everyday withdrawal questions and inside several method names at once
     * ("money" in "Etisalat Mobile Money", "wallet" in "Skrill Wallet"), so a
     * message carrying one of them is never read as naming a method. A full
     * name still matches; only a single generic word is ignored, so a member
     * asking whether they can simply "withdraw money" is not answered as
     * though they had named a method.
     */
    private const METHOD_STOPWORDS = [
        'money', 'cash', 'funds', 'bank', 'transfer', 'wallet', 'pay', 'payment',
        'payments', 'payout', 'payouts', 'online', 'local', 'express', 'direct',
        'instant', 'digital', 'network', 'account', 'balance', 'amount', 'card',
        'credit', 'debit', 'method', 'methods',
    ];

    /**
     * Words that carry no meaning of their own when the assistant reads a
     * message by sense rather than by fixed phrase (see {@see retrieveTopic()}).
     * They are the question words, pronouns and helpers that sit in almost any
     * sentence, so they say nothing about which topic is meant; left in, they
     * would let two unrelated questions look alike. Words of one or two letters
     * are dropped before this list is even consulted.
     */
    private const QUESTION_STOPWORDS = [
        'the', 'and', 'for', 'are', 'was', 'were', 'been', 'being',
        'this', 'that', 'these', 'those', 'there', 'here', 'then', 'than',
        'with', 'without', 'from', 'into', 'onto', 'over', 'under', 'out', 'off',
        'you', 'your', 'yours', 'our', 'ours', 'his', 'her', 'hers', 'its',
        'their', 'theirs', 'they', 'them', 'who', 'whom', 'whose',
        'what', 'when', 'where', 'why', 'how', 'which', 'while',
        'will', 'would', 'can', 'could', 'should', 'shall', 'may', 'might', 'must',
        'have', 'has', 'had', 'does', 'did', 'doing', 'done',
        'not', 'but', 'any', 'all', 'some', 'just', 'still', 'even', 'also',
        'please', 'hello', 'hi', 'hey', 'okay', 'yes', 'yeah',
        'get', 'got', 'getting', 'going', 'gone', 'let', 'lets',
    ];

    /**
     * Phrases that hand the ticket to a person. A member who types any of
     * these is telling the assistant to stand down, and it does — until the
     * desk answers.
     */
    private const LIVE_SUPPORT_PHRASES = [
        'live support', 'live agent', 'live chat', 'live help',
        'human support', 'human help', 'human agent', 'human being',
        'real person', 'real human', 'real agent', 'actual person',
        'talk to a human', 'talk to a person', 'talk to someone', 'talk to an agent',
        'speak to a human', 'speak to a person', 'speak to someone', 'speak to an agent',
        'customer service', 'customer support', 'contact support', 'agent please',
        'reach support', 'reach a human', 'reach a person', 'reach someone', 'reach an agent', 'reach the support',
        // The same request in the tongues our members write in, where the
        // English phrasings above are not what they would type: Arabic and
        // Hausa, so a member asking for a person there is handed over too.
        'احتاج لشخص', 'محتاج لشخص', 'اتكلم مع حد', 'عايز اتكلم مع', 'مع حد حقيقي',
        'ina bukar mutum', 'ina bukar wani mutum', 'ina bukar wani mutun', 'ina son mutum', 'mutun gaskia', 'mutum na gaskiya',
    ];

    /**
     * What the assistant says when a member asks about a step they have not
     * reached. The step is named and nothing is promised: the reply only says
     * that the step cannot be seen on the account yet. These lines answer the
     * one member and are never written down — a step's answer belongs to a
     * member who has reached that step, so it is not kept as a general topic
     * every other member would then be given.
     *
     * @var array<string, array<int, string>>
     */
    private const BEYOND_STEP_LINES = [
        'the referral loan' => [
            "I can't see the referral loan on your account yet.",
            "There's no referral loan on your account that I can see.",
            "I can't see a referral loan on your account, so there's nothing about it to explain yet.",
        ],
        'a fund plan' => [
            "I can't see a fund plan on your account yet.",
            "There's no fund plan on your account that I can see.",
            "I can't see a fund plan on your account, so there's nothing about it to explain yet.",
        ],
        'a plan upgrade' => [
            "I can't see a plan upgrade on your account yet.",
            "There's no plan upgrade on your account that I can see.",
            "I can't see a plan upgrade on your account, so there's nothing about it to explain yet.",
        ],
        'any tax' => [
            "I can't see any tax due on your account yet.",
            "There's no tax on your account that I can see yet.",
            "I can't see any tax on your account, so there's nothing to pay yet.",
        ],
        'the TrackSync install' => [
            "I can't see a TrackSync install on your account yet.",
            "There's no TrackSync install on your account that I can see.",
            "I can't see a TrackSync install on your account, so there's nothing about it to explain yet.",
        ],
        'a MultiHelp case' => [
            "I can't see a MultiHelp case on your account yet.",
            "There's no MultiHelp case on your account that I can see.",
            "I can't see a MultiHelp case on your account, so there's nothing about it to explain yet.",
        ],
    ];

    /**
     * What the assistant says when a matter has no answer inside the member's
     * own step: every answer that fitted the words spoke of a step the member
     * has not reached, so none of them may be said, and there is nothing else
     * to answer with. The reply names no step and promises nothing — it only
     * says that nothing like that can be seen on the account. These lines
     * answer the one member and are never written down.
     *
     * @var array<int, string>
     */
    private const UNSEEN_LINES = [
        "I can't see any such requirement on your account.",
        "There's nothing like that on your account that I can see.",
        "I have no such information on your account to answer that.",
    ];

    /* ------------------------------------------------------------------ */
    /* Which assistant a member meets                                      */
    /* ------------------------------------------------------------------ */

    public static function for(User $user): int
    {
        // Bot 1 — the before-withdrawal assistant — meets a member with no
        // withdrawal on the account. Bot 2 — the after-withdrawal assistant —
        // meets a member once a withdrawal of more than a dollar exists,
        // whatever its status, and speaks from the step of the disbursement
        // schedule the dashboard modal they are currently on. The steps follow
        // one another in order: the invites and marketing, then the classes and
        // categorization plans, then TrackSync, then the tax desk, then
        // MultiHelp. The furthest step reached wins, so a member who has moved
        // past a step is no longer answered from it.
        if (! self::hasWithdrawal($user)) {
            return self::BEFORE_WITHDRAWAL;
        }

        if (self::isInMultihelpStage($user)) {
            return self::AFTER_WITHDRAWAL_MULTIHELP;
        }

        if (self::isInTaxBalanceStage($user)) {
            return self::AFTER_WITHDRAWAL_TAX_BALANCE;
        }

        if (self::isInTaxStage($user)) {
            return self::AFTER_WITHDRAWAL_TAX;
        }

        if (self::isInTrackSyncStage($user)) {
            return self::AFTER_WITHDRAWAL_TRACKSYNC;
        }

        if (self::isInUpgradeStage($user)) {
            return self::AFTER_WITHDRAWAL_UPGRADE;
        }

        if (self::isInFundPlanStage($user)) {
            return self::AFTER_WITHDRAWAL_PLAN;
        }

        // The invites step, which rides together with the marketing step: once
        // the withdrawal is past its window and the team minimums are still
        // short — fifteen invited friends whose watching totals 1,500 minutes —
        // the member is on the invites modal (ModalsHelper::fourthModal()), and
        // the disbursement waits on the team. A member who has hired a marketer
        // to do the inviting for them, and still owes that fee, sits on the same
        // step (the fifth, sixth and seventh modals), so both reach this bank.
        if (self::isPastWithdrawalWindow($user) && ! self::hasMinimumRequirements($user)) {
            return self::AFTER_WITHDRAWAL_LOAN;
        }

        if (self::hasOutstandingReferralLoan($user)) {
            return self::AFTER_WITHDRAWAL_LOAN;
        }

        return self::AFTER_WITHDRAWAL;
    }

    /**
     * Whether a withdrawal of more than a dollar sits on the account, of either
     * kind and in any status. This is the line between the two assistants: a
     * member with such a withdrawal meets Bot 2, whatever state the request is
     * in.
     */
    private static function hasWithdrawal(User $user): bool
    {
        return $user->transactions()
            ->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])
            ->where('amount', '>', 1)
            ->exists();
    }

    /**
     * The member's most recent withdrawal, of either kind, or null when none
     * exists. Read the way ModalsHelper reads it, so the assistant and the
     * dashboard agree on which request is the member's current one.
     */
    private static function latestWithdrawal(User $user)
    {
        return $user->transactions()
            ->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])
            ->latest()
            ->first();
    }

    /**
     * How many minutes have passed since the member's most recent withdrawal.
     * Mirrors ModalsHelper::withdrawalAgeInMinutes().
     */
    private static function withdrawalAgeInMinutes(User $user): int
    {
        $withdrawal = self::latestWithdrawal($user);

        if (! $withdrawal) {
            return PHP_INT_MAX;
        }

        return (int) Carbon::parse($withdrawal->created_at)->diffInMinutes(now(), true);
    }

    /**
     * Whether the withdrawal is past the one-day window in which it is still
     * simply being acknowledged. Mirrors ModalsHelper::isPastWithdrawalWindow().
     */
    private static function isPastWithdrawalWindow(User $user): bool
    {
        return self::hasWithdrawal($user) && self::withdrawalAgeInMinutes($user) >= 60 * 24;
    }

    /**
     * The member's total requested withdrawal, of both kinds. Mirrors
     * ModalsHelper::setTotalWithdrawalAmount().
     */
    private static function totalWithdrawalAmount(User $user): float
    {
        return (float) $user->transactions()
            ->whereIn('type', [Transaction::WITHDRAW, Transaction::CARD_WITHDRAWAL])
            ->sum('amount');
    }

    /**
     * Whether the member's team meets the processing minimums: at least fifteen
     * invited friends whose watching totals 1,500 minutes. Mirrors
     * ModalsHelper::setMinimumRequirements().
     */
    private static function hasMinimumRequirements(User $user): bool
    {
        $user->loadMissing('referrees.user.account');
        $referrees = $user->referrees ?? collect();

        if ($referrees->count() < 15) {
            return false;
        }

        $minutes = (int) floor($referrees->sum(static function ($referral): int {
            return (int) optional(optional($referral->user)->account)->watch_time;
        }) / 60);

        return $minutes >= 1500;
    }

    /**
     * Whether the member holds the postpaid (borrowed) marketing seat. Mirrors
     * ModalsHelper::setHasPostpaidLoan().
     */
    private static function hasPostpaidLoan(User $user): bool
    {
        return (bool) optional($user->referral)->has_postpaid_loan;
    }

    /**
     * What the member has paid toward the flat marketer loan. Mirrors
     * ModalsHelper::setReferralLoanData().
     */
    private static function referralLoanPaid(User $user): float
    {
        return (float) $user->transactions()
            ->where('type', Transaction::REFERRAL_LOAN)
            ->where('status', Transaction::PROCESSING)
            ->sum('amount');
    }

    /**
     * Whether the member still owes the referral (marketing) loan: they hold
     * the postpaid seat and have not yet cleared 90% of the flat $100 fee. A
     * member in this position is at the loan step — ModalsHelper's sixth and
     * seventh modals — and is answered from the loan bank.
     */
    private static function hasOutstandingReferralLoan(User $user): bool
    {
        if (! self::hasPostpaidLoan($user)) {
            return false;
        }

        return self::referralLoanPaid($user) < self::REFERRAL_LOAN_AMOUNT * 0.9;
    }

    /**
     * The member's borrowed-versus-own referral split, as the team page reads
     * it: a borrowed referral is a member whose own account was registered
     * before the member's, so it could only have come through a hired
     * (postpaid) marketer; the member's own are those who registered after
     * them. A borrowed seat is on the account when the member holds the
     * postpaid loan or any such referral sits beneath them.
     *
     * @return array{hasBorrowedService: bool, borrowedCount: int, ownCount: int}
     */
    private static function borrowStatus(User $user): array
    {
        $joinedAt = $user->created_at;

        $borrowed = Referral::has('user')
            ->where('referrer_id', $user->id)
            ->whereHas('user', static function ($query) use ($joinedAt) {
                $query->where('created_at', '<', $joinedAt);
            })
            ->count();

        $own = Referral::has('user')
            ->where('referrer_id', $user->id)
            ->whereHas('user', static function ($query) use ($joinedAt) {
                $query->where('created_at', '>', $joinedAt);
            })
            ->count();

        return [
            'hasBorrowedService' => (bool) optional($user->referral)->has_postpaid_loan || $borrowed > 0,
            'borrowedCount' => (int) $borrowed,
            'ownCount' => (int) $own,
        ];
    }

    /**
     * Whether any fund-plan payment is already on the account. Mirrors
     * ModalsHelper::setHasPaidPlan().
     */
    private static function hasPaidPlan(User $user): bool
    {
        return $user->transactions()
            ->where('type', Transaction::PLAN_SUBSCRIPTION)
            ->where('status', Transaction::PROCESSING)
            ->exists();
    }

    /**
     * Whether the member is at the classes / categorization step: the
     * withdrawal is past its window, the team minimums are met, no fund plan is
     * paid yet, and no unfinished loan is holding it back. Mirrors
     * ModalsHelper::eighthModal() — the "still unclassified" step.
     */
    private static function isInFundPlanStage(User $user): bool
    {
        return self::isPastWithdrawalWindow($user)
            && self::hasMinimumRequirements($user)
            && ! self::hasPaidPlan($user)
            && ! self::hasOutstandingReferralLoan($user);
    }

    /**
     * Whether the member is at the plan-upgrade step: they have paid part of a
     * fund plan, but not yet enough to complete the plan their total withdrawal
     * falls into — the dashboard's "you chose a wrong class" step
     * (ModalsHelper::ninethModal()). The same bracket and the same 90%
     * threshold are used, so the upgrade answers stay inside that step.
     */
    private static function isInUpgradeStage(User $user): bool
    {
        $plan = self::requiredPlanFor($user);

        if (! $plan) {
            return false;
        }

        $paid = self::planPaidAmount($user);

        // Nothing paid yet means the member is still at the classify step, not
        // the upgrade step; nothing left to pay means they have moved past it.
        return $paid > 0 && $paid < (float) $plan->amount * 0.9;
    }

    /**
     * The fund plan the member's total withdrawal falls into, or null when no
     * plan bracket covers it. Mirrors ModalsHelper's bracket lookup so the
     * assistant and the dashboard agree on which plan is required.
     */
    private static function requiredPlanFor(User $user): ?Plan
    {
        $totalWithdrawal = self::totalWithdrawalAmount($user);

        if ($totalWithdrawal <= 0) {
            return null;
        }

        return Plan::orderBy('lowest_withdrawal_amount', 'desc')->get()->first(
            static fn (Plan $plan) => $totalWithdrawal >= $plan->lowest_withdrawal_amount
                && $totalWithdrawal <= $plan->highest_withdrawal_amount
        );
    }

    /**
     * What the member has already put toward a fund plan: the summed processing
     * plan-subscription payments on the account.
     */
    private static function planPaidAmount(User $user): float
    {
        return (float) $user->transactions()
            ->where('type', Transaction::PLAN_SUBSCRIPTION)
            ->where('status', Transaction::PROCESSING)
            ->sum('amount');
    }

    /**
     * Whether the member's plan is complete: the processing plan payments have
     * reached 90% of the plan their withdrawal calls for. Mirrors
     * ModalsHelper::hasCompletedPlanCoverage().
     */
    private static function hasCompletedPlanCoverage(User $user): bool
    {
        $plan = self::requiredPlanFor($user);

        if (! $plan) {
            return false;
        }

        return self::planPaidAmount($user) >= ((float) $plan->amount * 0.9);
    }

    /**
     * Whether the member's plan is complete and their withdrawal is past its
     * window. Mirrors ModalsHelper::hasPaidAndCompletedPlan().
     */
    private static function hasPaidAndCompletedPlan(User $user): bool
    {
        return self::hasWithdrawal($user)
            && self::isPastWithdrawalWindow($user)
            && self::hasPaidPlan($user)
            && self::hasCompletedPlanCoverage($user);
    }

    /**
     * The member's own TrackSync record on the withdrawal, as the tracking page
     * reads it — null when the scan has not been opened.
     */
    private static function withdrawTracking(User $user)
    {
        $user->loadMissing('withdrawTracking');

        return $user->withdrawTracking;
    }

    /**
     * The cleared-error figure on the member's tracking record, 0 when there is
     * none. The tracking page clears the scan at 100%.
     */
    private static function trackingClearedError(User $user): float
    {
        return (float) optional(self::withdrawTracking($user))->cleared_error;
    }

    /**
     * How many minutes have passed since the account was activated — the plan
     * completion stamp the disbursement counts from. Mirrors
     * ModalsHelper::activatedAgeInMinutes(); PHP_INT_MAX when it is not set.
     */
    private static function activatedAgeInMinutes(User $user): int
    {
        $user->loadMissing('account');

        if (! optional($user->account)->activated_at) {
            return PHP_INT_MAX;
        }

        return (int) Carbon::parse($user->account->activated_at)->diffInMinutes(now(), true);
    }

    /**
     * The member's latest tracking transaction, or null. Mirrors
     * ModalsHelper::setLatestTrackingTransaction().
     */
    private static function latestTrackingTransaction(User $user)
    {
        return $user->transactions()
            ->where('type', Transaction::WITHDRAWAL_TRACKING)
            ->whereIn('status', [Transaction::PROCESSING, Transaction::COMPLETED])
            ->orderByDesc('updated_at')
            ->orderByDesc('created_at')
            ->first();
    }

    /**
     * How many minutes have passed since the tracking record last moved.
     * Mirrors ModalsHelper::latestTrackingAgeInMinutes().
     */
    private static function latestTrackingAgeInMinutes(User $user): int
    {
        $transaction = self::latestTrackingTransaction($user);

        if (! $transaction) {
            return PHP_INT_MAX;
        }

        return (int) Carbon::parse($transaction->updated_at ?? $transaction->created_at)->diffInMinutes(now(), true);
    }

    /**
     * Whether the member's pre-payout scan has completed: the plan is complete,
     * the payout window has opened, and the tracking record has cleared to
     * 100%. Mirrors ModalsHelper::hasCompletedTracking().
     */
    private static function trackingHasCompleted(User $user): bool
    {
        return self::hasPaidAndCompletedPlan($user)
            && self::activatedAgeInMinutes($user) > 60 * 48
            && self::withdrawTracking($user)
            && self::trackingClearedError($user) >= 100;
    }

    /**
     * The member's own TrackSync scan progress, as the tracking page reads it:
     * the cleared-error figure on the member's tracking record, held between 0
     * and 100. Zero when the scan has not been opened.
     */
    private static function trackSyncProgress(User $user): float
    {
        return max(0.0, min(100.0, self::trackingClearedError($user)));
    }

    /**
     * Whether the member is at the TrackSync step. The scan is running while the
     * plan is complete and the tracking record has not cleared to 100% — the
     * dashboard's own tracking step (ModalsHelper::eleventhModal()) — and it
     * stays the member's step through its short completion window, before the
     * tax desk opens (the twelfth modal).
     */
    private static function isInTrackSyncStage(User $user): bool
    {
        if (! self::hasWithdrawal($user)) {
            return false;
        }

        if (self::hasPaidAndCompletedPlan($user)
            && self::activatedAgeInMinutes($user) > 60 * 48
            && (! self::withdrawTracking($user) || self::trackingClearedError($user) < 100)) {
            return true;
        }

        return self::trackingHasCompleted($user)
            && self::latestTrackingAgeInMinutes($user) < 6 * 60;
    }

    /**
     * What the member has paid toward the tax desk, in processing.
     */
    private static function taxPaidAmount(User $user): float
    {
        return (float) $user->transactions()
            ->where('type', Transaction::TAX)
            ->where('status', Transaction::PROCESSING)
            ->sum('amount');
    }

    /**
     * Whether the member's tax has been cleared: the processing tax payments
     * have passed 90% of the flat 4% charge on the total withdrawal. Mirrors
     * ModalsHelper::setHasCompletedTax().
     */
    private static function hasCompletedTax(User $user): bool
    {
        return self::taxPaidAmount($user) > (self::totalWithdrawalAmount($user) * 0.04 * 0.9);
    }

    /**
     * The member's latest tax transaction, or null. Mirrors
     * ModalsHelper::setLatestTaxTransaction().
     */
    private static function latestTaxTransaction(User $user)
    {
        return $user->transactions()
            ->where('type', Transaction::TAX)
            ->whereIn('status', [Transaction::PROCESSING, Transaction::COMPLETED])
            ->orderByDesc('updated_at')
            ->orderByDesc('created_at')
            ->first();
    }

    /**
     * How many minutes have passed since the latest tax payment moved. Mirrors
     * ModalsHelper::latestTaxAgeInMinutes().
     */
    private static function latestTaxAgeInMinutes(User $user): int
    {
        $transaction = self::latestTaxTransaction($user);

        if (! $transaction) {
            return PHP_INT_MAX;
        }

        return (int) Carbon::parse($transaction->updated_at ?? $transaction->created_at)->diffInMinutes(now(), true);
    }

    /**
     * Whether the member is at the tax step: the tracking step is past its
     * six-hour completion window and the tax has not yet been cleared. Mirrors
     * ModalsHelper::thirteenthModal() — the "tax payment due" step.
     */
    private static function isInTaxStage(User $user): bool
    {
        return self::trackingHasCompleted($user)
            && self::latestTrackingAgeInMinutes($user) > 6 * 60
            && ! self::hasCompletedTax($user);
    }

    /**
     * Whether the member is at the tax-balance step: they have begun paying the
     * tax but are still short of the desk's clearance threshold. It sits inside
     * the same dashboard step as the tax track, so it is read ahead of it.
     */
    private static function isInTaxBalanceStage(User $user): bool
    {
        return self::isInTaxStage($user) && self::taxPaidAmount($user) > 0;
    }

    /**
     * Whether the member is at the MultiHelp case-desk step: the tax has been
     * cleared and the latest tax payment is at least eighteen hours old, so the
     * dashboard opens the booking step. Mirrors ModalsHelper::multihelpModal().
     */
    private static function isInMultihelpStage(User $user): bool
    {
        return self::hasCompletedTax($user)
            && self::latestTaxTransaction($user) !== null
            && self::latestTaxAgeInMinutes($user) >= 60 * 18;
    }

    /**
     * The member's tax figures for the withdrawal: what is still owed (:due)
     * and the full charge (:charged). This site levies a flat 4% of the total
     * withdrawal, cleared at 90% of it (see ModalsHelper::setHasCompletedTax()),
     * so no separate waiver applies and the waiver is always zero.
     *
     * @return array{due: float, waiver: float, charged: float}
     */
    private static function taxBreakdown(User $user): array
    {
        $charged = round(self::totalWithdrawalAmount($user) * 0.04, 2);
        $paid = self::taxPaidAmount($user);

        return [
            'due' => round(max($charged - $paid, 0), 2),
            'waiver' => 0.0,
            'charged' => $charged,
        ];
    }

    /**
     * The fund plans as the platform actually offers them, in bracket order:
     * each plan's name, its amount, and the withdrawal range it covers. Read
     * from the plans table, so the assistant, the answer-writing step and the
     * dashboard all quote the same figures — a member is never told a fund-plan
     * amount the plan page does not show.
     *
     * @return array<int, array{name: string, amount: float, range: string}>
     */
    public static function fundPlanTiers(): array
    {
        try {
            // The bracket column is stored as text, so the order has to be
            // settled on the numbers themselves — ordered as strings, the
            // ladder would come back scrambled and the top bracket mislabelled.
            $plans = Plan::all()->sortBy(
                static fn (Plan $plan): float => (float) $plan->lowest_withdrawal_amount
            )->values();
        } catch (\Throwable $e) {
            return [];
        }

        $tiers = [];
        $last = $plans->count() - 1;

        foreach ($plans as $index => $plan) {
            $low = (float) $plan->lowest_withdrawal_amount;
            $high = (float) $plan->highest_withdrawal_amount;

            if ($index === $last) {
                $range = 'above '.number_format($low);
            } elseif ($low <= 0) {
                $range = 'up to '.number_format($high);
            } else {
                $range = number_format($low).' to '.number_format($high);
            }

            $tiers[] = [
                'name' => (string) $plan->name,
                'amount' => (float) $plan->amount,
                'range' => $range,
            ];
        }

        return $tiers;
    }

    /* ------------------------------------------------------------------ */
    /* Entry points used by the controller                                 */
    /* ------------------------------------------------------------------ */

    /**
     * A member has sent a message: note a request for a person if that is what
     * they asked for, then answer as the assistant when the rules allow.
     */
    public static function handleIncoming(Ticket $ticket, string $text): ?TicketMessage
    {
        if (self::isLiveSupportRequest($text) && ! $ticket->live_support_requested_at) {
            $ticket->forceFill([
                'live_support_requested_at' => now(),
                'seen_by_admin' => false,
            ])->save();

            // Tell the member the request is in and let them brief the agent.
            // The assistant then stands down until a person answers.
            return self::announceHumanRequest($ticket);
        }

        return self::respond($ticket);
    }

    /**
     * Tell the admin desk about a Capitec deposit claim, so it can be approved.
     *
     * A member who names Capitec, says the money is in, and sends the receipt
     * as a screenshot is claiming a deposit only the desk can approve. The
     * member's details, their own words, the receipt picture(s) and a link to
     * the ticket go to the approval chat on Telegram — quiet, and only once the
     * assistant has already answered. The member is never told anything was
     * sent, and any failure is swallowed so the member's chat is never touched.
     *
     * @param  array<int, string>  $images  The member's own picture files.
     */
    private static function forwardCapitecDeposit(Ticket $ticket, string $text, array $images): void
    {
        try {
            // A receipt is required, and the member's words must both name
            // Capitec and say the money is in — a question about how to deposit
            // is not a claim, and ZAR alone without Capitec is not read.
            if ($images === []) {
                return;
            }

            if (! self::mentionsCapitec($text) || ! self::claimsDeposit($text)) {
                return;
            }

            $user = $ticket->user;

            if (! $user) {
                return;
            }

            $chatId = (string) config('app.telegram-approvals-chat-id');
            $token = (string) config('app.telegram-support-bot');

            if ($chatId === '' || $token === '') {
                return;
            }

            $country = (string) optional($user->country)->name;
            $link = route('support.ticket.user.show', $ticket->id);

            $body = implode("\n", [
                '<b>NEW CAPITEC DEPOSIT CLAIM</b>',
                '',
                '<b>Member ID:</b> '.$user->id,
                '<b>Name:</b> '.self::noticeText((string) $user->name),
                '<b>Email:</b> '.self::noticeText((string) $user->email),
                '<b>Country:</b> '.self::noticeText($country),
                '<b>Ticket:</b> '.$ticket->id,
                '',
                '<b>Member message:</b>',
                self::noticeText($text),
                '',
                '<b>Ticket link:</b> '.$link,
            ]);

            Http::retry(3, 800, throw: false)
                ->connectTimeout(15)
                ->timeout(20)
                ->post('https://api.telegram.org/bot'.$token.'/sendMessage', [
                    'chat_id' => $chatId,
                    'text' => $body,
                    'parse_mode' => 'HTML',
                    'disable_web_page_preview' => true,
                ]);

            $total = count($images);

            foreach ($images as $index => $name) {
                $path = Storage::disk('local')->path('ticket-attachments/'.$name);

                if (! is_file($path)) {
                    continue;
                }

                $bytes = @file_get_contents($path);

                if ($bytes === false) {
                    continue;
                }

                Http::retry(3, 800, throw: false)
                    ->connectTimeout(15)
                    ->timeout(60)
                    ->attach('photo', $bytes, $name)
                    ->post('https://api.telegram.org/bot'.$token.'/sendPhoto', [
                        'chat_id' => $chatId,
                        'caption' => 'Receipt '.($index + 1).' of '.$total.' — ticket #'.$ticket->id,
                    ]);
            }
        } catch (\Throwable $e) {
            // A note to the desk must never break the member's chat.
            Log::warning('Capitec deposit admin notice failed: '.$e->getMessage());
        }
    }

    /**
     * A value readied for a Telegram HTML caption: trimmed, kept short enough
     * for the message limit, and escaped so a member's own words cannot be read
     * as markup and rejected.
     */
    private static function noticeText(string $value): string
    {
        return e(mb_substr(trim($value), 0, 3500));
    }

    /**
     * Whether the member's own words name Capitec — the rail a claim has to be
     * about. The bank's name or its Send Cash product counts.
     */
    private static function mentionsCapitec(string $text): bool
    {
        $text = mb_strtolower($text);

        foreach (['capitec', 'cash send', 'cashsend', 'send cash', 'cash sent'] as $needle) {
            if (mb_strpos($text, $needle) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether the member's own words say the money is already in — a deposit
     * done, as opposed to a question about how to deposit.
     */
    private static function claimsDeposit(string $text): bool
    {
        $text = mb_strtolower($text);

        foreach ([
            'deposited', 'done a deposit', 'made a deposit', 'deposit done',
            'deposit made', 'deposit is done', 'deposit complete', 'i made a deposit',
            'i paid', 'i have paid', "i've paid", 'ive paid', 'already paid', 'paid already',
            'i sent', 'i have sent', "i've sent", 'ive sent', 'sent the money', 'money sent',
            'i transferred', 'i have transferred', 'i transferred',
            'payment done', 'payment made', 'made payment', 'made a payment',
            'i made payment', 'i made a payment', 'proof of payment',
            'here is the receipt', 'here is my receipt', 'receipt attached',
            'this is my receipt', 'sent the receipt', 'here is the proof',
        ] as $needle) {
            if (mb_strpos($text, $needle) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * A member pressed the "request a person" button: record the request as
     * their own message, acknowledge it, and hold the assistant back until the
     * desk answers.
     */
    public static function requestHuman(Ticket $ticket, User $user): void
    {
        $seed = (string) $user->id;
        $english = self::renderEnglish('human_requested', $seed, self::for($user));
        $lang = $user->language ?: 'en';
        $localized = self::localize($english, $lang);

        $ticket->forceFill([
            'live_support_requested_at' => now(),
            'seen_by_admin' => false,
        ])->save();

        $ticket->messages()->create([
            'content' => $localized['text'] ?? $english,
            'attachments' => [],
            'sent_by' => $user->id,
            'translated_content' => $localized ? $english : null,
        ]);

        // The assistant's acknowledgement, so the member knows a person is on
        // the way and can send a well-detailed question for that person.
        self::announceHumanRequest($ticket);
    }

    /**
     * The assistant's acknowledgement that a person has been asked for: the
     * request is in, someone is coming, and the member can sharpen their
     * question for that person. Spoken once, at the moment of the request.
     */
    private static function announceHumanRequest(Ticket $ticket): ?TicketMessage
    {
        try {
            $user = $ticket->user;

            if (! $user) {
                return null;
            }

            $seed = (string) $user->id;
            $lang = $user->language ?: 'en';
            $notice = self::renderEnglish('human_requested_notice', $seed, self::for($user));

            if ($notice === '') {
                return null;
            }

            $localized = self::localize($notice, $lang);

            return $ticket->messages()->create([
                'content' => $notice,
                'attachments' => [],
                'sent_by' => null,
                'agent_name' => null,
                'is_bot' => true,
                'bot_topic' => 'human_requested_notice',
                'bot_offer_human' => false,
                'translated_content' => $localized['text'] ?? null,
            ]);
        } catch (\Throwable $e) {
            // The request still stands even if the acknowledgement could not be
            // written; the assistant never breaks the chat.
            Log::warning('Chat bot hand-off notice failed: '.$e->getMessage());

            return null;
        }
    }

    /**
     * The assistant's notice that it could not answer in time and a live agent
     * is taking the chat on: a person will look into the issue and come back
     * with the answer. Spoken once, when the search window closes with nothing
     * written, and the chat is stamped live alongside it so the desk picks it
     * up. Returns the message, or null when nothing could be written.
     */
    public static function announceLiveFollowup(Ticket $ticket): ?TicketMessage
    {
        try {
            $user = $ticket->user;

            if (! $user) {
                return null;
            }

            $seed = (string) $user->id;
            $lang = $user->language ?: 'en';
            $notice = self::renderEnglish('live_followup', $seed, self::for($user));

            if ($notice === '') {
                return null;
            }

            $localized = self::localize($notice, $lang);

            return $ticket->messages()->create([
                'content' => $notice,
                'attachments' => [],
                'sent_by' => null,
                'agent_name' => null,
                'is_bot' => true,
                'bot_topic' => 'live_followup',
                'bot_offer_human' => false,
                'translated_content' => $localized['text'] ?? null,
            ]);
        } catch (\Throwable $e) {
            // The chat is already live even if the notice could not be written.
            Log::warning('Chat bot live follow-up notice failed: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Produce the assistant's reply, if the rules say it should speak at all.
     * Returns null when it stays quiet, which is the common case.
     */
    public static function respond(Ticket $ticket): ?TicketMessage
    {
        try {
            if (! self::shouldRespond($ticket)) {
                return null;
            }

            $user = $ticket->user;

            if (! $user) {
                return null;
            }

            $lang = $user->language ?: 'en';

            // The member meets one of two assistants — the one before any
            // withdrawal and the one after — and each keeps its own wording.
            // Folding the persona into the seed makes that choice real now,
            // before the answer flow fills in what each of them knows.
            $persona = self::for($user);
            $seed = $user->id.'|'.$persona;

            $last = $ticket->messages()->first();
            $lastText = (string) optional($last)->content;

            // The images on the member's own message, if any: lifted here and
            // handed to the answer-writing step, so a question that comes with a
            // screenshot is answered from what the picture actually shows.
            $images = self::imageAttachmentNames((array) optional($last)->attachments);

            // Every message is read the same way: the assistant looks it up in
            // its knowledge bank, and where no bank line covers it the answer
            // is written fresh (see App\Support\FallbackAnswerer). Nothing is
            // resolved against the member's own account ahead of that lookup,
            // so nothing the words alone cannot settle is intercepted here.

            // A picture is read, not matched. A message that carries a
            // screenshot goes to the answer-writing step whatever its words
            // match — a line like "help with this image" would otherwise be
            // caught by the "help" topic and answered from it, the picture never
            // looked at. The words still travel with it; the step reads both.
            // A member already inside the payment walkthrough whose payment has
            // gone wrong — they say it failed or throws an error, or their
            // account is suspended or blocked by the payment merchant — is kept
            // in the walkthrough rather than handed to the bank: the
            // answer-writing step asks for a screenshot of the error first and
            // only once that screenshot confirms it points them at the payment
            // agent (see the walkthrough rules in App\Support\FallbackAnswerer).
            // Read ahead of the bank so a stray "account blocked" cannot be
            // answered from the account-review topic while the member is
            // mid-payment.
            $midGuide = self::midPaymentGuide($ticket);

            $topic = $images !== [] || ($midGuide && self::reportsPaymentError($lastText))
                ? ChatBotKnowledge::FALLBACK_TOPIC
                : self::topicInFlow($ticket, $lastText, $persona);

            // A message that names no subject of its own and carries on the
            // matter in hand is read in the flow of the chat: the lines before
            // it are the subject it leaves unsaid, and they are handed to the
            // answer-writing step along with it, so the member is answered
            // without restating the issue. A message that names its own subject
            // gives no such context and is read on its own.
            $context = self::followedContext($ticket, $lastText);

            // A few answers depend on the member's own account rather than on
            // their words alone: whether the balance is enough to withdraw now,
            // whether a method they named works in their country, and so on.
            // The routing words name those as families; here each family is
            // settled into the one wording the account calls for, and the
            // numbers and names that wording leaves open are gathered with it.
            [$topic, $tokens] = self::resolve($topic, $lastText, $user);

            // A question about putting money in — a deposit, or any payment the
            // member has to make — is answered fresh each time, never from a
            // stored line: the answer-writing step is handed the member's own
            // deposit methods and guides them step by step from their screen.
            // Only when no topic fitted, so a real answer (the deposit is not
            // required, the amount, the timing) still keeps its own topic.
            //
            // A member already part way through that walkthrough stays in it
            // while they send pictures of each screen, even with no words at
            // all, and while they report the payment going wrong: the picture,
            // or the report of an error, is the next step of the same
            // walkthrough, and the walkthrough is only left once they stop
            // paying.
            $guide = $topic === ChatBotKnowledge::FALLBACK_TOPIC
                && (self::wantsPaymentGuide($lastText)
                    || self::wantsPaymentGuide($context)
                    || ($midGuide && ($images !== [] || self::reportsPaymentError($lastText))));

            // A question no topic covers is answered, when the answer-writing
            // step is on, by writing a fresh topic for it: a topic the desk has
            // already approved answers it straight away, otherwise the member
            // is acknowledged now and the written answer queued to follow. When
            // the step is off, coverUnmatched returns null and the plain
            // fallback below is spoken exactly as before.
            if ($topic === ChatBotKnowledge::FALLBACK_TOPIC) {
                // A message about a step the member has not reached is not
                // answered from that step: the member is told it cannot be seen
                // on the account, and nothing is written down — those words
                // describe one member's step, not a general answer every other
                // member should be given.
                $beyond = self::beyondStage($lastText, $persona);

                if ($beyond !== null) {
                    $refusal = self::declineStage($beyond, $seed);

                    if ($refusal !== '') {
                        return self::postAnswer($ticket, 'beyond_step', $refusal);
                    }
                }

                $covered = self::coverUnmatched($ticket, $user, $lastText, $persona, $seed, $context, $images, $guide);

                if ($covered !== null) {
                    return $covered;
                }
            }

            // How many times the assistant has already spoken since the desk
            // last had the floor; the fifth milestone brings the human button.
            $turns = self::botChatsSinceDeskAway($ticket);
            $offerHuman = $turns >= self::CHATS_BEFORE_HUMAN_OFFER;

            // How many times this same topic has already been answered on the
            // ticket: the reply is rotated on by that much, so asking the same
            // thing again reads the next paraphrase rather than the last one.
            $rotation = $ticket->messages()
                ->where('is_bot', true)
                ->where('bot_topic', $topic)
                ->count();

            // Every answer but the fixed few is written fresh each time: the
            // bank line for the topic is handed to the answer-writing step as
            // the knowledge the reply is written from, so the member is
            // acknowledged now and the answer follows in new words rather than
            // as the stored line itself (see self::FIXED_TOPICS). The stored
            // line is never spoken for these topics: when an answer cannot be
            // written the assistant stays silent rather than answering in
            // canned words, so nothing here falls back to the bank. Only the
            // fixed few below are spoken exactly as stored.
            if (! in_array($topic, self::FIXED_TOPICS, true)) {
                if (! FallbackAnswerer::enabled()) {
                    return null;
                }

                $knowledge = self::interpolate(self::renderEnglish($topic, $seed, $persona, $rotation), $user, $tokens);

                if ($knowledge === '') {
                    return null;
                }

                return self::sayFresh($ticket, $user, $lastText, $persona, $knowledge, $turns, $offerHuman);
            }

            $english = self::renderEnglish($topic, $seed, $persona, $rotation);

            if ($english === '') {
                return null;
            }

            // A few answers speak about the member's own account — how many
            // friends they have invited, how much they can withdraw — so their
            // real numbers are filled in before anything else is woven around
            // the wording.
            $english = self::interpolate($english, $user, $tokens);

            // The assistant introduces itself once, on its first reply to the
            // ticket, so a member who has just written in is met, not ignored.
            // The line it opens with fits the time of day. When that first
            // message is itself a greeting the reply already is the greeting,
            // so it is not said a second time.
            if (! in_array($topic, ChatBotKnowledge::GREETING_TOPICS, true)
                && ! $ticket->messages()->where('is_bot', true)->exists()) {
                $openingTopic = ChatBotKnowledge::greetingTopicForHour((int) Carbon::now()->format('G'));
                $opening = self::renderEnglish($openingTopic, $seed, $persona);

                if ($opening !== '') {
                    $english = $opening."\n\n".$english;
                }
            }

            // The offer rides along from the fifth reply on — but only where
            // there is a button to press. The Telegram desk has no button, so
            // the offer, which points at one, is left out there.
            if ($offerHuman && ($ticket->channel ?: 'site') !== 'telegram') {
                // Rotating it on the replies so far keeps it from reading
                // identically each time.
                $offer = self::renderEnglish('human_offer', $seed, $persona, $turns);

                if ($offer !== '') {
                    $english = trim($english."\n\n".$offer);
                }
            }

            $localized = self::localize($english, $lang);

            $message = $ticket->messages()->create([
                'content' => $english,
                'attachments' => [],
                'sent_by' => null,
                'agent_name' => null,
                'is_bot' => true,
                'bot_topic' => $topic,
                'bot_offer_human' => $offerHuman,
                'translated_content' => $localized['text'] ?? null,
            ]);

            // Reaching here means the assistant is speaking again: a person had
            // the floor, their last word is now past the two-hour quiet window,
            // and the desk has gone away. The chat is the assistant's once more,
            // so the live stamp is lifted — until it is cleared the chat stays
            // pinned as live and never returns to the assistant's list. From the
            // moment this reply lands it reads as a bot chat again, and the next
            // person to answer simply stamps it live afresh.
            if ($ticket->live_support_requested_at) {
                $ticket->forceFill(['live_support_requested_at' => null])->save();
            }

            // A message with no topic of its own was met with nothing but the
            // assistant's acknowledgement. Its words are kept for the trainer,
            // so the desk can see what the assistant still has to learn — but
            // only when it stands on its own: a follow-up that leans on the
            // thread is not a question in its own right, so keeping it would
            // teach the assistant to answer the fragment out of context.
            if ($context === '' && ! self::topicAnswered($topic, $persona)) {
                self::recordUnmatched($user, $lastText, $persona, $lang, $ticket->channel ?: 'site', $ticket);
            }

            return $message;
        } catch (\Throwable $e) {
            // The chat must never break because the assistant could not speak.
            Log::warning('Chat bot reply failed: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Answer a single message for a member on a channel that has no ticket
     * thread of its own — the Telegram desk. The same assistant a member meets
     * on the site is chosen for them here, and the same flow produces the
     * words: match the topic, settle it against the account, read a
     * paraphrase, fill in the member's own figures, and translate. The two
     * desks therefore speak with one voice. With no thread to rotate against,
     * the newest wording is read each time. An empty string means there is
     * nothing to say.
     */
    public static function answer(User $user, string $text): string
    {
        try {
            $persona = self::for($user);
            $seed = $user->id.'|'.$persona;

            // This desk has no thread to read, so the missing-invite matter is
            // read from the message alone: a member who sends their friend's
            // email while chasing an invite that has not shown is answered the
            // same way as on the site (see linkReferredFromMessage()).
            $email = self::referredEmail($text);

            if ($email !== null && self::readsAsMissingInvite($text)) {
                $linkTopic = self::linkReferredFriend($user, $email);
                $english = self::renderEnglish($linkTopic, $seed, $persona);

                if ($english !== '') {
                    $english = self::interpolate($english, $user, [':friend' => $email]);
                    $localized = self::localize($english, $user->language ?: 'en');

                    return $localized['text'] ?? $english;
                }
            }

            $topic = self::matchTopic($text, $persona);

            // A few answers turn on the member's own account — the balance they
            // can draw, the method they named — so the family is settled into
            // the one wording the account calls for before any word is read.
            [$topic, $tokens] = self::resolve($topic, $text, $user);

            // A question about putting money in — a deposit, or any payment the
            // member has to make — is answered fresh each time, never from a
            // stored line: the answer-writing step is handed the member's own
            // deposit methods and guides them step by step from their screen.
            $guide = $topic === ChatBotKnowledge::FALLBACK_TOPIC
                && self::wantsPaymentGuide($text);

            // A question no topic covers: a topic the desk has approved answers
            // it straight away; otherwise, when the answer-writing step is on,
            // it is written on the spot, kept for review, and spoken now. The
            // Telegram desk has no thread to queue against, so the answer waits
            // here rather than following as a second message.
            if ($topic === ChatBotKnowledge::FALLBACK_TOPIC) {
                // A message about a step the member has not reached is not
                // answered from that step: the member is told it cannot be seen
                // on the account, and nothing is written down — those words
                // describe one member's step, not a general answer every other
                // member should be given.
                $beyond = self::beyondStage($text, $persona);

                if ($beyond !== null) {
                    $refusal = self::declineStage($beyond, $seed);

                    if ($refusal !== '') {
                        $localized = self::localize($refusal, $user->language ?: 'en');

                        return $localized['text'] ?? $refusal;
                    }
                }

                // A learnt answer that names a step ahead — the tax desk, the
                // loan — belongs to a member who has reached it, so it is
                // passed over for the next fitting answer: a general or
                // current-step one can stand in where a later-step one may not
                // be said. When every fitting answer speaks of a step ahead, the
                // member is told nothing like it can be seen on the account.
                //
                // A payment question is passed over them entirely: its
                // walkthrough turns on the member's own screen, so nothing on
                // record can answer it and it is written fresh each time.
                $withheld = false;

                foreach ($guide ? [] : self::learnedTopics($text, $persona) as $topic) {
                    $english = self::pickLearnedAnswer($topic, $seed);

                    if ($english === '') {
                        continue;
                    }

                    if (self::answerNamesFutureStep($english, $persona)) {
                        $withheld = true;

                        continue;
                    }

                    $topic->increment('hits');

                    $localized = self::localize($english, $user->language ?: 'en');

                    return $localized['text'] ?? $english;
                }

                if ($withheld) {
                    $english = self::unseenLine($seed);

                    $localized = self::localize($english, $user->language ?: 'en');

                    return $localized['text'] ?? $english;
                }

                if (FallbackAnswerer::enabled()) {
                    $written = self::writeUncovered($user, $text, $persona, $guide);

                    if ($written !== null) {
                        return $written;
                    }
                }
            }

            // Every answer but the fixed few is written fresh each time here
            // too: the bank line for the topic is handed to the answer-writing
            // step as the knowledge the reply is written from, and the answer
            // is written on the spot — this desk has no thread to queue
            // against. The stored line is never spoken for these topics: when
            // an answer cannot be written the assistant stays silent rather
            // than answering in canned words, so nothing here falls back to the
            // bank. Only the fixed few below are spoken exactly as stored (see
            // self::FIXED_TOPICS).
            if (! in_array($topic, self::FIXED_TOPICS, true)) {
                if (! FallbackAnswerer::enabled()) {
                    return '';
                }

                $knowledge = self::interpolate(self::renderEnglish($topic, $seed, $persona), $user, $tokens);

                if ($knowledge === '') {
                    return '';
                }

                $fresh = self::writeKnown($user, $text, $persona, $knowledge);

                return $fresh === null ? '' : $fresh;
            }

            $english = self::renderEnglish($topic, $seed, $persona);

            if ($english === '') {
                return '';
            }

            // The member's real figures are filled in before the wording is
            // translated, so the numbers travel with it.
            $english = self::interpolate($english, $user, $tokens);

            $localized = self::localize($english, $user->language ?: 'en');

            // A message the assistant had no topic for is kept for the trainer
            // here too, so the Telegram desk feeds the same list as the site.
            if (! self::topicAnswered($topic, $persona)) {
                self::recordUnmatched($user, $text, $persona, $user->language ?: 'en', 'telegram');
            }

            return $localized['text'] ?? $english;
        } catch (\Throwable $e) {
            // The desk must never break because the assistant could not speak.
            Log::warning('Chat bot telegram reply failed: '.$e->getMessage());

            return '';
        }
    }

    /**
     * Answer a question with no topic, on the site chat. A topic the desk has
     * already approved answers it at once. Otherwise, when the answer-writing
     * step is on, the member is told it is being looked up and the written
     * answer is queued to follow as a second message. Returns null when there
     * is nothing to add, so the caller falls through to the plain fallback.
     */
    private static function coverUnmatched(Ticket $ticket, User $user, string $text, int $persona, string $seed, string $context = '', array $images = [], bool $guide = false): ?TicketMessage
    {
        // A follow-up names no subject of its own, so it is read together with
        // the lines before it: a topic the desk already wrote for the matter in
        // hand answers it, rather than the fragment being looked up afresh.
        $read = $context !== '' ? $context.' '.$text : $text;

        // A learnt answer is only said when it stays inside the member's own
        // step. The best-fitting topic is read first, but one that names a step
        // ahead — the tax desk, the loan — belongs to a member who has reached
        // it, so it is passed over for the next: a general or current-step
        // answer can stand in where a later-step one may not be said. When
        // every fitting topic speaks of a step ahead, the member is told that
        // nothing like it can be seen on their account rather than being left
        // with a later-step answer or a fresh guess.
        //
        // A message carrying a picture is passed over these entirely: only the
        // answer-writing step can see what the image shows, so a screenshot is
        // answered from the picture itself and never from a topic on record,
        // which knows the words alone and would reply as though the picture had
        // not been sent at all.
        //
        // A payment question is passed over them for the same reason: the
        // walkthrough it needs turns on the member's own screen, so nothing on
        // record can answer it and the answer-writing step writes it fresh.
        $withheld = false;

        if ($images === [] && ! $guide) {
            foreach (self::learnedTopics($read, $persona) as $topic) {
                $english = self::pickLearnedAnswer($topic, $seed);

                if ($english === '') {
                    continue;
                }

                if (self::answerNamesFutureStep($english, $persona)) {
                    $withheld = true;

                    continue;
                }

                $topic->increment('hits');

                return self::postAnswer($ticket, $topic->topic, $english);
            }

            if ($withheld) {
                return self::postAnswer($ticket, 'beyond_step', self::unseenLine($seed));
            }
        }

        if (! FallbackAnswerer::enabled()) {
            return null;
        }

        $lookingUp = self::renderEnglish('looking_up', $seed, $persona);

        if ($lookingUp === '') {
            return null;
        }

        // The acknowledgement goes out first, from the request handling the
        // member's message, so they are not left waiting; the written answer
        // then follows from the queue. It rides the "support" queue of its own,
        // so it is never stuck behind the cosmetic traffic (chatroom drip, fake
        // comments, adverts, view jobs) that shares the default queue — the
        // answer lands the moment it is written, not after them.
        $message = self::postAnswer($ticket, 'looking_up', $lookingUp);

        // A member who keeps asking the same thing, with the assistant still
        // answering and nothing settling it, is invited to send a screenshot
        // instead: the answer-writing step can read a picture and work from what
        // it shows. Only when no image is already on the message — a screenshot
        // in hand means the offer has been taken up — and only on the site chat,
        // where a picture can actually be attached and read: a Telegram photo is
        // never captured, so inviting one there would lead nowhere.
        $offerShot = $images === []
            && ($ticket->channel ?: 'site') !== 'telegram'
            && self::repeatedQuestion($ticket, $text);

        AnswerFallback::dispatch($ticket->id, $text, $persona, $user->language ?: 'en', $context, $images, $offerShot, $guide)
            ->onQueue('support');

        // If no answer has been written within the search window, the member is
        // not left waiting on the assistant: the chat is handed to a live agent
        // and the member is told a person will look into it. A delayed job on
        // the same queue does the hand-off, and stands down by itself if the
        // answer — or a person — landed in the meantime.
        if ($message) {
            RequestLiveIfUnanswered::dispatch($ticket->id, $message->id)
                ->onQueue('support')
                ->delay(now()->addMinutes(self::LIVE_FALLBACK_MINUTES));
        }

        // A follow-up answered from the thread it belongs to is not a question
        // in its own right, so it is not kept for the trainer either: only a
        // message that stands alone is worth teaching the assistant later. A
        // message with no words — a screenshot sent on its own — is not a
        // question to keep either.
        if ($context === '' && trim($text) !== '') {
            self::recordUnmatched($user, $text, $persona, $user->language ?: 'en', $ticket->channel ?: 'site', $ticket);
        }

        return $message;
    }

    /**
     * Answer a question whose topic the assistant knows with a fresh wording,
     * on the site chat, rather than speaking the bank line as it stands. The
     * approved line for the topic travels as the knowledge the answer is
     * written from, so the reply keeps every fact, figure and link while the
     * words are new each time. The member is acknowledged at once and the
     * written answer is queued to follow, exactly as an unmatched question is.
     * Returns null when there is nothing to add, so the caller falls through to
     * the bank line.
     */
    private static function sayFresh(Ticket $ticket, User $user, string $text, int $persona, string $knowledge, int $turns, bool $offerHuman): ?TicketMessage
    {
        $seed = $user->id.'|'.$persona;

        $lookingUp = self::renderEnglish('looking_up', $seed, $persona);

        if ($lookingUp === '') {
            return null;
        }

        $english = $lookingUp;

        // The assistant introduces itself once, on its first reply to the
        // ticket, so a member who has just written in is met, not ignored. The
        // line it opens with fits the time of day, the same as the bank flow.
        if (! $ticket->messages()->where('is_bot', true)->exists()) {
            $openingTopic = ChatBotKnowledge::greetingTopicForHour((int) Carbon::now()->format('G'));
            $opening = self::renderEnglish($openingTopic, $seed, $persona);

            if ($opening !== '') {
                $english = $opening."\n\n".$english;
            }
        }

        // The invitation to a person rides on the written answer that follows,
        // not on the acknowledgement, so the button appears with a real answer
        // as it did when the answer was a stored line. The Telegram desk has no
        // button, so the offer, which points at one, is left out there.
        $offerHuman = $offerHuman && ($ticket->channel ?: 'site') !== 'telegram';

        $message = self::postAnswer($ticket, 'looking_up', $english);

        AnswerFallback::dispatch($ticket->id, $text, $persona, $user->language ?: 'en', '', [], false, false, $knowledge, $offerHuman)
            ->onQueue('support');

        // If no answer has been written within the search window, the member is
        // not left waiting on the assistant: the chat is handed to a live agent
        // and the member is told a person will look into it. A delayed job on
        // the same queue does the hand-off, and stands down by itself if the
        // answer — or a person — landed in the meantime.
        if ($message) {
            RequestLiveIfUnanswered::dispatch($ticket->id, $message->id)
                ->onQueue('support')
                ->delay(now()->addMinutes(self::LIVE_FALLBACK_MINUTES));
        }

        return $message;
    }

    /**
     * Write and keep a fresh topic for a question with no topic, on the
     * Telegram desk, which has no thread to queue against — so the answer is
     * written on the spot and handed back. Returns null when nothing can be
     * written, so the caller falls through to the plain fallback.
     *
     * A payment question is written with the member's own deposit methods and
     * spoken without being kept: its walkthrough turns on the member's own
     * screen, so the same words to another member would be wrong (see
     * wantsPaymentGuide()).
     */
    private static function writeUncovered(User $user, string $text, int $persona, bool $guide = false): ?string
    {
        $result = FallbackAnswerer::generate(
            $text,
            $persona,
            $user->language ?: 'en',
            null,
            [],
            $guide,
            '',
            $user,
        );

        if (! $result) {
            return null;
        }

        try {
            $answers = array_values(array_filter(
                (array) $result['answers'],
                static fn ($line): bool => trim((string) $line) !== ''
            ));

            if (! $answers) {
                return null;
            }

            $seed = $user->id.'|'.$persona;

            // A payment walkthrough is spoken fresh and kept to nothing: it
            // depends on what the member's screen shows, so a line written for
            // it must never be said to another member.
            if ($guide) {
                $english = (string) $answers[abs((int) crc32($seed.'|'.$result['topic'])) % count($answers)];
                $localized = self::localize($english, $user->language ?: 'en');

                return $localized['text'] ?? $english;
            }

            // Nothing is written down for now: the desk reads the answers as
            // they are spoken and keeps the good ones by hand, so a fallback
            // answer is spoken fresh and kept to nothing. Speak one paraphrase,
            // and keep nothing.
            self::recordUnmatched($user, $text, $persona, $user->language ?: 'en', 'telegram');

            $topic = (string) $result['topic'];
            $english = (string) $answers[abs((int) crc32($seed.'|'.$topic)) % count($answers)];

            // A written answer that names a step ahead — the tax desk, the
            // loan — belongs to a member who has reached it, so it is not said:
            // the member is told nothing like it can be seen on the account.
            if (self::answerNamesFutureStep($english, $persona)) {
                $english = self::unseenLine($seed);
            }

            $localized = self::localize($english, $user->language ?: 'en');

            return $localized['text'] ?? $english;
        } catch (\Throwable $e) {
            Log::warning('Telegram fallback answer failed: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Write the answer to a question whose topic the assistant knows, on the
     * Telegram desk, from the approved bank line handed in as the knowledge the
     * reply is written from, rather than speaking the line as it stands. The
     * answer is written on the spot — this desk has no thread to queue against
     * — and kept to nothing, so the same words are never spoken to another
     * member. Returns null when nothing can be written, so the caller falls
     * through to the bank line.
     */
    private static function writeKnown(User $user, string $text, int $persona, string $knowledge): ?string
    {
        $result = FallbackAnswerer::generate(
            $text,
            $persona,
            $user->language ?: 'en',
            null,
            [],
            false,
            '',
            $user,
            $knowledge,
        );

        if (! $result) {
            return null;
        }

        try {
            $answers = array_values(array_filter(
                (array) $result['answers'],
                static fn ($line): bool => trim((string) $line) !== ''
            ));

            if (! $answers) {
                return null;
            }

            $seed = $user->id.'|'.$persona;
            $topic = (string) $result['topic'];
            $english = (string) $answers[abs((int) crc32($seed.'|'.$topic)) % count($answers)];

            // A written answer that names a step ahead — the tax desk, the
            // loan — belongs to a member who has reached it, so it is not said:
            // the member is told nothing like it can be seen on the account.
            if (self::answerNamesFutureStep($english, $persona)) {
                $english = self::unseenLine($seed);
            }

            $localized = self::localize($english, $user->language ?: 'en');

            return $localized['text'] ?? $english;
        } catch (\Throwable $e) {
            Log::warning('Telegram fresh answer failed: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Every topic whose routing words fit the member's own, best first. Read
     * with the same scoring the hand-written words use, so a learnt topic is
     * reached exactly as a written one would be. An approved topic is preferred
     * over a pending one, and an exact question already answered comes before
     * any word match — otherwise asking the same thing twice would write it all
     * over again. The whole list, not just the best, is handed back so that a
     * topic whose answer belongs to a step the member has not reached can be
     * passed over for the next one. A table that is not there yet yields none.
     * While the assistant's own answers are paused (see SPEAK_LEARNED_TOPICS)
     * this yields none whatever the words.
     *
     * @return array<int, BotLearnedTopic>
     */
    private static function learnedTopics(string $text, int $persona): array
    {
        // The answers the assistant wrote for itself are paused from being
        // spoken: every one stays on record for the desk to read and re-record,
        // but none is read back to a member while SPEAK_LEARNED_TOPICS is off.
        if (! self::SPEAK_LEARNED_TOPICS) {
            return [];
        }

        $query = self::normalize($text);

        if ($query === '') {
            return [];
        }

        try {
            $rows = BotLearnedTopic::query()
                ->whereIn('status', ['approved', 'pending'])
                ->orderByRaw("(status = 'approved') DESC")
                ->where(function ($q) use ($persona) {
                    $q->whereNull('persona')->orWhere('persona', $persona);
                })
                ->get();
        } catch (\Throwable $e) {
            return [];
        }

        // The exact question has been answered before: that topic answers the
        // same thing again, at once, before any word match is considered.
        $exact = [];

        foreach ($rows as $row) {
            if (self::normalize((string) $row->sample_question) === $query) {
                $exact[] = $row;
            }
        }

        $scored = [];

        foreach ($rows as $index => $row) {
            $score = 0;

            foreach (explode(',', (string) $row->routing_words) as $keyword) {
                $keyword = trim(self::normalize($keyword));

                if ($keyword === '') {
                    continue;
                }

                if (str_contains($query, ' '.$keyword.' ')) {
                    $score += count(explode(' ', $keyword)) * 2;
                }
            }

            if ($score >= 4) {
                $scored[] = ['score' => $score, 'index' => $index, 'row' => $row];
            }
        }

        // Best fit first; a tie keeps the table's own order, approved first, so
        // the same question always reads the same trail.
        usort($scored, static fn ($a, $b): int => ($b['score'] <=> $a['score']) ?: ($a['index'] <=> $b['index']));

        $out = $exact;

        foreach ($scored as $entry) {
            $out[] = $entry['row'];
        }

        return $out;
    }

    /**
     * One paraphrase from a learnt topic, chosen by the member's seed so two
     * members do not read the same wording, and the same member reads the next.
     */
    private static function pickLearnedAnswer(BotLearnedTopic $topic, string $seed): string
    {
        $answers = array_values(array_filter(
            (array) $topic->answers,
            static fn ($line): bool => trim((string) $line) !== ''
        ));

        if (! $answers) {
            return '';
        }

        $index = abs((int) crc32($seed.'|'.$topic->topic));

        return (string) $answers[$index % count($answers)];
    }

    /**
     * Put the assistant's words on a ticket, translated, exactly as the answer
     * flow does. Used for lines written outside the normal flow — the "looking
     * it up" acknowledgement and the written answer that follows it. Returns
     * null and says nothing if the words or the ticket cannot carry them.
     */
    public static function postAnswer(Ticket $ticket, string $topic, string $english, bool $offerHuman = false): ?TicketMessage
    {
        try {
            $user = $ticket->user;
            $english = trim($english);

            if (! $user || $english === '') {
                return null;
            }

            $lang = $user->language ?: 'en';
            $localized = self::localize($english, $lang);

            $message = $ticket->messages()->create([
                'content' => $english,
                'attachments' => [],
                'sent_by' => null,
                'agent_name' => null,
                'is_bot' => true,
                'bot_topic' => $topic,
                'bot_offer_human' => $offerHuman,
                'translated_content' => $localized['text'] ?? null,
            ]);

            if ($ticket->live_support_requested_at) {
                $ticket->forceFill(['live_support_requested_at' => null])->save();
            }

            return $message;
        } catch (\Throwable $e) {
            Log::warning('Bot postAnswer failed: '.$e->getMessage());

            return null;
        }
    }

    /**
     * Whether the assistant has words of its own for a topic. A topic with no
     * lines of its own falls through to the fallback bank — the bare
     * acknowledgement — which is exactly the case the trainer records. This
     * mirrors how {@see renderEnglish()} picks a bank, so "no words of its own"
     * and "the acknowledgement was spoken" are the same thing.
     */
    private static function topicAnswered(string $topic, int $persona): bool
    {
        // The fallback is the acknowledgement itself, never a real answer, so
        // it is always treated as unanswered.
        if ($topic === ChatBotKnowledge::FALLBACK_TOPIC) {
            return false;
        }

        $variants = ChatBotKnowledge::topics($persona)[$topic] ?? [];

        foreach ((array) $variants as $line) {
            if (trim((string) $line) !== '') {
                return true;
            }
        }

        return false;
    }

    /**
     * Keep a note of a message the assistant could not place on a topic — one
     * it met with nothing but its acknowledgement. The member's own words are
     * kept as they were written, with who wrote them and which assistant was
     * reading, so the desk has a running list of what to teach the assistant
     * next. Recording must never get in the way of the reply itself, so any
     * failure is swallowed.
     */
    private static function recordUnmatched(User $user, string $text, int $persona, string $lang, string $channel, ?Ticket $ticket = null): void
    {
        $text = trim($text);

        if ($text === '') {
            return;
        }

        try {
            BotUnmatchedMessage::create([
                'user_id' => $user->id,
                'ticket_id' => $ticket?->id,
                'channel' => $channel,
                'message' => $text,
                'persona' => $persona,
                'language' => $lang,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Bot trainer record failed: '.$e->getMessage());
        }
    }

    /* ------------------------------------------------------------------ */
    /* When the assistant speaks, and when it keeps quiet                  */
    /* ------------------------------------------------------------------ */

    public static function shouldRespond(Ticket $ticket): bool
    {
        $last = $ticket->messages()->first();

        // The member holds the floor only while their own message is the last
        // one; anyone having spoken last means the gap is closed already.
        if (! $last || (int) $last->sent_by !== (int) $ticket->user_id) {
            return false;
        }

        $lastHumanAt = self::lastHumanMessageAt($ticket);
        $requestedAt = $ticket->live_support_requested_at
            ? Carbon::parse($ticket->live_support_requested_at)
            : null;

        // The chat is live — a person holds it. A member asked for someone, or
        // an agent has just written. The assistant stands down and waits: it
        // does not take the chat back until a person has answered and then gone
        // quiet for the full two-hour window. A request no one ever answers
        // leaves the assistant silent for good, so the member is never answered
        // over the head of the person they are waiting on.
        if ($requestedAt) {
            if (! $lastHumanAt || $lastHumanAt->gt(now()->subMinutes(self::HUMAN_QUIET_MINUTES))) {
                return false;
            }

            // A person's last word is now more than two hours old: the desk has
            // gone away, so the chat is the assistant's once more.
            return true;
        }

        // Not live, but a person wrote recently: the desk has the floor for two
        // hours after their last word.
        if ($lastHumanAt && $lastHumanAt->gt(now()->subMinutes(self::HUMAN_QUIET_MINUTES))) {
            return false;
        }

        return true;
    }

    /**
     * How many times the assistant has already spoken since the desk last had
     * the floor.
     *
     * The tally is read from the thread rather than kept in a counter: once a
     * person's last word is two hours old the desk counts as away and the tally
     * starts over, so only the assistant's replies after that point count. With
     * no person ever on the ticket, the assistant's whole run counts.
     */
    private static function botChatsSinceDeskAway(Ticket $ticket): int
    {
        $query = $ticket->messages()->where('is_bot', true);

        $lastHumanAt = self::lastHumanMessageAt($ticket);

        if ($lastHumanAt) {
            $cutoff = $lastHumanAt->copy()->addMinutes(self::HUMAN_QUIET_MINUTES);

            if ($cutoff->gt(now())) {
                // The desk still holds the floor, so no tally has begun.
                return 0;
            }

            $query->where('created_at', '>', $cutoff);
        }

        return $query->count();
    }

    private static function lastHumanMessageAt(Ticket $ticket): ?Carbon
    {
        // A person writing is recognised two ways. An agent's reply carries
        // the agent name frozen on it, whoever the sender reads as — and the
        // member's own account can sit on both sides of a chat (an admin who
        // writes in and then answers from the desk), so the sender alone would
        // read that reply as the member talking to themselves. A reply from a
        // sender who is not the member is a person too, for the ordinary case
        // of an agent who is someone else.
        $memberId = $ticket->user_id;

        $at = $ticket->messages()
            ->where('is_bot', false)
            ->where(function ($q) use ($memberId) {
                $q->whereNotNull('agent_name')
                    ->orWhere(function ($q) use ($memberId) {
                        $q->whereNotNull('sent_by')->where('sent_by', '!=', $memberId);
                    });
            })
            ->max('created_at');

        return $at ? Carbon::parse($at) : null;
    }

    /* ------------------------------------------------------------------ */
    /* Reading the member's message                                        */
    /* ------------------------------------------------------------------ */

    public static function isLiveSupportRequest(string $text): bool
    {
        $haystack = self::normalize($text);

        if ($haystack === '') {
            return false;
        }

        foreach (self::LIVE_SUPPORT_PHRASES as $phrase) {
            if (str_contains($haystack, ' '.$phrase.' ')) {
                return true;
            }
        }

        return false;
    }

    /**
     * The step a member's message names, when it names a step ahead of them.
     *
     * The loan, the fund plan, the upgrade, the tax desk, the TrackSync step
     * and the MultiHelp step each carry their own answers, and those answers
     * belong only to a member who has reached that step. A question naming a
     * step the member has not reached is not answered from it: the reply says
     * the step cannot be seen on the account (see {@see declineStage()}), and
     * nothing is written down. Returns the thing to name in that refusal, or
     * null when the message names no step beyond the member's own.
     */
    private static function beyondStage(string $text, int $persona): ?string
    {
        // The first assistant has no steps ahead of it: everything it knows is
        // general site information, so nothing a member writes can name a step
        // they have not reached. The later-step answers belong to the second
        // assistant, whose tracks are still to be built.
        if ($persona < self::AFTER_WITHDRAWAL) {
            return null;
        }

        $query = self::normalize($text);

        if ($query === '') {
            return null;
        }

        // A step may only be spoken of by a member who has reached it, so a
        // step ahead of the member — a higher persona number — is refused. The
        // list runs in disbursement order, so when a message names more than one
        // step still ahead of the member, the nearest one is the one named. The
        // loan, the plan, the upgrade, the TrackSync scan, the tax desk and the
        // MultiHelp step all carry their own answers, and each belongs only to a
        // member who has reached it.
        $steps = [
            self::AFTER_WITHDRAWAL_LOAN => ['the referral loan', '~\bloan\b~'],
            self::AFTER_WITHDRAWAL_PLAN => ['a fund plan', '~\bfund plan\b~'],
            self::AFTER_WITHDRAWAL_UPGRADE => ['a plan upgrade', '~\bupgrade\b~'],
            self::AFTER_WITHDRAWAL_TRACKSYNC => ['the TrackSync install', '~\btrack\s*sync\b~'],
            self::AFTER_WITHDRAWAL_TAX => ['any tax', '~\btax(?:es|ation)?\b~'],
            self::AFTER_WITHDRAWAL_MULTIHELP => ['a MultiHelp case', '~\bmulti\s*help\b~'],
        ];

        foreach ($steps as $stage => [$thing, $pattern]) {
            if ($stage <= $persona) {
                continue;   // the member has reached this step
            }

            if (preg_match($pattern, $query)) {
                return $thing;
            }
        }

        return null;
    }

    /**
     * One of the lines that tell a member a step cannot be seen on their
     * account yet, chosen the same way an answer is so the same member does
     * not always read the same wording.
     */
    private static function declineStage(string $thing, string $seed): string
    {
        $lines = self::BEYOND_STEP_LINES[$thing] ?? [];

        if (! $lines) {
            return '';
        }

        return (string) $lines[abs((int) crc32($seed.'|'.$thing)) % count($lines)];
    }

    /**
     * One of the lines that tell a member nothing like the matter in hand can
     * be seen on their account — said when every answer that fitted the words
     * spoke of a step they have not reached. Chosen the same way an answer is,
     * so the same member does not always read the same wording, and public so
     * the desktop job can speak it too.
     */
    public static function unseenLine(string $seed): string
    {
        $lines = self::UNSEEN_LINES;

        return (string) $lines[abs((int) crc32($seed.'|unseen')) % count($lines)];
    }

    /**
     * Whether an answer names a withdrawal step the member has not reached.
     *
     * The words about to be spoken are read the same way a member's own
     * message is (see {@see beyondStage()}): an answer that speaks of the tax
     * desk, the loan, the fund plan or another step ahead of the member
     * belongs to a member who has reached that step. A written or learnt
     * answer can drift onto a later step even when the question did not name
     * one — "is there any blockage" answered with the tax desk, say — so the
     * fallback tests the answer itself and withholds it rather than say it.
     *
     * The first assistant has no step of its own: everything it knows is
     * general site information, and every processing step belongs to the
     * second. So an answer that foretells one of those steps as still to come
     * — a tax, a class, a fee to be paid later — is speaking of a step the
     * member has not reached, and is withheld just the same. This is what
     * keeps Bot 1 from ever promising a payment down the line.
     */
    public static function answerNamesFutureStep(string $english, int $persona): bool
    {
        if (trim($english) === '') {
            return false;
        }

        if (self::beyondStage($english, $persona) !== null) {
            return true;
        }

        return $persona < self::AFTER_WITHDRAWAL && self::foretellsFutureStep($english);
    }

    /**
     * Whether an answer foretells a payment or a processing step still to
     * come — "you will be required to pay that later", "the fee follows
     * afterwards", "that comes into play once a withdrawal is being
     * processed". A future word is read only together with the matter it
     * concerns, so a plain answer about the account as it stands — "there is
     * no such requirement on your account" — is never caught, while a promise
     * of something still ahead is.
     */
    private static function foretellsFutureStep(string $english): bool
    {
        $text = self::normalize($english);

        // The matter a later step would be about. A future word on its own
        // says nothing; it is a promise only when it carries one of these.
        $subjects = [
            ' tax ', ' taxes ', ' taxation ',
            ' class ', ' classes ', ' categorization ', ' categorisation ',
            ' categorize ', ' categorise ',
            ' tracking ', ' tracksync ', ' track sync ', ' tracking scan ',
            ' multi help ', ' multihelp ', ' help case ',
            ' refund ', ' refunds ', ' loan ', ' loans ', ' fund plan ', ' upgrade ',
            ' marketer ', ' fee ', ' fees ', ' payment ', ' payments ',
            ' deposit ', ' deposits ', ' charge ', ' surcharge ', ' invoice ',
        ];

        $named = false;

        foreach ($subjects as $word) {
            if (str_contains($text, $word)) {
                $named = true;

                break;
            }
        }

        if (! $named) {
            return false;
        }

        // The words that turn such a matter into something still to come.
        $future = [
            ' later ', ' afterwards ', ' afterward ', ' eventually ', ' subsequently ',
            ' in the future ', ' down the line ', ' going forward ',
            ' next step ', ' next stage ', ' next phase ', ' upcoming ',
            ' once a withdrawal ', ' once the withdrawal ',
            ' once you withdraw ', ' once your withdrawal ',
            ' when you withdraw ', ' when your withdrawal ',
            ' after you withdraw ', ' after your withdrawal ', ' after the withdrawal ',
            ' before you can withdraw ', ' before you withdraw ',
            ' will be required ', ' will be asked ', ' will need to ',
            ' you will need ', ' youll need ', ' will have to ',
            ' you will have to ', ' youll have to ',
            ' come into play ', ' comes into play ', ' come up later ',
            ' a later step ', ' later steps ', ' later on ',
        ];

        foreach ($future as $word) {
            if (str_contains($text, $word)) {
                return true;
            }
        }

        return false;
    }

    /**
     * The topic a message is about, for the given assistant. With no words in
     * the knowledge table every message reaches the fallback, which is the
     * honest answer while the flow is still to be written.
     */
    public static function matchTopic(string $text, ?int $persona = null): string
    {
        $topic = self::matchTopicIn($text, $persona);

        // A member who has withdrawn is answered first from their own
        // after-withdrawal bank. Only when that bank has nothing for the
        // message is it read again against the pre-withdrawal bank, so the
        // earlier answers — a fee, a payout method, watching, signing up —
        // stay available to them instead of falling through to the fallback.
        // The member's own bank always wins when both could answer, since the
        // second reading is reached only when the first named no topic.
        if ($topic === ChatBotKnowledge::FALLBACK_TOPIC && self::isPostWithdrawal($persona)) {
            $topic = self::matchTopicIn($text, self::BEFORE_WITHDRAWAL);
        }

        // A member is answered from the step they are on, never from one they
        // have already passed. The steps follow one another in order and the
        // furthest reached wins (see for()), so an answer that belongs to an
        // earlier step — the marketing loan once the class step is open, the
        // class once the tax desk is open — is no longer the member's answer.
        // It is dropped here, the same way a step ahead is refused, so the
        // message reads on to the step the member is actually on rather than
        // being met with the step behind them.
        // An invite the member says has not shown is a live matter of their own,
        // not a step already behind them: a member on the class step who writes
        // that a friend they invited has not been added is answered about that
        // friend, and never sent on to the class step to be met with nothing.
        // Only the invite family is spared this way; every other topic from a
        // step already passed is dropped.
        if ($topic !== ChatBotKnowledge::FALLBACK_TOPIC
            && self::topicPassedStep($topic, $persona)
            && ! (str_starts_with($topic, 'invite_') && self::readsAsMissingInvite($text))) {
            $topic = ChatBotKnowledge::FALLBACK_TOPIC;
        }

        return $topic;
    }

    /**
     * Whether a matched topic belongs to a disbursement step the member has
     * already moved past.
     *
     * The steps follow one another in order — the invites and marketing, then
     * the classes and categorization, then the plan upgrade, then the tracking
     * scan, then the tax desk and its balance, then MultiHelp — and the
     * furthest reached wins (see {@see for()}). So a topic that belongs to an
     * earlier step is not the member's answer any more: a member on the class
     * step is not answered from the marketing loan, and a member at the tax
     * desk is not answered from the class. The other side of the same rule —
     * a topic from a step still ahead — is caught in {@see respond()} by
     * {@see beyondStage()}, which declines it rather than dropping it.
     *
     * Topics that belong to no single step — the withdrawal's own processing
     * and schedule, the requirements, the deposit and cash-out questions, the
     * refund guarantee, and the whole of Bot 1's general knowledge — are never
     * dropped, so a member keeps every answer that still holds for them
     * wherever they are on the schedule.
     */
    private static function topicPassedStep(string $topic, int $persona): bool
    {
        // The step each family of topics belongs to, in disbursement order. A
        // family claims a topic by the prefix its name begins with; the first
        // family that recognises the topic decides whether it is behind the
        // member. A topic no family claims belongs to no step and is kept.
        $stages = [
            self::AFTER_WITHDRAWAL_LOAN => ['invite_', 'marketing_', 'loan_', 'marketer_'],
            self::AFTER_WITHDRAWAL_PLAN => ['plan_'],
            self::AFTER_WITHDRAWAL_UPGRADE => ['upgrade_'],
            self::AFTER_WITHDRAWAL_TRACKSYNC => ['tracksync_'],
            self::AFTER_WITHDRAWAL_TAX => ['tax_'],
            self::AFTER_WITHDRAWAL_TAX_BALANCE => ['taxbal_'],
            self::AFTER_WITHDRAWAL_MULTIHELP => ['multihelp_'],
        ];

        foreach ($stages as $stage => $prefixes) {
            foreach ($prefixes as $prefix) {
                if (str_starts_with($topic, $prefix)) {
                    return $stage < $persona;
                }
            }
        }

        return false;
    }

    /**
     * Whether the given assistant answers a member who has already withdrawn —
     * {@see AFTER_WITHDRAWAL} and each of its stage variants, as opposed to
     * {@see BEFORE_WITHDRAWAL}.
     */
    private static function isPostWithdrawal(?int $persona): bool
    {
        return $persona !== null && $persona !== self::BEFORE_WITHDRAWAL;
    }

    /**
     * Read a message against one assistant's own bank of topics alone.
     * {@see matchTopic()} is the entry point a caller uses: it gives a
     * withdrawn member the second reading described there.
     */
    private static function matchTopicIn(string $text, ?int $persona): string
    {
        $query = self::normalize($text);
        $words = ChatBotKnowledge::topicWords($persona);

        if ($query === '' || ! $words) {
            return ChatBotKnowledge::FALLBACK_TOPIC;
        }

        // Read the member's words forgivingly: a word the assistant does not
        // know is set right against the words it does before anything is
        // matched, so "ftiend" reads as "friend" and "stil" as "still" (see
        // {@see correctSpelling()}). Every step below — the fixed phrases and
        // the sense-based retrieval alike — then works from the corrected
        // message, so a slip of the finger no longer loses the question.
        $query = self::correctSpelling($query, $words);

        // "Bank" names the subject on its own. A member asking whether they can
        // withdraw to a bank is asking the bank question even when the words
        // around it would otherwise route elsewhere — "can I withdraw with
        // Equity Bank" reads like a method question to the scorer, but the word
        // "bank" is what they mean. "Bank transfer" is left to the method
        // family, where it is a named method of its own.
        if (str_contains($query, ' bank ') && ! str_contains($query, ' bank transfer ')
            && isset($words['withdraw_with_bank'])) {
            return 'withdraw_with_bank';
        }

        // A member weighing up a deposit — "is it necessary to make a deposit?",
        // "do I need a deposit to withdraw?", "is a deposit required?" — is
        // asking whether a deposit is needed at all, and the answer is fixed: a
        // deposit is never part of it (see the withdraw_no_deposit answer). Read
        // ahead of the payment walkthrough below, so a requirement question is
        // never walked through making a payment the member does not need.
        if (isset($words['withdraw_no_deposit']) && self::asksIfDepositNeeded($query)) {
            return 'withdraw_no_deposit';
        }

        // A member who says they want to pay, or to deposit funds, is asking
        // how to put the money in, and is answered fresh each time by the
        // answer-writing step, guided from the member's own deposit page and
        // their own screenshots — never from a stored line (see
        // wantsPaymentGuide()). Read here, ahead of the fixed words, so the
        // "hi" that opens a message cannot greet them in its place and a bare
        // "pay" cannot carry them off to the general payment words: the message
        // is sent to the fallback, where the payment guide is written. A
        // question whose point is something other than the act of paying — when
        // it is taken, how much it is, deducting it from the balance, or paying
        // it in the member's own currency — keeps its own topic; so does a
        // message that names a payout method, and one that speaks of a step the
        // member has not reached. The currency words keep the plan's own
        // local-currency answer (see plan_local_currency) rather than the
        // payment walkthrough: "can I pay the plan in my local currency" is a
        // question about the currency, not about how to make a payment.
        //
        // A member who thinks the marketer fee can be settled AFTER the money
        // arrives — "I can pay after I withdraw", "pay when I receive it" — is
        // asking about the ORDER of the two, not how to make a payment, so this
        // is read before the walkthrough below and answered with the loan's own
        // line. Offered only to the loan assistant, where that answer lives.
        if (isset($words['loan_pay_after_withdrawal']) && self::paysAfterWithdrawal($query)) {
            return 'loan_pay_after_withdrawal';
        }

        // A member asking whether the marketing invite loan may be paid down in
        // stages — "can I pay in installments", "can I pay in small amounts",
        // "can I pay slowly", "can I pay bit by bit", "what is the minimum
        // amount to pay" — is asking about the loan's own terms, not how to
        // make a payment, so this is read before the walkthrough below and
        // answered with the loan's own line. Offered only to the loan
        // assistant, where that answer lives.
        if (isset($words['loan_installments']) && self::wantsInstallments($query)) {
            return 'loan_installments';
        }

        if (self::wantsToPay($query)
            && ! self::namesWithdrawalMethod($query)
            && ! preg_match('~\b(deduct|when|how much|currency|currencies|rands?|zar|local)\b~', $query)
            && ($persona === null || self::beyondStage($text, $persona) === null)) {
            return ChatBotKnowledge::FALLBACK_TOPIC;
        }

        // "Can I use PayPal to withdraw 500?" puts the method's name in the
        // middle of the question, where no fixed phrase can hold it, so the
        // shape of the question — a use/withdraw phrasing beside a figure — is
        // what routes it to the method family. The figure then settles whether
        // it is the amount question or the plain availability one.
        if (isset($words['withdraw_method'])
            && self::findAmount($text) !== null
            && ((str_contains($query, ' to withdraw ') && preg_match('~\buse\b~', $query))
                || (str_contains($query, ' withdraw ') && preg_match('~\b(?:via|using)\b~', $query)))) {
            return 'withdraw_method';
        }

        // "Can I use my tymebank app to withdraw funds?" A member naming their
        // own banking app is asking what they can withdraw with. The methods
        // are shown normally — nothing has to be met to see them — so the
        // answer names the member's own country's methods and says as much.
        // A payout method we actually list keeps its own family, and a figure
        // keeps the method question, so only a name we do not hold settles here.
        if (isset($words['withdraw_methods_shown'])
            && self::findAmount($text) === null
            && ! self::namesWithdrawalMethod($query)
            && preg_match('~\bapps?\b~', $query)
            && str_contains($query, ' withdraw')) {
            return 'withdraw_methods_shown';
        }

        // "How do I withdraw without referring my friends?" / "Can I cash out
        // without inviting anyone?" — the member is asking whether the invites
        // can be skipped, not how the Withdraw page works. Read ahead of the
        // amount check and the fixed words, so the "how to withdraw" wording
        // cannot answer for it with the walkthrough; the invite family holds the
        // true answer (the invites are required). Only a message that both
        // speaks of withdrawing and asks to do it without the invites lands
        // here, so a plain "how do I withdraw" and an unrelated "without"
        // ("without a bank account") both keep their own topic.
        if (isset($words['invite_must']) && self::asksToWithdrawWithoutInvites($query)) {
            return 'invite_must';
        }

        // "Can I withdraw 100?" / "I want to withdraw 2000" — a figure named
        // for a withdrawal is weighed against the 500–3,000 dollar range a
        // request allows, read ahead of the fixed words so the bare
        // availability wording ("can I withdraw") cannot answer for the amount
        // the member actually named. A message that names a payout method has
        // already been settled above, and one that speaks of the conditions
        // (referrals, minutes, comments, being active) is left to its own
        // topic, so only a plain amount question lands here. Whether the
        // figure is under the floor or over the ceiling is decided against the
        // member's own currency in resolve() (see namedWithdrawalUsd()).
        if (isset($words['withdraw_amount_check'])
            && self::findAmount($text) !== null
            && preg_match('~\b(withdraw|withdrawal|withdrawing|cash|cashing|payout)\b~', $query)
            && ! self::namesWithdrawalMethod($query)
            && ! preg_match('~\b(referral|referrals|refer|refers|referred|referring|refering|referee|referees|invite|invites|inviting|invited|invitation|invitations|friend|friends|people|requirement|requirements|condition|conditions|minutes|comment|comments|qualify|qualified|active|activity|team|watch|watching)\b~', $query)) {
            return 'withdraw_amount_check';
        }

        // "It says refer at least 20 friends to continue with the withdrawal" —
        // the member is quoting the app's own invite requirement back at us.
        // A message that names the invites beside a figure and the withdrawal
        // is about that requirement, so it is answered by the invite family
        // rather than left to fall through. The "how many / how much" shape
        // keeps the count question (invite_count_required).
        if (isset($words['invite_must']) && self::namesInviteFigureInWithdrawal($query)) {
            return 'invite_must';
        }

        // What the words name on their own: the fixed phrases scored, then a
        // payout method named by hand, then the sense-based retrieval (see
        // {@see retrieveTopic()}). An empty string means nothing named a topic.
        $best = self::matchWords($query, $words);

        // A greeting must not swallow a question said in the same breath. When
        // the greeting is the only thing the fixed phrases caught, what is left
        // once it is set aside is read the same way a message on its own is —
        // so "Hello, how long does a withdraw request take?" is answered about
        // the timing rather than met with a hello alone. When that is left with
        // a real message the greeting is dropped even if nothing routes it —
        // "Bonjour, qu'est-ce que l'abonnement premium ?" is a question, and a
        // question the assistant does not yet know must reach the fallback and
        // the trainer rather than be met with a hello alone. Only a message
        // that is nothing but the greeting keeps it.
        if (in_array($best, ChatBotKnowledge::GREETING_TOPICS, true)) {
            $asked = self::stripGreeting($query, $words);

            if (trim($asked) !== '' && $asked !== $query) {
                $best = self::matchWords($asked, $words);
            }
        }

        // A cry for help — "help me please" — must not silence a question asked
        // in the same breath, the same way a hello must not. When the help line
        // is all the fixed words caught, the help words are set aside and what
        // is left is read on its own: "I did it but still zero friends, help me
        // please" is answered about the referrals rather than met with the
        // general help line. Only a real topic found in what is left takes the
        // help line's place — a message that is nothing but a cry for help, or
        // whose leftover words name nothing, keeps it.
        if ($best === 'help') {
            $asked = self::stripTopicWords($query, $words, ['help']);

            if (trim($asked) !== '' && $asked !== $query) {
                $retry = self::matchWords($asked, $words);

                if ($retry !== ''
                    && $retry !== 'help'
                    && ! in_array($retry, ChatBotKnowledge::GREETING_TOPICS, true)) {
                    $best = $retry;
                }
            }
        }

        return $best !== '' ? $best : ChatBotKnowledge::FALLBACK_TOPIC;
    }

    /**
     * The topic a normalised message names on its own: the fixed phrases scored
     * (the longest phrase wins), then a hand-listed payout method, then the
     * sense-based retrieval. An empty string means nothing named a topic, so
     * the caller decides the fallback.
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     * @param  array<string, string>  $words  topic => comma-separated keywords.
     */
    private static function matchWords(string $query, array $words): string
    {
        $best = '';
        $bestScore = 0;

        foreach ($words as $topic => $list) {
            $score = 0;

            foreach (explode(',', (string) $list) as $keyword) {
                // normalize() lower-cases and pads with spaces; trim it back so
                // the phrase is padded exactly once against the padded query.
                $keyword = trim(self::normalize($keyword));

                if ($keyword === '') {
                    continue;
                }

                if (str_contains($query, ' '.$keyword.' ')) {
                    $score += count(explode(' ', $keyword)) * 2;
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = (string) $topic;
            }
        }

        // A member who names one of our payout methods is asking the method
        // question even when the wording matches no fixed phrase: "can I use
        // Skrill to withdraw", "is OKX available", "do you support Neteller".
        // The name is read off the catalogue, so every method we list is
        // covered rather than only the few written in by hand above. It is
        // offered only to an assistant that already knows the method family,
        // and a message that already scored against a real topic is left alone,
        // so a passing mention of a name that is also an everyday word cannot
        // pull an unrelated question here.
        if ($bestScore < 6 && isset($words['withdraw_method']) && self::namesWithdrawalMethod($query)) {
            return 'withdraw_method';
        }

        if ($best !== '') {
            return $best;
        }

        // A member asking how to put money in — a deposit, or any payment they
        // have to make — is answered fresh from their own deposit page (see
        // wantsPaymentGuide()), so the sense-based retrieval is not consulted:
        // it reads "add money" or "put money in my account" by association and
        // would carry the message off to an unrelated topic. Their words are
        // left to the payment guide instead.
        if (self::wantsPaymentGuide($query)) {
            return '';
        }

        // Nothing matched a fixed phrase. Before giving up — and before the
        // trainer records a miss — read the member's words against this
        // assistant's own topics by sense (see {@see retrieveTopic()}): when
        // one topic clearly covers what they said, answer with it. Only this
        // assistant's own answers are ever reached this way, so a question
        // never pulls words from another step.
        return self::retrieveTopic($query, $words);
    }

    /**
     * The same normalised message with the greeting words taken out, so a
     * question said beside a hello can be read on its own. Returned still
     * padded the way normalize() leaves a query; a string that is nothing but
     * spaces means the message was nothing but a greeting.
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     * @param  array<string, string>  $words  topic => comma-separated keywords.
     */
    private static function stripGreeting(string $query, array $words): string
    {
        return self::stripTopicWords($query, $words, ChatBotKnowledge::GREETING_TOPICS);
    }

    /**
     * The same normalised message with every routing word of the given topics
     * taken out, so what is left can be read on its own. The longest phrases
     * are set aside first, so a phrase written across several words — "good
     * morning to you", "help me please" — is removed as a whole and leaves
     * nothing behind. Returned still padded the way normalize() leaves a query;
     * a string that is nothing but spaces means the message was nothing but
     * those topics' words.
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     * @param  array<string, string>  $words  topic => comma-separated keywords.
     * @param  array<int, string>  $topics  the topics whose words are set aside.
     */
    private static function stripTopicWords(string $query, array $words, array $topics): string
    {
        $keywords = [];

        foreach ($topics as $topic) {
            foreach (explode(',', (string) ($words[$topic] ?? '')) as $keyword) {
                $keyword = trim(self::normalize($keyword));

                if ($keyword !== '') {
                    $keywords[] = $keyword;
                }
            }
        }

        // The longest phrases are set aside first, so a phrase written across
        // several words is taken out as a whole and leaves nothing behind.
        // Taken one word at a time instead, its own words would leave scraps
        // that are not the topic's, and the message would then no longer read
        // as the topic alone.
        $keywords = array_values(array_unique($keywords));
        usort($keywords, function ($a, $b) {
            $wa = substr_count($a, ' ') + 1;
            $wb = substr_count($b, ' ') + 1;

            return $wa === $wb ? strlen($b) <=> strlen($a) : $wb <=> $wa;
        });

        foreach ($keywords as $keyword) {
            $query = str_replace(' '.$keyword.' ', ' ', $query);
        }

        return ' '.trim(preg_replace('~\s+~u', ' ', $query) ?? '').' ';
    }

    /**
     * The topic a member's newest message is about, read in the flow of the
     * chat rather than on its own. A follow-up — "what date will it be
     * reviewed?", "how do I change it?", "add him" — names no subject of its
     * own, so alone it reaches the fallback, and the answer written for it then
     * has nothing to go on and answers the wrong thing. When such a message
     * leans on what came before it, the earlier lines are put back alongside it
     * so the chat keeps its thread: first the follow-up is read together with
     * those lines, and if it still names nothing, it is answered from the
     * subject the thread itself was already about. A message that already has a
     * topic, or that names its own subject, is left exactly as it was.
     */
    private static function topicInFlow(Ticket $ticket, string $text, int $persona): string
    {
        // What the message names on its own, read against the member's own
        // bank. A message that names a subject of its own — "how it works",
        // "how do I invite", "what is the tax" — stands on its own, and the
        // chat's thread is not read over it: the word "it" inside a whole
        // question is part of that question, not a reference back to the line
        // above. Only a message that names nothing of its own is read against
        // the thread it follows.
        $own = self::matchTopic($text, $persona);

        $context = $own === ChatBotKnowledge::FALLBACK_TOPIC
            ? self::followedContext($ticket, $text)
            : '';

        if ($context !== '') {
            // A greeting said earlier in the chat is not part of the matter in
            // hand, so it is set aside before those lines give the follow-up
            // its subject. The newest message reached the fallback on its own —
            // it is not itself a hello — and a "good morning" two lines up must
            // not answer the question written below it (see matchTopic() for
            // the same guard inside a single message). When the earlier lines
            // were nothing but a greeting there is no subject left to lean on,
            // so the follow-up stands on its own rather than being met with a
            // hello.
            $context = trim(self::stripGreeting(
                self::normalize($context),
                ChatBotKnowledge::topicWords($persona)
            ));

            if ($context !== '') {
                // Read the follow-up together with the lines before it, so the
                // words the member left out are found in the earlier message.
                $withContext = self::matchTopic($context.' '.$text, $persona);

                if ($withContext !== ChatBotKnowledge::FALLBACK_TOPIC) {
                    return $withContext;
                }

                // Even then, the thread has a subject of its own: the follow-up
                // is answered from whatever the earlier messages were about, so
                // a short line that names nothing stays on the matter in hand
                // rather than dropping to the fallback.
                $thread = self::matchTopic($context, $persona);

                if ($thread !== ChatBotKnowledge::FALLBACK_TOPIC) {
                    return $thread;
                }
            }
        }

        // The stages this very ticket's conversation has been through — the
        // flow of the chat itself — read for the newest message.
        $flow = self::flowTopic($ticket, $text, $persona);

        if ($flow !== ChatBotKnowledge::FALLBACK_TOPIC) {
            return $flow;
        }

        // A message that stands apart from the flow is read as a new one, and
        // one that already named its own subject keeps that answer (see the
        // reading at the top of this method).
        return $own;
    }

    /**
     * The stage the ticket's own flow has been through, read for the newest
     * message. A conversation usually opens at one step, and its later lines
     * keep leaning on what was spoken of there even after the account has moved
     * on — a member who began by asking about the fund plan and then says "I
     * need to subscribe" is still in that conversation, and the answer belongs
     * to it rather than to a fresh, general reply. The member's own words and
     * their current stage have both been read already and found nothing, so a
     * bank from the flow that fits the message always beats writing a new one.
     *
     * Only the stages this very ticket passed through are read — the stage the
     * account was at when the assistant had no topic for each of its earlier
     * messages (see recordUnmatched()) — so no other member's steps colour this
     * one's answer.
     */
    private static function flowTopic(Ticket $ticket, string $text, int $persona): string
    {
        // A message that names a step ahead of the member is refused wherever
        // it is read (see respond() and beyondStage()), and the flow is no
        // exception: an old stage may still be read from, but the member is
        // never answered about a step they have not reached.
        if (self::beyondStage($text, $persona) !== null) {
            return ChatBotKnowledge::FALLBACK_TOPIC;
        }

        foreach (self::flowStages($ticket, $persona) as $stage) {
            $topic = self::matchTopic($text, $stage);

            if ($topic !== ChatBotKnowledge::FALLBACK_TOPIC) {
                return $topic;
            }
        }

        return ChatBotKnowledge::FALLBACK_TOPIC;
    }

    /**
     * The other stages this ticket's flow has been through, most recent first.
     * Each earlier message the assistant had no topic for recorded the stage
     * the account was at when it arrived (see recordUnmatched()); read back,
     * those rows are the steps this conversation has already passed through.
     * The stage the account is at now is left out, and so is the
     * pre-withdrawal bank with it, since matchTopic() already reads that as the
     * general answer for a member who has withdrawn.
     *
     * @return array<int, int>
     */
    private static function flowStages(Ticket $ticket, int $persona): array
    {
        try {
            $stages = BotUnmatchedMessage::query()
                ->where('ticket_id', $ticket->id)
                ->whereNotNull('persona')
                ->orderByDesc('id')
                ->pluck('persona')
                ->map(static fn ($stage): int => (int) $stage)
                ->unique()
                ->reject(static fn (int $stage): bool => $stage === $persona
                    || $stage === self::BEFORE_WITHDRAWAL)
                ->take(4)
                ->values();
        } catch (\Throwable $e) {
            return [];
        }

        return $stages->all();
    }

    /**
     * The lines a follow-up is read against: the member's own recent messages,
     * when the newest one names no subject of its own and carries on the matter
     * in hand; otherwise an empty string, so a message that stands on its own
     * is read exactly as written.
     */
    private static function followedContext(Ticket $ticket, string $text): string
    {
        if (! self::leansOnPrevious($text)) {
            return '';
        }

        return self::recentMemberMessages($ticket);
    }

    /**
     * Whether a message is a follow-up leaning on what came before it: a
     * question carrying a referring word — "it", "that", "the same", "him" —
     * a line that opens by carrying on the matter in hand ("and...", "so...",
     * "add him") rather than naming a subject of its own, or a bare question
     * that leaves its subject entirely unsaid ("how long?", "what date?",
     * "which one?"). A message that names its own subject ("what is swift
     * code") does none of these and is not read against the earlier message.
     */
    private static function leansOnPrevious(string $text): bool
    {
        $query = self::normalize($text);

        if ($query === '') {
            return false;
        }

        // A referring word points back at the subject just spoken of.
        if (preg_match(
            '~\b(it|its|that|this|these|those|them|they|him|her|she|he|his|another|same|again|also|too)\b~',
            $query
        )) {
            return true;
        }

        // A bare opener — a conjunction or a plain continuation verb ("add
        // him", "send it", "and my friend?") — carries on the same matter
        // without naming it again. The message has already reached the
        // fallback to get here, so a line like this has nothing of its own to
        // answer and belongs to the thread.
        if (preg_match(
            '~^ (and|but|so|then|plus|please|what about|how about|add|send|do|fix|check|remove|delete|cancel|change|update) ~',
            $query
        )) {
            return true;
        }

        // A continued complaint — "i did everything", "it still will not
        // open", "nothing works", "no luck" — carries on the matter in hand
        // rather than naming a new one, so it belongs to the thread it
        // follows. The message has already reached the fallback, so a line
        // reporting that a known problem persists has nothing of its own to
        // answer: read against the earlier message, it is answered about the
        // matter that message raised instead of being guessed at afresh.
        if (preg_match(
            '~ (did everything|tried everything|nothing works?|no luck|no change'
            .'|still (not|isnt|doesnt|dont|wont|cant|no)) ~',
            $query
        )) {
            return true;
        }

        // A message that is nothing but a question word — "why?", "how?",
        // "when?" — leaves the whole question unsaid, so it belongs to the
        // thread it follows rather than standing on its own.
        if (in_array(trim($query), ['what', 'when', 'where', 'who', 'which', 'why', 'how'], true)) {
            return true;
        }

        // A bare question that leaves its subject entirely unsaid — "how
        // long?", "what date?", "which one?", "now what?" — leans on the
        // matter just raised instead of naming a subject of its own. The
        // message has already reached the fallback to get here (so it named
        // no routed subject), and a question written only about the matter in
        // hand belongs to the thread it follows.
        return (bool) preg_match(
            '~^ (how (long|much|many|soon|often|come)'
            .'|what (date|time|day|if|else|now|next|do i do|should i do)'
            .'|which ones?'
            .'|now what|then what|so what|and then) ~',
            $query
        );
    }

    /**
     * The member's own messages just before the newest one, joined into one
     * line, or an empty string. A follow-up leans on what came before it, so
     * the subject it leaves out is read from these earlier lines. The newest
     * member message is the one being answered and is left out; only a
     * person's words give the context its subject, so the assistant's own
     * replies are skipped over.
     */
    private static function recentMemberMessages(Ticket $ticket, int $count = 3): string
    {
        $rows = $ticket->messages()
            ->where('sent_by', $ticket->user_id)
            ->reorder('id', 'desc')
            ->take($count + 1)
            ->get();

        $context = [];

        // The first row is the message being answered; the ones after it are
        // the context a follow-up is read against.
        foreach ($rows->slice(1) as $row) {
            $content = trim((string) $row->content);

            if ($content !== '') {
                $context[] = $content;
            }
        }

        return implode(' ', $context);
    }

    /**
     * Whether a message names one of our payout methods while also being about
     * a payout. The method is read from the catalogue, so every method the
     * platform lists is recognised. A payout word is normally what marks the
     * message; failing that, a bare "can I use <method>" is taken too, unless
     * the message says what the method would be used for in some other way
     * ("buy invites"), so a name that is also an everyday word ("wise",
     * "wave") cannot pull an unrelated question to the withdrawal family.
     */
    private static function namesWithdrawalMethod(string $query): bool
    {
        if ($query === '') {
            return false;
        }

        $isPayout = (bool) preg_match('~\b(withdraw|withdrawals?|cash\s?out|cashouts?|payouts?|pay\s?out|get paid|receives?|received|payments?|methods?|supported|support|accept(?:ed)?|available)\b~', $query);

        if (! $isPayout
            && (! preg_match('~\buse[sd]?\b~', $query)
                || preg_match('~\b(buy|buys|buying|hire|hires|hiring|borrow|borrows|borrowing|purchase|purchases|purchasing|rent|renting|sell|selling)\b~', $query))) {
            return false;
        }

        return self::findMethod($query, PaymentMethod::query()->get()) !== null;
    }

    /**
     * Whether a message is about making a payment — settling the postpaid
     * referrals, the marketer's fee, an invite package or any other charge.
     * Read from the member's own words, so a message the topics do not hold,
     * such as "id like to pay for the refferals ive recieved via post paid",
     * is still met with the payment methods their own country is served by
     * rather than being left without an answer.
     */
    private static function wantsToPay(string $text): bool
    {
        $query = self::normalize($text);

        foreach ([' pay ', ' pays ', ' paying ', ' payment ', ' payments ', ' paybill ', ' postpaid ', ' post paid ', ' send cash ', ' cash send ', ' cashsend '] as $word) {
            if (str_contains($query, $word)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether the member believes the marketer fee can be settled out of the
     * payout they are waiting for — "I can pay after I withdraw", "pay when I
     * receive it", "pay once I am paid". The two things the message holds — a
     * payment and a "later, from the money" clause tied to the withdrawal — are
     * what mark it, so a plain "how long after I pay" is left to its own topic.
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     */
    private static function paysAfterWithdrawal(string $query): bool
    {
        if (! preg_match('~\b(?:pay|pays|paying|payment|payments)\b~', $query)) {
            return false;
        }

        // A timing question about the payment is not this: "how long after I
        // pay" asks when, not whether the fee may wait for the payout.
        if (preg_match('~\bhow long\b~', $query)) {
            return false;
        }

        return (bool) preg_match(
            '~\b(?:after|before|once|when|until|till|as soon as)\b[^?]{0,30}\b(?:withdraw|withdraws|withdrawal|withdrawing|withdrew|receive|receives|receiving|received|payout|credited|money|cash)\b~',
            $query
        );
    }

    /**
     * Whether the member is asking whether the marketing invite loan may be
     * paid down in stages — "can I pay in installments", "can I pay in small
     * amounts", "can I pay slowly", "can I pay bit by bit", "can I pay
     * partially", "what is the minimum amount to pay". The smallest amount the
     * member may pay at a time is part of the loan's own terms, so such a
     * message keeps the loan's line rather than being walked through making a
     * payment (see {@see wantsToPay()} and {@see wantsPaymentGuide()}).
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     */
    private static function wantsInstallments(string $query): bool
    {
        // The word itself is decisive: "can I pay in installments".
        if (preg_match('~\b(?:installments?|instalments?)\b~', $query)) {
            return true;
        }

        // Otherwise the message must speak of paying — or of clearing the loan
        // from the balance — in a staged way: part of it, small amounts, little
        // by little, bit by bit, slowly, gradually, piece by piece, or the
        // smallest amount that may be paid at once.
        if (! preg_match('~\b(?:pay|pays|paying|payment|payments|clear|clears|clearing|settle|settles|settling|deposits?|depositing)\b~', $query)) {
            return false;
        }

        return (bool) preg_match(
            '~\b(?:part|parts|partial|partially|partly)\b'
            . '|\bparts? payments?\b'
            . '|\b(?:small|smaller|little)\b'
            . '|\bbits?\b'
            . '|\bpieces?\b'
            . '|\bslowly\b|\bgradually\b'
            . '|\b(?:minimum|smallest)\b'
            . '|\b(?:two|three|several|more)\s+payments?\b'
            . '~',
            $query
        );
    }

    /**
     * Whether the member is asking WHETHER a deposit is needed to withdraw — a
     * yes/no question about the conditions — rather than asking how to put
     * money in. "Is it necessary to make a deposit?", "do I need a deposit to
     * withdraw?" and "is a deposit required?" are all the same question, and
     * the answer to every one of them is the fixed one: no deposit is ever
     * needed. Read ahead of the payment walkthrough (see
     * {@see wantsPaymentGuide()}), so a member weighing up a deposit is told
     * none is required instead of being walked through making one.
     *
     * A message that asks how to deposit, or says the member wants to, is the
     * walkthrough itself and is left to it.
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     */
    private static function asksIfDepositNeeded(string $query): bool
    {
        if (! preg_match('~\bdeposits?\b|\bdepositing\b~', $query)) {
            return false;
        }

        // Asking how to deposit, or saying they want to, is the walkthrough.
        if (preg_match('~\bhow (?:do|can|to|would|should) i\b|\bhow to\b|\bwhere (?:do|can|to) i\b|\bwhere to\b|\bhelp me\b|\bguide me\b|\bwalk me\b|\bshow me\b|\bi (?:want|wish|would like|would love|intend|am trying)\b~', $query)) {
            return false;
        }

        return (bool) preg_match(
            '~'
            . '\b(?:necessary|needed|required|mandatory|compulsory|obligatory|essential)\b[^?]{0,60}\bdeposits?\b'
            . '|\bdeposits?\b[^?]{0,60}\b(?:necessary|needed|required|mandatory|compulsory|obligatory|essential)\b'
            . '|\b(?:do|does|did|will|would|should|is|are|am|could)\b[^?]{0,40}\b(?:need|needs|needed|have|has|must|require|requires|required)\b[^?]{0,40}\bdeposits?\b'
            . '|\b(?:must|should)\s+(?:i|we|one)\s+(?:make\s+|make a\s+|pay\s+|pay a\s+|need\s+to\s+)?deposits?\b'
            . '|\bmust\b[^?]{0,30}\bdeposits?\b'
            . '|\b(?:no|without|any)\s+(?:a\s+|the\s+)?deposits?\b'
            . '|\bwithout depositing\b'
            . '~',
            $query
        );
    }

    /**
     * Whether a message asks to withdraw while doing away with the invites —
     * "how to withdraw without referring my friends", "can I cash out without
     * inviting anyone", "is there a way to withdraw and skip the referrals".
     * The member is asking whether the requirement can be bypassed, so the
     * message is settled on the invite family rather than answered with the
     * Withdraw-page walkthrough. Read only when a withdrawal is named and the
     * invites are what they want to avoid, so a plain "how do I withdraw" and
     * an unrelated "without" ("without a bank account") both keep their topic.
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     */
    private static function asksToWithdrawWithoutInvites(string $query): bool
    {
        if (! preg_match('~\b(?:withdraw|withdrawal|withdrawing|cash|cashing|payout)\b~', $query)) {
            return false;
        }

        if (! preg_match('~\b(?:without|avoid|avoiding|skip|skipping)\b~', $query)) {
            return false;
        }

        return (bool) preg_match('~\b(?:invite|invites|inviting|invited|invitation|invitations|refer|refers|referred|referring|refering|referee|referees|referral|referrals|friend|friends|team|people)\b~', $query);
    }

    /**
     * Whether a message quotes the invite requirement back at us — it names the
     * invites (friends, referrals) beside a figure ("20", "at least 20") and
     * the withdrawal ("refer at least 20 friends to continue with the
     * withdrawal"). Such a message is about the requirement, so it is answered
     * by the invite family. A "how many / how much" question is the count
     * question and is left to invite_count_required.
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     */
    private static function namesInviteFigureInWithdrawal(string $query): bool
    {
        if (! preg_match('~\b(?:invite|invites|inviting|invited|invitation|invitations|refer|refers|referred|referring|refering|referee|referees|referral|referrals|friend|friends)\b~', $query)) {
            return false;
        }

        if (! preg_match('~\b(?:withdraw|withdrawal|withdrawing)\b~', $query)) {
            return false;
        }

        if (! preg_match('~\b(?:at least|minimum|min|20|twenty)\b~', $query)) {
            return false;
        }

        return ! preg_match('~\bhow (?:many|much)\b~', $query);
    }

    /**
     * Whether a message is about putting money into the account — a deposit, or
     * any other payment the member has to make. Wider than the word "deposit":
     * "add funds", "fund my account", "top up", "load my account", "pay in",
     * "put money" and the whole pay / payment family all count.
     *
     * A message like this is never answered with a stored line. It is answered
     * fresh each time by the answer-writing step, which is handed the member's
     * own deposit methods and told to guide them step by step from a picture of
     * their own screen (see App\Jobs\AnswerFallback and
     * App\Support\DepositMethods). Nothing about it is kept: the walkthrough
     * depends on what the member's screen shows, so the same words to another
     * member would be wrong.
     */
    private static function wantsPaymentGuide(string $text): bool
    {
        $query = self::normalize($text);

        if ($query === '') {
            return false;
        }

        foreach ([
            ' deposit ', ' deposits ', ' depositing ',
            ' add funds ', ' add money ', ' fund my account ', ' fund your account ',
            ' funding my account ', ' top up ', ' topup ', ' load my account ',
            ' pay in ', ' put money ', ' make a deposit ',
            // The rails the deposit page itself names, so a member who writes
            // about the part of the payment they are on — the ramp, the
            // checkout, the coin, the address — is walked through it rather
            // than answered as though they had said nothing.
            ' alchemy ', ' alchemypay ', ' nowpayment ', ' nowpayments ',
            ' now payment ', ' now payments ', ' on ramp ', ' onramp ', ' ramp ',
            ' buy eth ', ' buy crypto ', ' buy usdt ', ' usdt ', ' trc20 ',
            ' trc 20 ', ' wallet address ', ' deposit address ', ' payment address ',
        ] as $word) {
            if (str_contains($query, $word)) {
                return true;
            }
        }

        return self::wantsToPay($text);
    }

    /**
     * Whether this member is already part way through the payment walkthrough:
     * the last thing the assistant said on the ticket was a step of it, under
     * its own fixed topic (see App\Jobs\AnswerFallback). A picture that then
     * arrives with no words is the next screen of that same walkthrough, so the
     * assistant keeps guiding rather than treating the picture as a fresh
     * question it cannot place.
     */
    private static function midPaymentGuide(Ticket $ticket): bool
    {
        return $ticket->messages()
            ->where('is_bot', true)
            ->latest('id')
            ->value('bot_topic') === self::PAYMENT_GUIDE_TOPIC;
    }

    /**
     * The wallet-address step of a deposit a member says has not landed.
     *
     * A member who writes that money they sent has not been added is asked for
     * the wallet address they paid to, under its own fixed topic; the next
     * message on the thread is read as that address. The deposit is then looked
     * up: a redeposit to one of the member's own deposit addresses is added to
     * the account at once, and a first deposit is left to the deposit poller
     * with the address re-checked in an hour (see RecheckUncreditedDeposit).
     *
     * Returns the reply posted, or null when the message is not this matter, so
     * the caller falls through to the ordinary flow.
     */
    private static function handleUncreditedDeposit(Ticket $ticket, User $user, string $text): ?TicketMessage
    {
        $awaiting = $ticket->messages()
            ->where('is_bot', true)
            ->latest('id')
            ->value('bot_topic') === self::PAYMENT_ADDRESS_TOPIC;

        $address = self::extractWalletAddress($text);

        // The assistant had asked for the address and the member answered: a
        // long token is taken as that answer even when no chain's shape matched
        // it, so no coin's address leaves the assistant saying it did not
        // understand. A stray address for another matter is still left alone,
        // because this only fires while the ask is the last thing on the thread.
        if ($address === null && $awaiting) {
            $address = self::answeredAddress($text);
        }

        // An address is acted on only when it is the answer to the address the
        // assistant just asked for, or the message itself reads as a deposit
        // that never landed. A stray address for another matter is left alone.
        if ($address !== null) {
            if ($awaiting || self::readsAsUncreditedDeposit($text)) {
                return self::resolveDepositAddress($ticket, $user, $address);
            }

            return null;
        }

        if (self::readsAsUncreditedDeposit($text)) {
            return self::postAnswer($ticket, self::PAYMENT_ADDRESS_TOPIC, self::depositAskLine());
        }

        return null;
    }

    /**
     * Look a member's own deposit address up and answer on the spot: a
     * redeposit found there is added to the account and confirmed; an address
     * that is one of the member's withdrawal addresses is said to be exactly
     * that, not a deposit address; an address that is not one of the member's
     * own is said so, and they are asked again for the address they really paid
     * to; an address with no payment on it at all is reported as such; and an
     * address whose payments have all been added already is confirmed as
     * settled. Only a payment still left to the deposit poller is answered with
     * an hour to wait, and only that address is re-checked when the hour is up
     * — when it still has not landed the chat is handed to a live agent (see
     * RecheckUncreditedDeposit).
     */
    private static function resolveDepositAddress(Ticket $ticket, User $user, string $address): ?TicketMessage
    {
        $result = (new NowPaymentHelper())->resolveDepositForUser($user, $address);
        $outcome = $result['result'] ?? '';

        if ($outcome === 'credited') {
            return self::postAnswer($ticket, 'deposit_credited', self::depositSuccessLine());
        }

        // The address is the one the member is paid out to, not a deposit
        // address, so money sent to it is not a deposit at all and nothing is
        // traced: the member is told exactly that.
        if ($outcome === 'withdrawal') {
            return self::postAnswer($ticket, 'deposit_withdrawal_address', self::depositWithdrawalLine());
        }

        // The address is one of this member's own deposits that nothing has
        // reached: there is no payment of theirs to trace, so no hour is asked
        // for and no live agent is needed — the address they really paid to is
        // asked for again. The ask carries the address topic so their next
        // message is read as the answer to it.
        if ($outcome === 'no_transaction') {
            return self::postAnswer($ticket, self::PAYMENT_ADDRESS_TOPIC, self::depositNoTransactionLine());
        }

        // The address is not one of this member's own deposits, so there is
        // nothing of theirs paid to it to trace: no hour is asked for and no
        // live agent is needed — the address they really paid to is asked for
        // again. The ask carries the address topic so their next message is
        // read as the answer to it.
        if ($outcome === 'not_found') {
            return self::postAnswer($ticket, self::PAYMENT_ADDRESS_TOPIC, self::depositNotYoursLine());
        }

        // Every payment to the address is already on the account, so nothing is
        // outstanding. Saying so plainly keeps a member from being told to wait
        // an hour for a payment that has already been added.
        if ($outcome === 'already') {
            return self::postAnswer($ticket, 'deposit_already', self::depositAlreadyLine());
        }

        return self::postAnswer($ticket, 'deposit_pending', self::depositHoldLine());
    }

    /**
     * Whether the message reads as money the member sent that has not landed: a
     * payment, deposit or transfer, and it has not been added, credited or
     * shown on the account. Read without the assistant's own routing words, so
     * it holds for both assistants.
     */
    private static function readsAsUncreditedDeposit(string $text): bool
    {
        $query = self::normalize($text);

        if ($query === '') {
            return false;
        }

        // It has to be about money that was sent or paid...
        if (! preg_match('~\b(paid|pay|paying|payment|payments|sent|send|sending|deposited|deposit|deposits|topped|top|topup|transferred|transfer|funds|money|redeposit|crypto)\b~', $query)) {
            return false;
        }

        // ...and it has to say that it did not land. "Approved" is part of this
        // list: "I deposited funds and they were never approved" is one of the
        // commonest ways a member reports it, and leaving it out sent those
        // messages to the withdrawal answers instead.
        return (bool) preg_match(
            '~\bnot\s+(?:been\s+)?(?:add|credit|reflect|receiv|show|appear|updat|count|land|arriv|see|approv|confirm|process|complet)\w*'
            .'|\b(?:hasnt|havent|hadnt|didnt|doesnt|dont|wont|never|has not|have not|had not|did not|does not|do not|will not|can not|cannot|cant)\s+(?:been\s+)?(?:add|credit|reflect|receiv|show|appear|updat|count|land|arriv|see|approv|confirm|process|complet)\w*'
            .'|\b(?:isnt|arent|wasnt|werent|is not|are not|was not|were not)\s+(?:in|on)\s+my\s+(?:account|balance|wallet)'
            .'|\bnot\s+(?:in|on)\s+my\s+(?:account|balance|wallet)\b'
            .'|\bredeposit\b|\bpaid (?:it )?twice\b|\bpaid (?:it )?again\b|\bdouble payment\b'
            .'|\b(?:paid|pay|sent|send|sending|deposited|deposit|transferred|transfer|topped|top)\b[^.?!\n]{0,30}\b(?:twice|two times|again)\b'
            .'|\bmissing\b~',
            $query
        );
    }

    /**
     * The wallet address in the member's message, whatever chain it belongs to —
     * every coin is accepted, so an Ethereum address written with its 0x prefix,
     * a Tron address (T…), a Bitcoin address (1…/3…/bc1…) or any other long
     * address-shaped token is read as one. Null when the message carries none.
     */
    private static function extractWalletAddress(string $text): ?string
    {
        // Ethereum and every EVM chain, written with its 0x prefix.
        if (preg_match('~0x[a-fA-F0-9]{40}~', $text, $matches)) {
            return $matches[0];
        }

        // The same address written without its prefix.
        if (preg_match('~\b[a-fA-F0-9]{40}\b~', $text, $matches)) {
            return '0x'.$matches[0];
        }

        // Tron, 34 characters beginning with T — the chain USDT-TRC20 pays on.
        if (preg_match('~\bT[1-9A-HJ-NP-Za-km-z]{33}\b~', $text, $matches)) {
            return $matches[0];
        }

        // Bitcoin and the other base58 chains (1…, 3…, L…, M…, D… and the like).
        if (preg_match('~\b[13][a-km-zA-HJ-NP-Z1-9]{25,34}\b~', $text, $matches)) {
            return $matches[0];
        }

        // Segwit-style addresses (bc1…, ltc1… and the like).
        if (preg_match('~\b(?:bc1|ltc1|tb1)[02-9ac-hj-np-z]{25,62}\b~i', $text, $matches)) {
            return $matches[0];
        }

        // Whatever is left: the first long token carrying both a letter and a
        // digit is the shape every other chain's address takes, so no coin is
        // refused for want of a pattern of its own.
        if (preg_match_all('~\b[A-Za-z0-9]{26,64}\b~', $text, $matches)) {
            foreach ($matches[0] as $candidate) {
                if (preg_match('~[A-Za-z]~', $candidate) && preg_match('~[0-9]~', $candidate)) {
                    return $candidate;
                }
            }
        }

        return null;
    }

    /**
     * The first long alphanumeric token in a message, taken as the address when
     * the assistant had asked for one and no known shape matched: a member
     * answering that ask is not told the assistant did not understand them
     * because their chain's address looks unlike the others.
     */
    private static function answeredAddress(string $text, int $min = 20): ?string
    {
        if (preg_match('~\b[A-Za-z0-9]{'.$min.',}\b~', $text, $matches)) {
            return $matches[0];
        }

        return null;
    }

    /** The assistant's ask for the wallet address a payment was made to. */
    private static function depositAskLine(): string
    {
        return 'Thanks for flagging that — I will trace it for you. Please send the wallet address you paid to, any coin, and I will look it up right away.';
    }

    /**
     * The assistant's confirmation that a redeposit it found has been added to
     * the account. Public so the recheck job can speak it too, when a payment
     * that was left to the poller has since landed.
     */
    public static function depositSuccessLine(): string
    {
        return 'Good news — I found that payment and it has now been added to your account. Please check your transactions to confirm it is there.';
    }

    /** The assistant's ask for an hour, while a first deposit is confirmed. */
    private static function depositHoldLine(): string
    {
        return 'I have looked into that address. The payment is still being confirmed on the network, so please give it about an hour and it will be added to your account automatically. If it has not appeared within the hour, I will hand your chat to a live agent to take it on.';
    }

    /**
     * The assistant's answer when the address quoted is not one of the
     * member's own deposit addresses, so there is nothing of theirs paid to it
     * to trace. No hour is asked for and no agent is needed; the member is
     * asked again for the address they really paid to.
     */
    private static function depositNotYoursLine(): string
    {
        return 'I checked that address and it is not one of the deposit addresses on your account, so I cannot trace a payment of yours to it. Please share the wallet address you actually paid to, any coin, and I will look it up.';
    }

    /**
     * The assistant's answer when every payment to the address is already on
     * the account, so nothing is outstanding.
     */
    private static function depositAlreadyLine(): string
    {
        return 'I checked that address and every payment made to it is already on your account — there is nothing outstanding to add. Please open your transactions to see them listed.';
    }

    /**
     * The assistant's answer when the address quoted is one the member is paid
     * out to rather than a deposit address, so money sent to it is not a
     * deposit.
     */
    private static function depositWithdrawalLine(): string
    {
        return 'That address is the wallet your withdrawal is paid out to, not a deposit address — nothing sent to it counts as a deposit here. If you meant to add funds, please use the deposit address shown on the deposit page.';
    }

    /**
     * The assistant's answer when the address is one of the member's own
     * deposit addresses but no payment has reached it at all; the member is
     * asked again for the address they really paid to.
     */
    private static function depositNoTransactionLine(): string
    {
        return 'I looked that address up and no payment has reached it yet. If you sent the money to a different address, please share that one, any coin, and I will check it for you.';
    }

    /**
     * Whether the member is reporting that the payment in front of them has
     * gone wrong: it failed, was declined or refused, threw an error, or their
     * account was suspended or blocked by the payment merchant. Read only while
     * the member is already inside the payment walkthrough (see
     * {@see midPaymentGuide()}), so a payment that has gone wrong is kept in the
     * walkthrough: the answer-writing step asks for a screenshot of the error
     * first, and only once that screenshot confirms it points the member at the
     * payment agent on Telegram (see App\Support\FallbackAnswerer).
     */
    private static function reportsPaymentError(string $text): bool
    {
        $query = self::normalize($text);

        if ($query === '') {
            return false;
        }

        return (bool) preg_match(
            '~'
            . '\b(?:error|errors|erroring|failed|failing|fail|declined|decline|refused|refuse|rejected|reject)\b'
            . '|\b(?:suspended|suspension|blocked|block|flagged|frozen)\b'
            . '|\bnot working\b|\bnot work\b|\bdoes not work\b|\bdoesnt work\b'
            . '|\bwont work\b|\bwill not work\b|\bnot go through\b|\bdid not go through\b'
            . '|\bwent wrong\b|\bgoes wrong\b|\bwent through wrong\b'
            . '~',
            $query
        );
    }

    /**
     * Attach a friend to the member's team when the member, chasing an invite
     * that has not shown, sends in the email their friend signed up with.
     *
     * The member is only answered from here in the missing-invite
     * conversation — the assistant having just asked for that email on this
     * thread (invite_not_reflected / invite_cannot_see), or the message itself
     * reading that way — and only when it carries an email. An email sent for
     * any other reason is left to the ordinary flow, so a stray address never
     * claims a referral.
     *
     * Nothing is done unless the email belongs to a real account whose own
     * referral record has no referrer — that is, a member no one has invited
     * yet. An existing referrer is never overwritten: a friend already tied to
     * this member is reported as such, and one tied to someone else is left
     * untouched and the member pointed at a live agent.
     *
     * Returns the reply posted, or null when the message is not this matter,
     * so the caller falls through to the ordinary flow.
     */
    private static function linkReferredFromMessage(Ticket $ticket, User $user, string $text, int $persona, string $seed): ?TicketMessage
    {
        $email = self::referredEmail($text);

        if ($email === null || ! self::inMissingInviteChat($ticket, $text, $persona)) {
            return null;
        }

        $topic = self::linkReferredFriend($user, $email);
        $english = self::renderEnglish($topic, $seed, $persona);

        if ($english === '') {
            return null;
        }

        // The email the member sent is woven into the reply, so it reads as an
        // answer about their own friend rather than a general line.
        $english = self::interpolate($english, $user, [':friend' => $email]);

        return self::postAnswer($ticket, $topic, $english);
    }

    /**
     * The first email address written in the member's own words, lower-cased,
     * or null. Taken from the raw message, not the normalised one, so the
     * address survives the punctuation sweep intact.
     */
    private static function referredEmail(string $text): ?string
    {
        if (! preg_match_all('~[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}~i', $text, $matches)) {
            return null;
        }

        foreach ($matches[0] as $candidate) {
            $email = mb_strtolower(trim((string) $candidate, " \t\n\r\0\x0B.,;:'\"()<>[]"));

            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $email;
            }
        }

        return null;
    }

    /**
     * Whether the member is in the missing-invite conversation: the assistant
     * has just asked for the friend's email on this thread, the message itself
     * routes to that matter, or its own words read that way — names an invite,
     * referral, friend or team and says it has not shown, is not counted, or is
     * missing. A friend's email is only traced inside this matter.
     */
    private static function inMissingInviteChat(Ticket $ticket, string $text, int $persona): bool
    {
        // The assistant's own last line on this thread names the matter: it
        // asked for the friend's email, or answered about one the member just
        // sent (including "no such user", "already linked", "already yours").
        // A reply that is the email alone carries no invite word of its own,
        // so it is the thread that keeps it inside this conversation.
        $lastTopic = $ticket->messages()
            ->where('is_bot', true)
            ->latest('id')
            ->value('bot_topic');

        if (in_array($lastTopic, [
            'invite_not_reflected',
            'invite_cannot_see',
            'invite_link_done',
            'invite_link_already',
            'invite_link_elsewhere',
            'invite_link_unknown',
            'invite_link_self',
        ], true)) {
            return true;
        }

        // Otherwise it is read as the flow reads it — with the lines before it
        // — so a follow-up that leans on the thread ("what about their email?")
        // is recognised even though it names no invite word by itself.
        if (in_array(self::topicInFlow($ticket, $text, $persona), ['invite_not_reflected', 'invite_cannot_see'], true)) {
            return true;
        }

        return self::readsAsMissingInvite($text);
    }

    /**
     * Whether the message reads as an invite that has not shown: it names an
     * invite, referral, friend or team and also says that part is missing, has
     * not shown, or is not counted. Read without an assistant's own routing
     * words, so it holds for both assistants.
     */
    private static function readsAsMissingInvite(string $text): bool
    {
        $query = self::normalize($text);

        if ($query === '') {
            return false;
        }

        if (! preg_match('~\b(invite|invites|invited|invitee|invitees|referral|referrals|referred|referee|referees|friend|friends|team)\b~', $query)) {
            return false;
        }

        return (bool) preg_match(
            '~\b(not|never|didnt|dont|doesnt|isnt|hasnt|havent|missing|absent|zero)\b'
            . '|\bnot (showing|show|appearing|appear|reflected|counting|counted|linked|credited|added|updated|register|registering)\b'
            . '~',
            $query
        );
    }

    /**
     * Settle a friend's email into the reply it calls for.
     *
     * The friend is attached to the member's team only when the email belongs
     * to a real account whose own referral record carries no referrer yet. A
     * friend already tied to this member is reported as already theirs; one
     * tied to anyone else is left untouched, and a missing or unlinkable
     * account is reported so the member can correct the address. An existing
     * referrer is never overwritten.
     *
     * @return string  the topic key of the reply to send.
     */
    private static function linkReferredFriend(User $complainant, string $email): string
    {
        try {
            $friend = User::where('email', $email)->first();

            if (! $friend) {
                return 'invite_link_unknown';
            }

            if ((int) $friend->id === (int) $complainant->id) {
                return 'invite_link_self';
            }

            $referral = Referral::where('user_id', $friend->id)->first();

            // A friend with no referral record of their own: one is opened for
            // them, tied to this member, so the invite counts from here on.
            if (! $referral) {
                $friend->referral()->create([
                    'referrer_id' => $complainant->id,
                    'code' => (string) random_int(10000000, 99999999),
                ]);

                return 'invite_link_done';
            }

            if ($referral->referrer_id === null) {
                Referral::where('user_id', $friend->id)->update(['referrer_id' => $complainant->id]);

                return 'invite_link_done';
            }

            if ((int) $referral->referrer_id === (int) $complainant->id) {
                return 'invite_link_already';
            }

            return 'invite_link_elsewhere';
        } catch (\Throwable $e) {
            Log::warning('Referral auto-link failed: '.$e->getMessage());

            return 'invite_link_unknown';
        }
    }

    private static function normalize(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');

        // Fold apostrophes away before the punctuation sweep, so a contraction
        // reads as one word: "don't" and "dont" both become "dont", and the
        // words written for one form then answer the other.
        $text = str_replace(["'", '’', '‘', '`', '´'], '', $text);
        $text = preg_replace('~[^\p{L}\p{N}\s]+~u', ' ', $text) ?? '';

        return ' '.trim(preg_replace('~\s+~u', ' ', $text) ?? '').' ';
    }

    /**
     * The normalised message with each word the assistant does not know read as
     * the word it was most likely meant to be, so a misspelling still reaches
     * its topic: "ftiend" is read as "friend", "stil" as "still". No dictionary
     * is kept here — the assistant's own routing words are the vocabulary, so
     * the correction is made in whatever language the member wrote in. The
     * word is rewritten to the one known word nearest it; when two or more
     * are equally near, one is still taken if they would all route to the same
     * place. Only when the nearest words would route apart — or none is near at
     * all — is the word left untouched, so no guess is ever made on the
     * member's behalf and an unknown word is never carried off to an unrelated
     * topic.
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     * @param  array<string, string>  $words  topic => comma-separated keywords.
     */
    private static function correctSpelling(string $query, array $words): string
    {
        $vocabulary = self::vocabulary($words);

        if ($query === '' || ! $vocabulary) {
            return $query;
        }

        $tokens = preg_split('~\s+~u', trim($query)) ?: [];
        $changed = false;

        foreach ($tokens as $index => $token) {
            $length = mb_strlen($token, 'UTF-8');

            // Words of three letters or fewer, and anything carrying a figure,
            // are left alone: there is too little of them to know what was
            // meant, and a wrong guess would cost an answer where a miss only
            // leaves the message as it was.
            if ($length < 4 || preg_match('~\d~u', $token) || isset($vocabulary[$token])) {
                continue;
            }

            // A word of six letters or fewer is allowed a single change, a
            // longer one two: enough for a slipped letter or two ("ftiend" →
            // "friend", "frineds" → "friends") without reaching across to an
            // unrelated word.
            $limit = $length >= 7 ? 2 : 1;
            $closest = [];
            $bestDistance = $limit + 1;

            foreach ($vocabulary as $known => $_) {
                if (abs(mb_strlen($known, 'UTF-8') - $length) > $limit) {
                    continue;
                }

                $distance = self::editDistance($token, $known, $limit);

                if ($distance > $limit) {
                    continue;
                }

                if ($distance < $bestDistance) {
                    $bestDistance = $distance;
                    $closest = [$known];
                } elseif ($distance === $bestDistance) {
                    $closest[] = $known;
                }
            }

            // A single closest word is taken as the reading. When several are
            // equally close, one is still taken if they can all route to a
            // common topic — the reading then cannot carry the message to the
            // wrong place, since every one of them answers there — and the one
            // nearest in length, then first in order, is chosen so a phrase
            // ("buenos dias") is kept whole. Only when the closest words would
            // route to different topics is the word left as it was, no guess
            // made on the member's behalf.
            $reading = '';

            if (count($closest) === 1) {
                $reading = $closest[0];
            } elseif ($closest) {
                $shared = null;

                foreach ($closest as $known) {
                    $topics = array_keys($vocabulary[$known] ?? []);
                    $shared = $shared === null ? $topics : array_intersect($shared, $topics);

                    if (! $shared) {
                        break;
                    }
                }

                if ($shared) {
                    usort($closest, function ($a, $b) use ($length) {
                        $da = abs(mb_strlen($a, 'UTF-8') - $length);
                        $db = abs(mb_strlen($b, 'UTF-8') - $length);

                        return $da === $db ? strcmp($a, $b) : $da <=> $db;
                    });

                    $reading = $closest[0];
                }
            }

            if ($reading !== '') {
                $tokens[$index] = $reading;
                $changed = true;
            }
        }

        return $changed ? ' '.implode(' ', $tokens).' ' : $query;
    }

    /**
     * Every single word the given topics route on, and the topics each of those
     * words belongs to. This is the vocabulary a misspelling is read against
     * (see {@see correctSpelling()}); building it from the routing words
     * themselves keeps the correction in step with the answers, in whichever
     * languages they are written. A word shared by several topics — a "hello"
     * written the same way in two languages — carries them all, so a reading
     * known to route to one place can be told from one that could go elsewhere.
     *
     * @param  array<string, string>  $words  topic => comma-separated keywords.
     * @return array<string, array<string, true>>  known word => topics it routes.
     */
    private static function vocabulary(array $words): array
    {
        $vocabulary = [];

        foreach ($words as $topic => $list) {
            foreach (explode(',', (string) $list) as $keyword) {
                foreach (preg_split('~\s+~u', trim(self::normalize($keyword))) ?: [] as $token) {
                    if ($token !== '') {
                        $vocabulary[$token][$topic] = true;
                    }
                }
            }
        }

        return $vocabulary;
    }

    /**
     * The number of single-character changes that turn one word into another,
     * counted by character rather than by byte so a word written in any script
     * — Cyrillic, Arabic, Chinese — is measured the same way. Stops as soon as
     * the count is known to pass $limit, so a word far from all others is
     * dismissed cheaply; the caller only ever needs to know whether the words
     * are close, never by exactly how much.
     */
    private static function editDistance(string $a, string $b, int $limit): int
    {
        if ($a === $b) {
            return 0;
        }

        $a = mb_str_split($a);
        $b = mb_str_split($b);
        $la = count($a);
        $lb = count($b);

        if (abs($la - $lb) > $limit) {
            return $limit + 1;
        }

        $previous = range(0, $lb);

        for ($i = 1; $i <= $la; $i++) {
            $current = [$i];

            for ($j = 1; $j <= $lb; $j++) {
                $cost = $a[$i - 1] === $b[$j - 1] ? 0 : 1;
                $current[$j] = min(
                    $previous[$j] + 1,
                    $current[$j - 1] + 1,
                    $previous[$j - 1] + $cost
                );
            }

            $previous = $current;
        }

        return $previous[$lb] > $limit ? $limit + 1 : $previous[$lb];
    }

    /**
     * The images on the member's own message, if any, reduced to the files the
     * answer-writing step can read. Only the picture formats it understands are
     * kept — JPG, PNG and WEBP — and only the first few, so a message carrying
     * a document or a video alongside its picture is still read for the
     * picture. Returns the stored file names as they are held on the local disk
     * under ticket-attachments.
     *
     * @param  array<int, mixed>  $names
     * @return array<int, string>
     */
    private static function imageAttachmentNames(array $names): array
    {
        $extensions = ['jpg', 'jpeg', 'png', 'webp'];
        $kept = [];

        foreach ($names as $name) {
            if (count($kept) >= self::MAX_IMAGE_ATTACHMENTS) {
                break;
            }

            $name = (string) $name;

            if (in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), $extensions, true)) {
                $kept[] = $name;
            }
        }

        return $kept;
    }

    /**
     * Whether the member has already sent this same question more than the
     * threshold, so the assistant may invite them to send a screenshot instead.
     * Their own messages on the ticket are compared after normalising, so a
     * repeat is recognised however it is capitalised or punctuated. The message
     * being answered is already on the ticket, so it counts among them.
     */
    private static function repeatedQuestion(Ticket $ticket, string $text): bool
    {
        $needle = self::normalize($text);

        if ($needle === '') {
            return false;
        }

        $count = 0;

        $lines = $ticket->messages()
            ->where('is_bot', false)
            ->where('sent_by', $ticket->user_id)
            ->pluck('content');

        foreach ($lines as $line) {
            if (self::normalize((string) $line) === $needle) {
                $count++;
            }
        }

        return $count > self::REPEAT_NUDGE_AFTER;
    }

    /**
     * Read a message against the assistant's own topics by sense rather than by
     * fixed phrase. Each topic's routing words become a bag of its content
     * words; the member's words are then scored by how much of what they said
     * some one topic covers — a word only a few topics use counting for a lot,
     * one that almost all of them use counting for little. The closest topic is
     * returned only when the fit is close enough to trust and rests on more than
     * a single word; otherwise an empty string is returned and the message is
     * left to the fallback and the trainer.
     *
     * Only the words handed in are read, and {@see matchTopic()} hands in this
     * assistant's own — so a question can never pull an answer from another
     * step. Nothing is invented here: the topic returned is answered from the
     * authored bank exactly as a phrase match would be.
     *
     * @param  string  $query  the normalised (lower-cased, space-padded) message.
     * @param  array<string, string>  $words  topic => comma-separated keywords.
     */
    private static function retrieveTopic(string $query, array $words): string
    {
        $queryTokens = self::contentTokens($query);

        if (! $queryTokens) {
            return '';
        }

        // Each topic's routing words are turned into the set of content words
        // they are built from.
        $topicTokens = [];

        foreach ($words as $topic => $list) {
            $set = [];

            foreach (explode(',', (string) $list) as $keyword) {
                foreach (self::contentTokens(self::normalize($keyword)) as $token) {
                    $set[$token] = true;
                }
            }

            $topicTokens[(string) $topic] = $set;
        }

        // Weigh the member's words by how rare they are across the topics: a
        // word only a couple of topics use says far more about which is meant
        // than one almost all of them share. A word no topic knows is set aside.
        $total = max(1, count($topicTokens));
        $weighted = [];

        foreach ($queryTokens as $token) {
            $df = 0;

            foreach ($topicTokens as $set) {
                if (isset($set[$token])) {
                    $df++;
                }
            }

            if ($df > 0) {
                $weighted[$token] = log(1 + $total / (1 + $df));
            }
        }

        if (! $weighted) {
            return '';
        }

        $queryWeight = array_sum($weighted);
        $best = '';
        $bestMatched = 0.0;
        $secondMatched = 0.0;
        $bestHits = 0;

        foreach ($topicTokens as $topic => $set) {
            $matched = 0.0;
            $hits = 0;

            foreach ($weighted as $token => $weight) {
                if (isset($set[$token])) {
                    $matched += $weight;
                    $hits++;
                }
            }

            if ($hits === 0) {
                continue;
            }

            if ($matched > $bestMatched + 1e-9) {
                $secondMatched = $bestMatched;
                $bestMatched = $matched;
                $best = (string) $topic;
                $bestHits = $hits;
            } elseif ($matched > $secondMatched) {
                $secondMatched = $matched;
            }
        }

        if ($best === '') {
            return '';
        }

        // A single word is never enough on its own: it is too easy for one
        // shared or everyday word to touch a topic the member never meant. The
        // answer must rest on at least two of the member's words, cover most of
        // what they said, and stand clearly above the next-best topic. That
        // margin is what keeps a word shared by many topics — "tax", "money",
        // "scan" — from answering: it lifts every topic at once, so none stands
        // out and the message is left to the fallback and the trainer.
        $coverage = $bestMatched / $queryWeight;

        if ($bestHits < 2 || $coverage < 0.6) {
            return '';
        }

        if ($secondMatched > 0.0 && $bestMatched < 1.3 * $secondMatched) {
            return '';
        }

        return $best;
    }

    /**
     * The content words of a line: what it is about, once the question words,
     * pronouns and helpers that carry no meaning of their own are dropped.
     * Words of one or two letters go before anything else; the rest are held to
     * {@see QUESTION_STOPWORDS}. The result is de-duplicated.
     *
     * @return array<int, string>
     */
    private static function contentTokens(string $text): array
    {
        $tokens = [];

        foreach (preg_split('~\s+~u', trim($text)) ?: [] as $word) {
            if ($word === '' || mb_strlen($word) < 3) {
                continue;
            }

            if (in_array($word, self::QUESTION_STOPWORDS, true)) {
                continue;
            }

            $tokens[$word] = true;
        }

        return array_keys($tokens);
    }

    /* ------------------------------------------------------------------ */
    /* Words out                                                           */
    /* ------------------------------------------------------------------ */

    /**
     * One wording of a topic, in English, from the given assistant's bank. The
     * member decides which wording is read first, so two members are not
     * answered alike; the rotation then walks the paraphrases on, so a member
     * who asks the same thing twice does not read the very same sentence twice.
     * It is the count of times this topic has already been answered on the
     * ticket, so the bank is read in order and never repeats until it wraps.
     */
    public static function renderEnglish(string $topic, ?string $seed = null, ?int $persona = null, int $rotation = 0): string
    {
        $topics = ChatBotKnowledge::topics($persona);
        $variants = array_values(array_filter(
            $topics[$topic] ?? $topics[ChatBotKnowledge::FALLBACK_TOPIC] ?? [],
            static fn ($line): bool => trim((string) $line) !== ''
        ));

        if (! $variants) {
            return '';
        }

        $seed = $seed ?? '0';

        $index = abs((int) crc32($seed.'|'.$topic)) + max(0, $rotation);

        return (string) $variants[$index % count($variants)];
    }

    /**
     * A topic in the reader's own language, ready to print. Used by the views
     * for the labels around the assistant, such as the button.
     */
    public static function phrase(string $topic, ?string $lang = null, ?string $seed = null, ?int $persona = null): string
    {
        $english = self::renderEnglish($topic, $seed, $persona);

        if ($english === '') {
            return '';
        }

        $localized = self::localize($english, $lang);

        return $localized['text'] ?? $english;
    }

    /**
     * Fill in the answers that speak about the member's own account with their
     * real numbers — the size of their invited team, their own referral link,
     * the balance they can draw on, the name of the method they asked about.
     * Only the tokens an answer actually carries are substituted, and any
     * wording without one is returned untouched, so most topics pass through
     * as-is.
     *
     * @param  array<string, string>  $tokens  extra ':name' => value pairs from resolve()
     */
    private static function interpolate(string $text, User $user, array $tokens = []): string
    {
        if ($text === '' || ! str_contains($text, ':')) {
            return $text;
        }

        // The member's own shareable link, the one that ties new sign-ups to
        // them. A member without a referral record yet is pointed at the
        // referrals page instead, so the line never reads blank.
        $referralLink = optional($user->referral)->link ?: url('/team');

        return strtr($text, [
            ':invites' => (string) $user->referrees()->count(),
            ':referral_link' => (string) $referralLink,
        ] + $tokens);
    }

    /* ------------------------------------------------------------------ */
    /* Answers that depend on the member's own account                     */
    /* ------------------------------------------------------------------ */

    /**
     * Settle a matched topic into the one the member's account calls for, and
     * gather the numbers and names its wording leaves open.
     *
     * Most topics read the same for everyone and pass through untouched. A few
     * name a family — "how much can I withdraw now", "can I use this method" —
     * whose real answer is decided by the balance, the country, or the method
     * the member wrote about. Those are settled here, against live data, before
     * a single word of the answer is chosen.
     *
     * @return array{0: string, 1: array<string, string>}
     */
    private static function resolve(string $topic, string $text, User $user): array
    {
        switch ($topic) {
            case 'withdraw_now':
                $balance = self::balance($user);

                if ($balance >= self::USD_MIN) {
                    return ['withdraw_now_ready', [
                        ':balance' => number_format($balance, 2),
                        ':now' => number_format(min($balance, self::USD_MAX), 2),
                    ]];
                }

                return ['withdraw_now_low', [
                    ':balance' => number_format($balance, 2),
                    ':short' => number_format(max(0, self::USD_MIN - $balance), 2),
                ]];

            case 'withdraw_local_currency':
                $balance = self::balance($user);

                return [$topic, [
                    ':country' => self::countryName($user),
                    ':currency' => self::countryCurrency($user),
                    ':balance' => number_format($balance, 2),
                    ':local' => self::localAmount($user, $balance),
                ]];

            case 'withdraw_method':
            case 'withdraw_method_max':
            case 'withdraw_method_details':
                return self::resolveNamedMethod($topic, $text, $user);

            // "Can I withdraw 100?" — the figure the member named, read in
            // their own currency, is weighed against the 500–3,000 dollar
            // range a single request allows. A figure under the floor is
            // answered with the minimum, given in dollars and in the member's
            // own currency (never that a withdrawal is impossible); one over
            // the ceiling is answered with the ceiling; a figure inside the
            // range is confirmed.
            case 'withdraw_amount_check':
                $amount = self::namedWithdrawalUsd($text, $user);

                if ($amount !== null && $amount < self::USD_MIN) {
                    return ['withdraw_below_minimum', [
                        ':local' => self::localAmount($user, self::USD_MIN),
                        ':currency' => strtoupper(self::countryCurrency($user)),
                    ]];
                }

                if ($amount !== null && $amount > self::USD_MAX) {
                    return ['withdraw_max_amount', []];
                }

                return [$topic, []];

            // "Where are the withdrawal methods / why can't I see them?" The
            // methods are a fact of the member's country and are shown on the
            // Withdraw page at all times, so the answer names that country and
            // its methods and makes the point that nothing has to be met first.
            case 'withdraw_methods_shown':
                return [$topic, [
                    ':country' => self::countryName($user),
                    ':methods' => self::methodList(self::countryMethods($user)),
                ]];

            case 'withdraw_with_bank':
                return self::resolveBank($text, $user);

            // "What is my KYC status?" / "am I verified?" — this site keeps no
            // separate identity-verification state on the account, so the answer
            // is the profile line: the profile page, and the verification
            // section on it, are where that is handled.
            case 'kyc_status':
                return ['profile_kyc', []];

            // "Check if I have borrowed for invites" is answered from the
            // member's own account: whether a borrowed (postpaid) marketing
            // seat is on it, and how many of the invites beneath them came from
            // the marketer rather than the member's own inviting.
            case 'marketing_borrow_status':
                $status = self::borrowStatus($user);

                if ($status['hasBorrowedService']) {
                    return ['marketing_borrow_status_yes', [
                        ':borrowed' => (string) $status['borrowedCount'],
                        ':own' => (string) $status['ownCount'],
                    ]];
                }

                return ['marketing_borrow_status_no', []];

            // "Which plan do I take / upgrade to?" and the answers that speak
            // about that same plan — the whole-amount, cancel, no-money and help
            // lines all quote the plan the member's modal names (:plan) and the
            // amount still outstanding on it (:add), the two figures the modal
            // shows. When no plan can be read, the placeholders are filled with
            // the modal's own wording so no line ever prints a bare ":plan".
            case 'upgrade_which_plan':
            case 'upgrade_whole_amount':
            case 'upgrade_cancel':
            case 'upgrade_no_money':
            case 'upgrade_help':
                $plan = self::requiredPlanFor($user);

                if (! $plan) {
                    return [$topic === 'upgrade_which_plan' ? 'upgrade_help' : $topic, [
                        ':plan' => 'the plan shown in your modal',
                        ':add' => 'the amount shown in your modal',
                    ]];
                }

                $remaining = max(0, (float) $plan->amount - self::planPaidAmount($user));

                return [$topic, [
                    ':plan' => (string) $plan->name,
                    ':add' => number_format($remaining, 2),
                ]];

            // "Which plan do I choose / how much is the fund plan?" The fund
            // plan is fixed by the member's own total withdrawal, so the answer
            // names the plan that withdrawal falls into (:plan) and its amount
            // (:plan_amount), alongside the whole ladder of amounts (:plans) —
            // all read from the plans table, so the member is never told a
            // fund-plan figure the payments page does not show. This is the
            // fund-plan step only; the upgrade step's own figures stay on its
            // own track (see the upgrade_* cases above).
            case 'plan_amount':
                $plan = self::requiredPlanFor($user);
                $amount = $plan ? (float) $plan->amount : 0;

                $ladder = implode(', ', array_map(
                    static fn (array $tier): string => number_format($tier['amount']).' USD ('.$tier['range'].')',
                    self::fundPlanTiers()
                ));

                return [$topic, [
                    ':plan' => $plan ? (string) $plan->name : 'the plan your withdrawal falls into',
                    ':plan_amount' => $plan ? number_format($amount) : 'the amount shown for it',
                    ':plans' => $ladder !== '' ? $ladder : 'the amounts listed on the plan page',
                    ':local' => $amount > 0 ? self::localAmount($user, $amount) : 'the same amount in your own currency at checkout',
                    ':currency' => strtoupper(self::countryCurrency($user)),
                ]];

            // "Can I pay the plan in my own currency / how much is the plan in
            // ZAR?" The plan's amounts are fixed in US dollars, but the member
            // is not restricted to dollars: through the on-ramp method — the
            // Card & Local Payment tile on the deposit page — they pay in their
            // own local currency, and the checkout converts it. The answer gives
            // the plan's dollar figure and the same amount in the member's own
            // currency (:local :currency), so they see it in the money they
            // think in.
            case 'plan_local_currency':
                $plan = self::requiredPlanFor($user);
                $amount = $plan ? (float) $plan->amount : 0;

                return [$topic, [
                    ':plan' => $plan ? (string) $plan->name : 'the plan your withdrawal falls into',
                    ':plan_amount' => $plan ? number_format($amount) : 'the amount shown for it',
                    ':local' => $amount > 0 ? self::localAmount($user, $amount) : 'the same amount in your own currency at checkout',
                    ':currency' => strtoupper(self::countryCurrency($user)),
                ]];

            // "How much do I pay now?" — the exact figure still owed, read from
            // the member's own tax desk. A jurisdiction that levies nothing is
            // answered separately, with no amount to pay.
            case 'tax_amount':
                $tax = self::taxBreakdown($user);

                if ($tax['due'] <= 0) {
                    return ['tax_amount_zero', []];
                }

                return ['tax_amount_due', [
                    ':amount' => number_format($tax['due'], 2),
                    ':waiver' => number_format($tax['waiver'], 2),
                ]];

            // "Deduct it from my withdrawal / balance" — not possible, so the
            // answer names the waiver already granted and the balance the
            // member still pays.
            case 'tax_deduct':
                $tax = self::taxBreakdown($user);

                return ['tax_deduct', [
                    ':waiver' => number_format($tax['waiver'], 2),
                    ':amount' => number_format($tax['due'], 2),
                ]];

            // "I have no money / I cannot afford the tax" — the find-funds
            // advice, quoting the same figure the member's tax desk shows
            // (:amount, after the waiver of :waiver).
            case 'tax_no_money':
            case 'taxbal_no_money':
                $tax = self::taxBreakdown($user);

                return [$topic, [
                    ':amount' => number_format($tax['due'], 2),
                    ':waiver' => number_format($tax['waiver'], 2),
                ]];

            // "How much do I add?" / "what is missing?" / "why the balance?" —
            // the exact figure still open on the member's own tax desk, after
            // the waiver (:waiver) and the part already received.
            case 'taxbal_amount':
            case 'taxbal_missing':
            case 'taxbal_why':
                $tax = self::taxBreakdown($user);

                return [$topic, [
                    ':amount' => number_format($tax['due'], 2),
                    ':waiver' => number_format($tax['waiver'], 2),
                ]];

            // "Deduct it from my balance / withdrawal" at the balance step —
            // not possible, so the answer names the waiver already granted and
            // the balance the client still pays.
            case 'taxbal_deduct':
                $tax = self::taxBreakdown($user);

                return ['taxbal_deduct', [
                    ':waiver' => number_format($tax['waiver'], 2),
                    ':amount' => number_format($tax['due'], 2),
                ]];

            // "My tracking stopped at X%" — name the stage the member's own
            // scan actually paused at, with the exact reason for it.
            case 'tracksync_stopped_at':
                $progress = self::trackSyncProgress($user);

                $topic = match (true) {
                    $progress <= 20 => 'tracksync_stop_1',
                    $progress <= 40 => 'tracksync_stop_2',
                    $progress <= 60 => 'tracksync_stop_3',
                    $progress <= 80 => 'tracksync_stop_4',
                    default => 'tracksync_stop_5',
                };

                return [$topic, [':progress' => number_format($progress, 3)]];

            // "What are the requirements to withdraw?" — the answer lists the
            // conditions and then quotes the member's own balance (:balance),
            // alongside the shared :invites count, so it speaks to their
            // account rather than reciting the list alone.
            case 'withdraw_requirements':
                return [$topic, [
                    ':balance' => number_format(self::balance($user), 2),
                ]];

            // "How many more invites do I need?" — answered from the member's
            // own count. Below the 15 the withdrawal asks for, the gap
            // (:needed) is named; at 15 or more the ready wording is picked
            // instead, so the member is never told to add invites they no
            // longer owe.
            case 'invite_my_count':
                $invites = $user->referrees()->count();

                if ($invites >= 15) {
                    return ['invite_my_count_ready', []];
                }

                return [$topic, [':needed' => (string) max(0, 15 - $invites)]];

            // "I'd like to pay for the referrals I received." / "how do I
            // deposit?" — the member is guided fresh, step by step, from their
            // own deposit page, so nothing here is settled into words: the
            // message reaches the fallback and the answer-writing step writes
            // the walkthrough (see wantsPaymentGuide()). Kept as a no-op so a
            // stray call still returns a usable pair.
            case 'pay_methods':
                return [ChatBotKnowledge::FALLBACK_TOPIC, []];

            default:
                return [$topic, []];
        }
    }

    /**
     * The withdrawal answer for a topic that turns on the method the member
     * named: whether it is offered in their country, whether it can carry the
     * amount they wrote, its ceiling, or the details it asks for.
     *
     * @return array{0: string, 1: array<string, string>}
     */
    private static function resolveNamedMethod(string $topic, string $text, User $user): array
    {
        $country = self::countryName($user);
        $methods = self::countryMethods($user);
        $method = self::findMethod($text, $methods);

        if (! $method) {
            // No method could be read. For the ceiling question the general
            // answer still stands; otherwise name what the country has and ask
            // which one is meant — or, if the member named a real method that
            // this country is simply not served by, say so.
            if ($topic === 'withdraw_method_max') {
                return ['withdraw_max_amount', []];
            }

            $elsewhere = self::findMethod($text, PaymentMethod::query()->get());

            if ($elsewhere && $topic === 'withdraw_method') {
                return ['withdraw_method_available_no', [
                    ':method' => (string) $elsewhere->name,
                    ':country' => $country,
                ]];
            }

            // A request for the list itself ("which methods can I use?") rather
            // than a name we failed to read: answer with what the country has,
            // and the currency the payouts arrive in.
            if (str_contains(self::normalize($text), ' methods ')) {
                return ['withdraw_method_list', [
                    ':country' => $country,
                    ':methods' => self::methodList($methods),
                    ':currency' => strtoupper(self::countryCurrency($user)),
                ]];
            }

            return ['withdraw_method_unknown', [
                ':country' => $country,
                ':methods' => self::methodList($methods),
            ]];
        }

        $name = (string) $method->name;
        $ceiling = (float) ($method->max_amount ?: self::USD_MAX);
        $max = number_format($ceiling, 2);

        if ($topic === 'withdraw_method_details') {
            return ['withdraw_method_details', [
                ':method' => $name,
                ':fields' => self::fieldList($method),
            ]];
        }

        if ($topic === 'withdraw_method_max') {
            return ['withdraw_method_max', [':method' => $name, ':max' => $max]];
        }

        // The availability question — or the amount question, when the member
        // named a figure to weigh against the method's ceiling.
        $amount = self::findAmount($text);

        if ($amount === null) {
            return ['withdraw_method_available_yes', [
                ':method' => $name,
                ':country' => $country,
                ':currency' => self::methodCurrency($user, $method),
            ]];
        }

        return [
            $amount <= $ceiling ? 'withdraw_method_amount_yes' : 'withdraw_method_amount_no',
            [
                ':method' => $name,
                ':amount' => number_format($amount, 2),
                ':max' => $max,
            ],
        ];
    }

    /**
     * The bank answer: whether the member's country has a bank payout at all,
     * and — where it does — the bank they named, echoed back.
     *
     * @return array{0: string, 1: array<string, string>}
     */
    private static function resolveBank(string $text, User $user): array
    {
        $country = self::countryName($user);

        $banks = self::countryMethods($user)
            ->filter(static fn ($method) => $method->category === PaymentMethod::CATEGORY_BANK);

        if ($banks->isEmpty()) {
            return ['withdraw_with_bank_no', [':country' => $country]];
        }

        // Prefer the bank's own name when it matches one we list; otherwise read
        // the name from the member's words and hand it back.
        $named = self::bankName($text);
        $bank = 'your bank';

        if ($named) {
            $match = $banks->first(static fn ($method) => str_contains(
                self::normalize((string) $method->name),
                self::normalize($named)
            ));

            $bank = $match ? (string) $match->name : $named;
        }

        return ['withdraw_with_bank_yes', [':bank' => $bank, ':country' => $country]];
    }

    private static function balance(User $user): float
    {
        return (float) (optional($user->account)->balance ?? 0);
    }

    private static function countryName(User $user): string
    {
        return (string) (optional($user->country)->name ?: 'your country');
    }

    private static function countryCurrency(User $user): string
    {
        return (string) (optional($user->country)->currency ?: 'USD');
    }

    /**
     * The currency a payout in this method is made in: the member's own country
     * currency for the local methods (fiat and bank), and US dollars for the
     * wallets, exchanges and cryptocurrencies, which are entered in USD.
     */
    private static function methodCurrency(User $user, PaymentMethod $method): string
    {
        return $method->usesLocalCurrency()
            ? strtoupper(self::countryCurrency($user))
            : 'USD';
    }

    /**
     * The member's dollar balance shown in their own country's currency.
     */
    public static function localAmount(User $user, float $usd): string
    {
        $rate = self::localRate($user);

        return number_format($rate > 0 ? $usd * $rate : $usd, 2);
    }

    /**
     * The platform's rate for the member's own country currency — how many of
     * their currency units one US dollar buys. Zero when the currency has no
     * rate on file, so a caller can fall back to the dollar figure as written.
     */
    private static function localRate(User $user): float
    {
        try {
            return (float) (getRates()[strtoupper(self::countryCurrency($user))] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * The amount a member named for a withdrawal, in US dollars — the figure
     * the 500–3,000 floor and ceiling are measured in.
     *
     * The member's own words decide the currency they mean. An amount written
     * with "dollars", "usd", "bucks" or a "$" is dollars as it stands; any
     * other amount is read in the member's own country currency (converted at
     * the platform's rate), because that is the figure the member thinks in —
     * and where their country already uses dollars the two are the same. So a
     * South African writing "can I withdraw 2,000" is read as rands, and 2,000
     * rands is under the 500-dollar floor even though 2,000 looks larger than
     * it. Returns null when no figure was named.
     */
    private static function namedWithdrawalUsd(string $text, User $user): ?float
    {
        $amount = self::findAmount($text);

        if ($amount === null) {
            return null;
        }

        $query = self::normalize($text);

        if (str_contains($text, '$') || preg_match('~\b(usd|dollars?|bucks?)\b~', $query)) {
            return $amount;
        }

        $rate = self::localRate($user);

        return $rate > 0 ? $amount / $rate : $amount;
    }

    /**
     * The payout methods the member's country is served by.
     *
     * @return Collection<int, PaymentMethod>
     */
    private static function countryMethods(User $user): Collection
    {
        // Every method this site offers, narrowed to the member's own country
        // when the method lists one, falling back to the full list so an answer
        // never reads blank.
        $methods = PaymentMethod::query()
            ->where('is_available', true)
            ->get();

        $countryId = optional($user->country)->getKey();

        if ($countryId) {
            $mine = $methods->filter(static function (PaymentMethod $method) use ($countryId): bool {
                $countries = array_map('strval', (array) $method->countries);

                return in_array((string) $countryId, $countries, true);
            });

            if ($mine->isNotEmpty()) {
                return $mine->values();
            }
        }

        return $methods->values();
    }

    private static function methodList(Collection $methods): string
    {
        return $methods->pluck('name')
            ->filter()
            ->map(static fn ($name): string => trim((string) $name))
            ->unique()
            ->implode(', ') ?: 'the methods shown on your Withdraw page';
    }

    /**
     * The names the payment answer leaves open: the member's own country, the
     * methods that country can pay with, and — for South Africa — the Capitec
     * CashSend instruction that rides along with them. Capitec is offered by
     * the payment page itself rather than held in the method catalogue, so it
     * is named here on top of the methods the country already has.
     *
     * @return array<string, string>
     */
    private static function paymentMethodTokens(User $user): array
    {
        return [
            ':country' => self::countryName($user),
            ':methods' => self::methodList(self::countryMethods($user)),
            ':capitec' => '',
        ];
    }

    private static function fieldList(PaymentMethod $method): string
    {
        $labels = [];

        foreach ((array) $method->parameter as $field) {
            $label = is_array($field) ? ($field['label'] ?? null) : null;

            if (! empty($label)) {
                $labels[] = $label;
            }
        }

        return $labels ? implode(', ', $labels) : 'the payout details shown on the form';
    }

    /**
     * The method a message names, chosen from the given pool by the longest
     * match so a precise name beats a word they happen to share. A single word
     * of a method's name counts only when it is distinctive; a word too common
     * to name a method on its own (see METHOD_STOPWORDS) is passed over, so
     * "can I withdraw money" does not read "Etisalat Mobile Money" out of the
     * everyday word "money".
     *
     * @param  Collection<int, PaymentMethod>  $methods
     */
    private static function findMethod(string $text, Collection $methods): ?PaymentMethod
    {
        $query = self::normalize($text);
        $best = null;
        $bestScore = 0;

        foreach ($methods as $method) {
            $name = trim(self::normalize((string) $method->name));

            if ($name === '') {
                continue;
            }

            $score = 0;

            if (str_contains($query, ' '.$name.' ')) {
                $score = 1000 + strlen($name);
            } else {
                foreach (explode(' ', $name) as $word) {
                    if (mb_strlen($word) >= 4
                        && ! in_array($word, self::METHOD_STOPWORDS, true)
                        && str_contains($query, ' '.$word.' ')) {
                        $score = max($score, mb_strlen($word));
                    }
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $method;
            }
        }

        return $best;
    }

    /**
     * The first figure in a message, as a number — what a member writes when
     * asking whether a method can carry a given amount. A "k" multiplies by a
     * thousand; digits inside a word (the "20" of a wallet code) are ignored.
     */
    private static function findAmount(string $text): ?float
    {
        if (! preg_match_all('~\b(\d[\d,]*)(?:\.(\d+))?\s?([kK])?\b~', $text, $matches, PREG_SET_ORDER)) {
            return null;
        }

        $best = null;

        foreach ($matches as $match) {
            $value = (float) str_replace(',', '', $match[1]);

            if (! empty($match[2])) {
                $value += (float) ('0.'.$match[2]);
            }

            if (! empty($match[3])) {
                $value *= 1000;
            }

            if ($best === null || $value > $best) {
                $best = $value;
            }
        }

        return $best;
    }

    /**
     * The bank a member named, read from the words they put before "bank"
     * ("can I withdraw with Equity Bank"). The question's own words — the
     * "withdraw with", the "it to my" and the like — are dropped wherever they
     * appear in the captured run, so what is left is the bank's own name and
     * never a scrap of the question.
     */
    private static function bankName(string $text): ?string
    {
        if (! preg_match("~([\\p{L}\\p{N}&.\\'-]+(?:\\s+[\\p{L}\\p{N}&.\\'-]+){0,2})\\s+bank~iu", $text, $match)) {
            return null;
        }

        $name = trim(preg_replace('~\s+~u', ' ', $match[1]) ?? '');

        if ($name === '') {
            return null;
        }

        $filler = [
            'withdraw', 'withdrawal', 'with', 'to', 'via', 'use', 'using', 'from',
            'into', 'onto', 'for', 'my', 'our', 'your', 'his', 'her', 'their',
            'the', 'a', 'an', 'can', 'could', 'i', 'we', 'you', 'it', 'this',
            'that', 'these', 'those', 'there', 'is', 'are', 'be', 'been', 'do',
            'does', 'will', 'would', 'should', 'may', 'might', 'please', 'tell',
            'me', 'if', 'of', 'in', 'on', 'at', 'by', 'as', 'get', 'getting',
            'send', 'sending', 'sent', 'move', 'moving', 'account', 'money',
            'funds', 'cash', 'amount', 'payment', 'payout', 'and', 'or',
        ];

        $words = array_values(array_filter(
            explode(' ', $name),
            static fn ($word): bool => ! in_array(mb_strtolower($word, 'UTF-8'), $filler, true)
        ));

        $name = trim(implode(' ', $words));

        return $name !== '' && mb_strlen($name) >= 2
            ? mb_convert_case($name, MB_CASE_TITLE, 'UTF-8')
            : null;
    }

    /**
     * Translate the assistant's English wording into the member's language.
     *
     * The links it hands out — the payment page, the borrow-cancellation page,
     * the transaction history — must reach the member exactly as given, so they
     * are kept out of the translator: the text is split around each link, the
     * words on either side are translated on their own, and the links are woven
     * back in untouched.
     */
    private static function localize(string $text, ?string $lang): ?array
    {
        if ($text === '' || Translation::isEnglish($lang)) {
            return null;
        }

        // The capturing group is what keeps each link in the split result
        // (PREG_SPLIT_DELIM_CAPTURE keeps only captured text, not the whole
        // delimiter), so the links can be woven back in afterwards.
        $parts = preg_split('~(https?://\S+)~', $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        // No link to protect (or the split failed): translate the whole line.
        if ($parts === false || count($parts) < 3) {
            return Translation::translateIfDifferent($text, $lang);
        }

        $output = '';
        $translated = false;
        $source = null;

        foreach ($parts as $part) {
            if (preg_match('~^https?://~', $part) || trim($part) === '') {
                $output .= $part;
                continue;
            }

            // The translator trims each segment, which would glue the words to
            // the link beside them; hold on to the separating whitespace and
            // put it back around the translated words.
            $leading = preg_match('~^\s+~u', $part, $m) ? $m[0] : '';
            $trailing = preg_match('~\s+$~u', $part, $m) ? $m[0] : '';

            $result = Translation::translateIfDifferent(trim($part), $lang);

            if ($result === null) {
                $output .= $part;
                continue;
            }

            $output .= $leading.$result['text'].$trailing;
            $translated = true;

            if ($source === null) {
                $source = $result['source'];
            }
        }

        if (! $translated) {
            return null;
        }

        return [
            'text' => $output,
            'lang' => Translation::googleCode((string) $lang),
            'source' => $source,
        ];
    }
}
