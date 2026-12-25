<?php

namespace App\Jobs;

use App\Models\BotLearnedTopic;
use App\Models\Ticket;
use App\Support\ChatBot;
use App\Support\FallbackAnswerer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Write the answer to a question the assistant had no topic for, on the site
 * chat, and post it as the second message after the "looking it up" line. Runs
 * on the queue so the member's own request is never held up.
 */
class AnswerFallback implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * How many times the engine is asked for the same question before it is
     * left for a person. The first ask is an attempt of its own, so a value of
     * three means the engine is asked twice more after the first miss — enough
     * to ride out a slow free model or a brief rate limit without holding the
     * member up for long.
     */
    public const MAX_ATTEMPTS = 3;

    /**
     * Seconds to wait before the next attempt, multiplied by the attempt number
     * already made: the second ask follows after this many seconds, the third
     * after twice it.
     */
    public const RETRY_SECONDS = 15;

    public function __construct(
        public int $ticketId,
        public string $question,
        public int $persona,
        public ?string $lang = null,
        public string $context = '',
        public array $images = [],
        public bool $offerShot = false,
        public bool $guide = false,
        public ?string $knowledge = null,
        public bool $offerHuman = false,
        public int $attempt = 1,
    ) {
        //
    }

    public function handle(): void
    {
        $ticket = Ticket::find($this->ticketId);

        if (! $ticket || ! $ticket->user) {
            return;
        }

        $context = trim($this->context);

        // A topic already on record for this very question — the member asked
        // twice before the first answer landed, or the words the second time
        // did not match the routing words. Rather than write it all over again,
        // use what was written and say it, so the member is answered instead of
        // being left with only the "looking it up" line. A follow-up has no
        // record of its own, so this only concerns a question that stands alone.
        // An attached image is read afresh each time, so a message carrying one
        // is never answered from a topic already on record.
        //
        // A payment question is answered fresh each time: its walkthrough turns
        // on what the member's own screen shows, so a line written for it before
        // is never reused.
        //
        // Suspended while the assistant's own answers are paused: a topic
        // already on record is not spoken (see ChatBot::SPEAK_LEARNED_TOPICS).
        if (ChatBot::SPEAK_LEARNED_TOPICS && ! $this->guide && $context === '' && $this->images === []) {
            $existing = BotLearnedTopic::query()
                ->whereIn('status', ['approved', 'pending'])
                ->where(function ($q) {
                    $q->whereNull('persona')->orWhere('persona', $this->persona);
                })
                ->where('sample_question', $this->question)
                ->orderByRaw("(status = 'approved') DESC")
                ->first();

            if ($existing) {
                self::sayExisting($ticket, $existing, $this->persona, $this->offerShot);

                return;
            }
        }

        try {
            $result = FallbackAnswerer::generate(
                $this->question,
                $this->persona,
                $this->lang,
                $context !== '' ? $context : null,
                $this->images,
                $this->guide,
                '',
                $ticket->user,
                $this->knowledge,
            );

            if (! $result) {
                // Nothing trustworthy could be written this time — the free
                // model was slow, the backstop was rate-limited, the reply
                // broke a rule. Ask again a short while later rather than
                // leaving the member with only the "looking it up" line: the
                // question is only left for a person once the attempts run out.
                $this->retry();

                return;
            }

            $answers = array_values(array_filter(
                (array) $result['answers'],
                static fn ($line): bool => trim((string) $line) !== ''
            ));

            if (! $answers) {
                return;
            }

            $seed = $ticket->user->id.'|'.$this->persona;

            // A payment walkthrough is the member's own: it is written from
            // their payment methods and the screenshots they send, so it is
            // spoken fresh and kept to nothing. Writing it down would put words
            // on the desk that were true for one member's screen and wrong for
            // the next.
            if ($this->guide) {
                $english = (string) $answers[abs((int) crc32($seed.'|'.$result['topic'])) % count($answers)];

                $english = self::withShotOffer($english, $seed, $this->persona, $this->offerShot);

                // The walkthrough carries one fixed topic so the ticket can see
                // it is mid-guide: the next screenshot the member sends is then
                // read as the next step of this same walkthrough rather than as
                // a fresh question (see ChatBot::midPaymentGuide()).
                ChatBot::postAnswer($ticket, ChatBot::PAYMENT_GUIDE_TOPIC, $english);

                return;
            }

            // A follow-up answered from the thread it belongs to is not kept:
            // it is not a question in its own right, so writing it down would
            // teach the assistant to answer the fragment on its own. Speak the
            // answer, and keep nothing.
            if ($context !== '') {
                $topic = (string) $result['topic'];
                $english = (string) $answers[abs((int) crc32($seed.'|'.$topic)) % count($answers)];

                // An answer that names an account step ahead belongs to a
                // member who has reached it, so it is never spoken to a member
                // who has not; the member is told nothing like it can be seen
                // on their account instead.
                if (ChatBot::answerNamesFutureStep($english, $this->persona)) {
                    self::sayUnseen($ticket, $this->persona);

                    return;
                }

                $english = self::withShotOffer($english, $seed, $this->persona, $this->offerShot);

                ChatBot::postAnswer($ticket, $topic, $english);

                return;
            }

            // An answer read from the member's own screenshot is theirs alone:
            // it is not kept as a topic, because the words would then be spoken
            // to every other member, for whom the picture never existed. Speak
            // it, and keep nothing.
            if ($this->images !== []) {
                $topic = (string) $result['topic'];
                $english = (string) $answers[abs((int) crc32($seed.'|'.$topic)) % count($answers)];

                if (ChatBot::answerNamesFutureStep($english, $this->persona)) {
                    self::sayUnseen($ticket, $this->persona);

                    return;
                }

                $english = self::withShotOffer($english, $seed, $this->persona, $this->offerShot);

                ChatBot::postAnswer($ticket, $topic, $english);

                return;
            }

            // Nothing is written down for now: the desk reads the answers as
            // they are spoken and keeps the good ones by hand, so a fallback
            // answer is spoken fresh and kept to nothing. Speak one paraphrase,
            // chosen the same way the assistant chooses its own, so the member
            // gets a real answer in place of the fallback. An answer that names
            // an account step ahead belongs to a member who has reached it, so
            // it is not said: the member is told nothing like it can be seen on
            // their account.
            $topic = (string) $result['topic'];
            $english = (string) $answers[abs((int) crc32($seed.'|'.$topic)) % count($answers)];

            if (ChatBot::answerNamesFutureStep($english, $this->persona)) {
                self::sayUnseen($ticket, $this->persona);

                return;
            }

            $english = self::withShotOffer($english, $seed, $this->persona, $this->offerShot);
            $english = self::withHumanOffer($english, $seed, $this->persona, $this->offerHuman);

            ChatBot::postAnswer($ticket, $topic, $english, $this->offerHuman);
        } catch (\Throwable $e) {
            Log::warning('Fallback answer job failed: '.$e->getMessage());
        }
    }

    /**
     * Ask the engine for the same question again, a short while later. The
     * "looking it up" line is already on the thread, so only the answer is
     * still owed and the retry writes it exactly as the first attempt would
     * have. Once the attempts are spent the question is left unanswered: the
     * live hand-off that follows the "looking it up" line takes it from there.
     */
    private function retry(): void
    {
        if ($this->attempt >= self::MAX_ATTEMPTS) {
            return;
        }

        self::dispatch(
            $this->ticketId,
            $this->question,
            $this->persona,
            $this->lang,
            $this->context,
            $this->images,
            $this->offerShot,
            $this->guide,
            $this->knowledge,
            $this->offerHuman,
            $this->attempt + 1,
        )->onQueue('support')->delay(now()->addSeconds(self::RETRY_SECONDS * $this->attempt));
    }

    /**
     * Say an answer already on record for this question instead of writing a
     * new one. The paraphrase is chosen the same way the assistant chooses its
     * own.
     */
    private static function sayExisting(Ticket $ticket, BotLearnedTopic $topic, int $persona, bool $offerShot = false): void
    {
        try {
            $answers = array_values(array_filter(
                (array) $topic->answers,
                static fn ($line): bool => trim((string) $line) !== ''
            ));

            if (! $answers) {
                return;
            }

            $seed = $ticket->user->id.'|'.$topic->persona;
            $english = (string) $answers[abs((int) crc32($seed.'|'.$topic->topic)) % count($answers)];

            // An answer that names an account step ahead belongs to a member
            // who has reached it; it is never spoken to a member who has not, so
            // the member is told nothing like it can be seen on their account
            // instead.
            if (ChatBot::answerNamesFutureStep($english, $persona)) {
                self::sayUnseen($ticket, $persona);

                return;
            }

            $english = self::withShotOffer($english, $seed, $persona, $offerShot);

            ChatBot::postAnswer($ticket, $topic->topic, $english);
        } catch (\Throwable $e) {
            Log::warning('Fallback existing answer failed: '.$e->getMessage());
        }
    }

    /**
     * Add the invitation to send a screenshot to an answer, when the member has
     * asked the same thing more than a few times with nothing settling it. The
     * offer is one of the assistant's own lines, so the member reads it in their
     * own language along with the answer it is joined to.
     */
    private static function withShotOffer(string $english, string $seed, int $persona, bool $offerShot): string
    {
        if (! $offerShot) {
            return $english;
        }

        $offer = trim(ChatBot::renderEnglish('screenshot_offer', $seed, $persona));

        if ($offer === '') {
            return $english;
        }

        return rtrim($english)."\n\n".$offer;
    }

    /**
     * Add the invitation to speak to a person to a written answer, when the
     * assistant has spoken enough times that the human button is due. The offer
     * is one of the assistant's own lines, so the member reads it in their own
     * language along with the answer it is joined to — and the message carries
     * the flag that shows the button.
     */
    private static function withHumanOffer(string $english, string $seed, int $persona, bool $offerHuman): string
    {
        if (! $offerHuman) {
            return $english;
        }

        $offer = trim(ChatBot::renderEnglish('human_offer', $seed, $persona));

        if ($offer === '') {
            return $english;
        }

        return rtrim($english)."\n\n".$offer;
    }

    /**
     * Tell the member that nothing like the matter in hand can be seen on the
     * account, used when every answer for it belonged to a step they have not
     * reached.
     */
    private static function sayUnseen(Ticket $ticket, int $persona): void
    {
        try {
            $seed = $ticket->user->id.'|'.$persona;
            $english = ChatBot::unseenLine($seed);

            ChatBot::postAnswer($ticket, 'beyond_step', $english);
        } catch (\Throwable $e) {
            Log::warning('Fallback unseen line failed: '.$e->getMessage());
        }
    }
}
