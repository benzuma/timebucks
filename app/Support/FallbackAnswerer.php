<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Write an answer to a question the assistant had no topic for, and shape it
 * into a new topic the desk can review and fold back in.
 *
 * The wording rules are enforced here rather than trusted to the model: any
 * link the answer names must stay on the site's own domain, and the answer is
 * only ever offered for review — never spoken to a member until a person
 * approves it.
 *
 * Any OpenAI-compatible endpoint works; the base URL, key and model come from
 * services.llm. With no key the whole feature is off and this returns null,
 * leaving the assistant exactly as it was.
 */
class FallbackAnswerer
{
    /**
     * The only links an answer may carry. A link the model invents is dropped
     * with the whole answer, so a member is never sent to a page that is not
     * ours. Every page link stays on timebucksad.com; the two care desks are the
     * one exception, listed only as ways to reach a person.
     *
     * @var array<string, string>
     */
    public const LINKS = [
        'the home / watch page' => 'https://timebucksad.com',
        'making a withdrawal' => 'https://timebucksad.com/withdraw',
        'your team / referrals' => 'https://timebucksad.com/friends',
        'choosing a withdrawal plan or membership' => 'https://timebucksad.com/withdraw-membership',
        'the tax desk' => 'https://timebucksad.com/invoice',
        'tracking a withdrawal' => 'https://timebucksad.com/withdrawal-tracking',
        'card withdrawal' => 'https://timebucksad.com/credit-card-withdrawal',
        'the chatroom' => 'https://timebucksad.com/chatroom',
        'MultiHelp' => 'https://timebucksad.com/multihelp-center',
        'support tickets' => 'https://timebucksad.com/support/tickets',
        'your profile / verification' => 'https://timebucksad.com/profile',
        'registering an account' => 'https://timebucksad.com/register',
        'the Telegram care desk' => 'https://T.me/ethancranches',
        'Messenger support' => 'https://m.me/61584112195152',
    ];

    /**
     * The site's own domain. Any link an answer carries must sit on it, so a
     * member is never sent to a page that is not ours.
     */
    private const SITE_DOMAIN = 'timebucksad.com';

    /**
     * The most images from one message handed to the model. A message may carry
     * up to ten files, and sending them all would make the request slow and
     * costly; the first two are read, which is what a screenshot question needs.
     */
    private const MAX_IMAGES = 2;

    /** Whether a key is configured. With none, the assistant is untouched. */
    public static function enabled(): bool
    {
        return trim((string) config('services.llm.key')) !== '';
    }

    /**
     * Write a topic for a member's question. Returns
     * ['topic' => string, 'routing_words' => array<int, string>,
     *  'answers' => array<int, string>] or null when it cannot be trusted.
     *
     * When $context carries the lines the question follows — the earlier
     * messages in the same chat — the question is read as a follow-up: the
     * answer is written for the subject those lines are about, so a member who
     * writes "and the fees?" without naming the matter again is still answered.
     *
     * When $images carries the member's own attached screenshots (file names on
     * the public disk), the ones that are JPG/PNG/WEBP are handed to the model
     * as images alongside the question, so the answer can be written from what
     * they actually show. A vision-capable model is used for those; without one
     * the images are left out and the answer is written from the words alone.
     * A screenshot sent with no words at all is a question in its own right —
     * the picture is read for the matter it raises.
     *
     * When $guide is set the question is about putting money in, and the answer
     * is then written as a short step-by-step walkthrough. $guideFacts may carry
     * any page-specific facts; it is accepted here but not required.
     *
     * When $knowledge carries the approved line the assistant already holds for
     * a question that did match a topic, the answer is written as a fresh
     * rewording of that line: the same facts, figures and links, told in new
     * words, rather than the stored line spoken as it stands.
     *
     * @param  array<int, string>  $images  attachment file names, images only
     * @param  User|null  $user  the member, for figures given in their own language
     * @param  string|null  $knowledge  the approved line to reword, when the question matched a topic
     * @return array{topic: string, routing_words: array<int, string>, answers: array<int, string>}|null
     */
    public static function generate(string $question, int $persona, ?string $lang = null, ?string $context = null, array $images = [], bool $guide = false, string $guideFacts = '', ?User $user = null, ?string $knowledge = null): ?array
    {
        if (! self::enabled()) {
            return null;
        }

        $question = trim($question);

        // The member's own screenshots, read from disk and carried to the model
        // as images. Only JPG/PNG/WEBP are read; anything else on the message —
        // a PDF, a video — is left for a person to look at.
        $imageParts = self::imageParts($images);

        // A message with no words is still a question when a picture came with
        // it: a screenshot sent on its own is read for what it shows. An empty
        // message with nothing attached is not a question at all.
        if ($question === '' && $imageParts === []) {
            return null;
        }

        $userContent = self::userPrompt($question, $persona, $lang, $context);

        if ($imageParts) {
            $userContent = array_merge(
                [['type' => 'text', 'text' => $userContent]],
                $imageParts,
            );
        }

        $messages = [
            ['role' => 'system', 'content' => self::systemPrompt($persona, $guide, $guideFacts, $user, $knowledge)],
            ['role' => 'user', 'content' => $userContent],
        ];

        // Walk the model list in priority order: the first that answers wins.
        // The list is a free model first, with a paid one behind it, so an
        // answer still comes back when the free model is busy or rate-limited.
        // When the member attached an image, the vision models are walked
        // instead, as only they can read it.
        foreach (self::models($imageParts !== []) as $model) {
            $result = self::attempt($model, $messages, $persona);

            if ($result !== null) {
                return $result;
            }
        }

        return null;
    }

    /**
     * One request to one model. Returns the validated topic, or null when this
     * model could not answer (transport error, non-2xx — a rate-limited free
     * model answers 429 — empty or unparsable reply, or a reply that breaks a
     * rule), so the caller moves on to the next model.
     *
     * @param  array<int, array{role: string, content: string|array<int, array<string, mixed>>}>  $messages
     */
    private static function attempt(string $model, array $messages, int $persona): ?array
    {
        $payload = [
            'model' => $model,
            'temperature' => 0.2,
            'messages' => $messages,
        ];

        try {
            $response = Http::withToken((string) config('services.llm.key'))
                ->timeout((int) config('services.llm.timeout', 30))
                ->acceptJson()
                ->post(rtrim((string) config('services.llm.base_url'), '/').'/chat/completions', $payload);
        } catch (\Throwable $e) {
            Log::warning('Fallback generation request failed ('.$model.'): '.$e->getMessage());

            return null;
        }

        if (! $response->successful()) {
            Log::warning('Fallback generation HTTP '.$response->status().' ('.$model.'): '.Str::limit($response->body(), 300));

            return null;
        }

        $content = (string) data_get($response->json(), 'choices.0.message.content', '');

        if ($content === '') {
            return null;
        }

        $data = self::decode($content);

        if ($data === null) {
            return null;
        }

        return self::validate($data, $persona);
    }

    /**
     * The models to try, in priority order, from services.llm. A comma-separated
     * LLM_MODELS wins; failing that the single LLM_MODEL; failing that a free
     * model. Entries are tried in the order written.
     *
     * When $vision is set the member attached an image that must be read, so the
     * configured vision models are returned instead. With none configured the
     * plain list stands, best effort: a text-only model will answer from the
     * words and ignore the image, which is recorded so the gap is visible.
     *
     * @return array<int, string>
     */
    private static function models(bool $vision = false): array
    {
        if ($vision) {
            $list = array_values(array_filter(array_map(
                'trim',
                explode(',', (string) config('services.llm.vision'))
            )));

            if ($list) {
                return $list;
            }

            Log::warning('Fallback vision: no LLM_VISION_MODEL configured; attached image will not be read.');
        }

        $raw = trim((string) config('services.llm.models'));

        if ($raw === '') {
            $raw = trim((string) config('services.llm.model'));
        }

        $list = array_values(array_filter(array_map('trim', explode(',', $raw))));

        return $list ?: ['openrouter/free'];
    }

    /**
     * The member's attached images, read from the public disk (files are stored
     * by bare filename) and shaped as content parts the chat endpoint accepts:
     * only JPG/JPEG/PNG/WEBP, and no more than {@see self::MAX_IMAGES} of them,
     * so a message carrying several files stays a size the model will take. A
     * file that cannot be read is skipped rather than failing the whole answer.
     *
     * @param  array<int, string>  $names  attachment file names
     * @return array<int, array{type: string, image_url: array{url: string}}>
     */
    private static function imageParts(array $names): array
    {
        $mimes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
        ];

        $parts = [];

        foreach ($names as $name) {
            if (count($parts) >= self::MAX_IMAGES) {
                break;
            }

            $mime = $mimes[strtolower(pathinfo((string) $name, PATHINFO_EXTENSION))] ?? null;

            if ($mime === null) {
                continue;
            }

            try {
                $bytes = Storage::disk('public')->get((string) $name);
            } catch (\Throwable $e) {
                Log::warning('Fallback image read failed ('.$name.'): '.$e->getMessage());

                continue;
            }

            if (! is_string($bytes) || $bytes === '') {
                continue;
            }

            $parts[] = [
                'type' => 'image_url',
                'image_url' => ['url' => 'data:'.$mime.';base64,'.base64_encode($bytes)],
            ];
        }

        return $parts;
    }

    /**
     * The standing rules, restated for the model, plus the links it may use.
     *
     * The assistant is the site's own support helper for TimeBucks
     * (timebucksad.com). It is told the site's real rules so it never invents a
     * figure or a policy, and it is told to write in the member's own language
     * and to keep every link it cites on timebucksad.com.
     *
     * When $knowledge carries the approved bank line for a matched question, it
     * is handed over as the substance of the answer and the model is told to
     * write a fresh, natural rewording of it — the same facts, figures and
     * links, in new words — rather than recite it.
     */
    private static function systemPrompt(int $persona, bool $guide = false, string $guideFacts = '', ?User $user = null, ?string $knowledge = null): string
    {
        $links = '';
        foreach (self::LINKS as $what => $url) {
            $links .= '- '.$what.' -> '.$url."\n";
        }

        // The knowledge block, given when the member's question did match a topic
        // the assistant already holds a line for: the approved line is handed
        // over as the substance of the answer, and the model rewords it rather
        // than reciting it, keeping every fact, figure and link it carries.
        $knowledgeBlock = '';
        if ($knowledge !== null && trim($knowledge) !== '') {
            $knowledgeBlock = "\nThe desk's approved answer for this question is given below. It is the source of truth: write it afresh in your own natural words, keeping every fact, figure and link exactly as it is stated. Do not add, drop or change any detail, and never contradict it:\n".trim($knowledge)."\n";
        }

        // A short walkthrough when the question is about putting money in.
        $guideBlock = '';
        if ($guide) {
            $guideBlock = "\nThe member is putting money in — a deposit or a payment they have to make. Point them at the right page for their own country (from the links below) and walk them one step at a time from the screen in front of them: name the one next control to tap, then ask them to send a screenshot of the next screen. Never tell them to stop or that the payment cannot be made.\n";
        }

        // The opening line says what the member's message is: a question with no
        // topic is answered afresh, a question the assistant already holds a
        // line for is answered by rewording that line.
        $intro = $knowledgeBlock === ''
            ? "The member's message could not be matched to anything the support assistant already holds. Write the answer it should give, following every rule below."
            : "The member's message matches a subject the support assistant already has an approved answer for, given below. Write that answer afresh, in new words, following every rule below.";

        // What the member is told about the withdrawal turns on which assistant
        // is speaking. Before a withdrawal the conditions are the member's own —
        // a 750 USD balance and 10 comments — and inviting is never one of them,
        // nor is there any watch-time figure; the later processing steps are not
        // on the account at all. Once a withdrawal exists, the disbursement
        // schedule applies, stage by stage and in order.
        if ($persona >= ChatBot::AFTER_WITHDRAWAL) {
            $withdrawalRules = <<<RULES
- Withdrawing: a withdrawal stays open and is processed in the order of the disbursement schedule — the invites and marketing, then the classes and categorization, then the tracking scan, then the tax desk, then the help desk — and it takes up to 48 to 72 hours. The member follows each stage on their disbursement page (see the links below).
- Invites and marketing: at the invites step the disbursement waits on 15 invited friends whose watching together totals 1,500 minutes. The member invites with their own referral link on their team page, or hires one of the site's marketers to bring the invites in. A marketer's fee is that step's own fee, never a deposit toward the withdrawal — a deposit is never required to withdraw.
- Classes and categorization: an account that is uncategorized, or placed in a class that cannot carry its total withdrawal, is not disbursed until the right class is taken and any difference toward it is added.
- Tax: a 4% tax applies to the withdrawal total and is paid by the member at the tax desk; it is never deducted from the withdrawal or the balance.
- Tracking, MultiHelp, refunds and how to reach support: answer these from the links listed below.
RULES;
        } else {
            $withdrawalRules = <<<RULES
- Withdrawing: the Withdraw option is on the account, and what enables a withdrawal is the member's own two conditions — a balance of at least 750 US dollars and at least 10 comments on different videos. There is no watch-time figure in it. Inviting is NOT a requirement, and the member is told so plainly; the withdrawal opens before any invites. Say only these two conditions.
- Payout methods: which methods a member can withdraw with depends on their country, and they are shown on the Withdraw page; a named method, its limit, and a figure the member names for a withdrawal are all answered from the member's own country and account (see the bank). A withdrawal request runs from 750 to 3,000 US dollars.
- If the member asks about taxes, classes or categorization, tracking, MultiHelp, refunds, or an invite requirement, say only that there is no such requirement on their account, and then restate the two conditions. Never say that anything of the sort comes later, once a withdrawal is being processed, or at a later step, and never tell the member they will be required to do or pay anything in the future — promise nothing about what is ahead.
RULES;
        }

        // Where the member stands on the disbursement schedule. The steps run
        // in order and the furthest reached wins (see ChatBot::for()), so a
        // member past a step must not hear of it again: the model is told the
        // one step they are on, and that every step before it is already
        // settled, so it never asks them to pay or settle a fee, an invite or a
        // requirement that belongs to a step they have already left behind.
        $stepBlock = '';
        if ($persona >= ChatBot::AFTER_WITHDRAWAL) {
            $stepBlock = "\nWhere the member stands: they are on ".self::currentStep($persona)." Every step before this one is already settled on their account — never speak of an earlier step's fee, invite or requirement as something the member still owes, has paid, or must now settle, and never ask them for it. When the member asks about a fee, a payment, a condition, or anything owed on the withdrawal, answer from the step they are on: name that step and what it needs, with its page and link. Of any step still ahead say only that it cannot be seen on their account yet.\n";
        }

        return <<<PROMPT
You are the support assistant for TimeBucks (timebucksad.com), the site's own helper in this support chat.

{$intro}

What you may answer about — the site's real rules (never invent any figure, fee or policy beyond these):
- Earning: a member is paid 0.75 US dollars for every minute of paid video they genuinely watch. Watching counts while the video is actually playing and in view; a paused, buffering or background video earns nothing.
{$withdrawalRules}
- Card withdrawal, payment methods (offered by the member's own country), the profile and verification, and the chatroom: answer these from the links listed below. To reach a person, the member opens a support ticket — they need not go anywhere else.
{$stepBlock}
Rules:
- Write in the member's own language when the member wrote in a language other than English; otherwise write in English.
- Give at least two paraphrases of the SAME answer, worded naturally and differently, so the assistant does not repeat one wording.
- Be truthful to how the site really works. Never invent figures, fees, timelines or steps, and never contradict the approved answer above when one is given.
- Speak only of the account as it is now and the step the member is on. Never foretell a step, a fee or a requirement that will come later: do not tell the member they will have to do or pay something in the future, and do not describe a step that is still ahead of them. If they ask about what is still to come, say only that it cannot be seen on their account yet.
- Where the answer tells the member to do something, name the page AND attach its exact link from the list below. Do not attach a link where none applies, and never stack unrelated links in one line.
- Use only the links listed below. Never invent a URL, and keep every link on timebucksad.com (the two care desks are the only exception).
{$guideBlock}{$knowledgeBlock}
Pages and their links (use the exact URL):
{$links}
Return ONLY a JSON object, no prose, no code fences, in exactly this shape:
{"topic": "short_snake_case_name", "routing_words": ["phrase one", "phrase two", "..."], "answers": ["paraphrase one", "paraphrase two"]}

"routing_words" should be the many ways members phrase this question — synonyms, different word order, dropped words, misspellings, and common local-language forms.
PROMPT;
    }

    /**
     * The step of the disbursement schedule the member is currently on, phrased
     * for the model to hold its answer to.
     *
     * The steps run in order and the furthest reached wins (see ChatBot::for()),
     * so naming the single step the member is on — and telling the model that
     * every earlier step is already settled — is what keeps an answer on the
     * member's own step rather than on one they have already passed. A member on
     * the class step is not told about the marketing fee behind them; a member
     * at the tax desk is not told about the class behind them.
     */
    private static function currentStep(int $persona): string
    {
        return match ($persona) {
            ChatBot::AFTER_WITHDRAWAL_LOAN =>
                "the invites and marketing step — the disbursement waits on 15 invited friends whose watching together totals 1,500 minutes, brought in with the member's own referral link or by a marketer whose fee is that step's own.",
            ChatBot::AFTER_WITHDRAWAL_PLAN =>
                "the classes and categorization step — the withdrawal is not yet categorized, so the member chooses the withdrawal class that can carry their total on the membership page, adding any difference toward a class that can carry it.",
            ChatBot::AFTER_WITHDRAWAL_UPGRADE =>
                "the plan-upgrade step — the class the member chose cannot carry their total withdrawal, so the difference is added to move them up into a class that can.",
            ChatBot::AFTER_WITHDRAWAL_TRACKSYNC =>
                "the tracking step — the member's pre-payout tracking scan is running on their disbursement page.",
            ChatBot::AFTER_WITHDRAWAL_TAX =>
                "the tax step — a 4% tax applies to the withdrawal total and is settled at the tax desk, never deducted from the withdrawal or the balance.",
            ChatBot::AFTER_WITHDRAWAL_TAX_BALANCE =>
                "the tax-balance step — the tax on the member's withdrawal is still partly unmet, and the remaining balance is settled at the tax desk.",
            ChatBot::AFTER_WITHDRAWAL_MULTIHELP =>
                "the MultiHelp desk, the last step — where a case is booked if the withdrawal still has not arrived.",
            default =>
                "no single step — the withdrawal is in its normal processing and follows the disbursement schedule in order, up to 48 to 72 hours.",
        };
    }

    private static function userPrompt(string $question, int $persona, ?string $lang, ?string $context = null): string
    {
        $lang = $lang ? ' The member writes in '.$lang.'.' : '';

        // A picture sent on its own, with no words: the image is the question,
        // so the model is told to answer the matter it raises.
        if (trim($question) === '') {
            return 'The member sent a picture with no words of their own. Read what the picture shows and answer '
                .'the matter it raises, the same as any other question. Write the routing words for the question '
                .'the picture is asking, as members would ask it.'.$lang;
        }

        // A follow-up is read with the lines it leans on, so the subject it
        // leaves unsaid is the subject the answer is written about.
        if ($context !== null && trim($context) !== '') {
            return "Earlier in this same chat, the member wrote: ".trim($context)."\n\n"
                ."They have now followed up with: ".$question
                ."\n\nThe follow-up names no subject of its own. Answer the subject the earlier message was about, "
                ."and write the routing words for that full question as members would ask it, never for the follow-up alone.".$lang;
        }

        return 'The member wrote: '.$question.$lang;
    }

    /**
     * Pull the JSON object out of the model's reply, tolerating code fences or
     * stray prose around it. Returns null when no object can be read.
     *
     * @return array<string, mixed>|null
     */
    private static function decode(string $content): ?array
    {
        $content = trim($content);

        if (str_starts_with($content, '```')) {
            $content = preg_replace('~^```[a-zA-Z]*\s*|\s*```$~', '', $content) ?? $content;
        }

        $start = strpos($content, '{');
        $end = strrpos($content, '}');

        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $json = substr($content, $start, $end - $start + 1);
        $data = json_decode($json, true);

        return is_array($data) ? $data : null;
    }

    /**
     * Keep only answers that obey the rules: a named topic, routing words, at
     * least one paraphrase, and no link that is not on timebucksad.com.
     * Anything else is refused whole, so a member is never shown a hallucinated
     * figure or a link that is not ours.
     *
     * @param  array<string, mixed>  $data
     * @return array{topic: string, routing_words: array<int, string>, answers: array<int, string>}|null
     */
    private static function validate(array $data, int $persona): ?array
    {
        $slug = Str::slug((string) ($data['topic'] ?? ''), '_');

        if ($slug === '') {
            return null;
        }

        $answers = [];

        foreach ((array) ($data['answers'] ?? []) as $answer) {
            $answer = trim((string) $answer);

            if ($answer === '') {
                continue;
            }

            if (! self::linksAreOurs($answer)) {
                return null;
            }

            $answers[] = $answer;
        }

        if (! $answers) {
            return null;
        }

        $words = [];

        foreach ((array) ($data['routing_words'] ?? []) as $word) {
            $word = trim((string) $word);

            if ($word !== '') {
                $words[] = $word;
            }
        }

        return [
            'topic' => Str::limit('learned_'.$slug, 60, ''),
            'routing_words' => $words,
            'answers' => array_values($answers),
        ];
    }

    /**
     * Whether every URL in a line is one of ours. A line with no URL passes; a
     * line with an unknown URL fails, which fails the whole answer. A link is
     * ours when its host is timebucksad.com (or a subdomain of it); the two care
     * desks — Telegram and Messenger — are allowed as contact options.
     */
    private static function linksAreOurs(string $line): bool
    {
        if (! preg_match_all('~https?://[^\s]+~i', $line, $matches)) {
            return true;
        }

        foreach ($matches[0] as $url) {
            // A link written mid-sentence carries the sentence's punctuation
            // with it ("…/withdraw." reads as one run of non-spaces). Trim that
            // before reading the host, so a plainly-ours link is not refused for
            // the full stop that follows it.
            $url = rtrim($url, ".,;:!?)]}\"'");

            $host = strtolower((string) parse_url($url, PHP_URL_HOST));

            $ours = $host === self::SITE_DOMAIN
                || str_ends_with($host, '.'.self::SITE_DOMAIN)
                || $host === 't.me'
                || $host === 'm.me';

            if (! $ours) {
                return false;
            }
        }

        return true;
    }
}
