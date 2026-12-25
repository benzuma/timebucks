<?php

namespace App\Support;

/**
 * Composes fresh, rule-compliant chatroom scripts from ChatroomContentBank.
 *
 * Each generated file is a drop-in replacement for the hand-written
 * storage/chatroom/*.json files, but in the extended per-message format:
 *
 *   { "sender": int, "name": str, "country": "XX", "lang": "xx",
 *     "base": str, "message": str }
 *
 * "message" is the line in the speaker's own language and "base" is the same
 * line in canonical English, which the chat UI translates on the fly for each
 * viewer. Withdrawal lines additionally carry "type":"withdrawal", "amount"
 * and "method". Every line is authored in the speaker's own language, so a
 * user's name, country and language always agree.
 */
class ChatroomScriptGenerator
{
    /** @var array<string,string> memo of translated strings for this process */
    private static array $memo = [];

    /** Whether generated lines should be translated into the speaker language. */
    private static bool $translate = true;

    /**
     * Build one conversation file (an array of blocks, each block an array of
     * messages).
     */
    public static function file(?int $seed = null, bool $translate = true): array
    {
        self::$translate = $translate;

        if ($seed !== null) {
            mt_srand($seed);
        }

        $cast = self::buildCast();
        $blocks = [];
        $total = 0;
        $target = self::rand(58, 74);
        $avoidTopic = null;
        $guard = 0;

        while ($total < $target && $guard++ < 300) {
            $roll = self::rand(1, 100);

            if ($roll <= 70) {
                [$block, $avoidTopic] = self::qaBlock($cast, $avoidTopic);
            } elseif ($roll <= 82) {
                $block = self::statementBlock($cast);
            } else {
                $block = self::strayBlock($cast);
            }

            $blocks[] = $block;
            $total += count($block);
        }

        // Withdrawals that keep appearing in the room, with reactions on ~20-30%.
        $blocks[] = self::withdrawalBlock($cast);

        return $blocks;
    }

    /**
     * Build the fixed cast of speakers for one file: a couple of knowledgeable
     * users who answer, many askers, some stray passers-by and one agent.
     */
    private static function buildCast(): array
    {
        $codes = array_keys(ChatroomContentBank::COUNTRIES);

        $user = function (int $id) use ($codes): array {
            $code = $codes[self::rand(0, count($codes) - 1)];
            [$cname, $langs] = ChatroomContentBank::COUNTRIES[$code];
            $lang = self::pickKey($langs);
            $name = self::pick($langs[$lang]);

            return ['id' => $id, 'name' => $name, 'country' => $code, 'cname' => $cname, 'lang' => $lang];
        };

        $experts = [];
        $expertCount = self::rand(2, 3);
        for ($i = 0; $i < $expertCount; $i++) {
            $experts[] = $user(2 + $i);
        }

        $askers = [];
        for ($i = 0; $i < 12; $i++) {
            $askers[] = $user(10 + $i);
        }

        $strays = [];
        for ($i = 0; $i < 5; $i++) {
            $strays[] = $user(40 + $i);
        }

        $regulars = [];
        for ($i = 0; $i < 8; $i++) {
            $regulars[] = $user(50 + $i);
        }

        return [
            'agent' => [
                'id' => 1,
                'name' => self::pick(ChatroomContentBank::AGENTS),
                'country' => 'AE',
                'cname' => 'United Arab Emirates',
                'lang' => 'en',
            ],
            'experts' => $experts,
            'askers' => $askers,
            'strays' => $strays,
            'regulars' => $regulars,
        ];
    }

    /**
     * A question-and-answer block: several users ask, one knowledgeable user
     * (or occasionally the agent) answers. Questions outnumber answers.
     *
     * @return array{0: array, 1: string} the messages and the topic used
     */
    private static function qaBlock(array $cast, ?string $avoidTopic): array
    {
        $topicIds = array_keys(ChatroomContentBank::TOPICS);
        $topicId = self::pickKey(ChatroomContentBank::TOPICS);
        $tries = 0;
        while ($topicId === $avoidTopic && $tries++ < 5) {
            $topicId = $topicIds[self::rand(0, count($topicIds) - 1)];
        }

        $topic = ChatroomContentBank::TOPICS[$topicId];
        $messages = [];

        // Distinct askers asking distinct questions inside one block, so the
        // same line never shows up twice in a row.
        $questions = $topic['questions'];
        shuffle($questions);

        $askers = $cast['askers'];
        shuffle($askers);

        $askerCount = min(self::rand(2, 5), count($questions), count($askers));

        for ($i = 0; $i < $askerCount; $i++) {
            $messages[] = self::msg($askers[$i], $questions[$i]);
        }

        $topic['answers'] = $topic['answers'] ?? [];
        $topic['agent'] = $topic['agent'] ?? [];

        // The agent takes over sometimes; otherwise a knowledgeable user answers.
        if (!empty($topic['agent']) && self::rand(1, 100) <= 25) {
            $messages[] = self::msg($cast['agent'], self::pick($topic['agent']));
        } else {
            $expert = self::pick($cast['experts']);
            $messages[] = self::msg($expert, self::pick($topic['answers']));
        }

        return [$messages, $topicId];
    }

    /**
     * Testimonials / passing statements — relatable content.
     */
    private static function statementBlock(array $cast): array
    {
        $users = $cast['regulars'];
        shuffle($users);

        $statements = ChatroomContentBank::STATEMENTS;
        shuffle($statements);

        $messages = [];
        $count = min(self::rand(1, 2), count($users), count($statements));

        for ($i = 0; $i < $count; $i++) {
            $messages[] = self::msg($users[$i], $statements[$i]);
        }

        return $messages;
    }

    /**
     * A stray user passing through with something unrelated (rule 6).
     */
    private static function strayBlock(array $cast): array
    {
        $users = $cast['strays'];
        shuffle($users);

        $lines = ChatroomContentBank::STRAY;
        shuffle($lines);

        $messages = [];
        $count = min(self::rand(1, 2), count($users), count($lines));

        for ($i = 0; $i < $count; $i++) {
            $messages[] = self::msg($users[$i], $lines[$i]);
        }

        return $messages;
    }

    /**
     * A run of withdrawal system messages with reactions on roughly 20-30% of
     * them (rule 7). Amounts stay inside the site's $750-$3,000 band.
     */
    private static function withdrawalBlock(array $cast): array
    {
        $messages = [];
        $count = self::rand(7, 10);

        for ($i = 0; $i < $count; $i++) {
            $code = self::pickKey(ChatroomContentBank::COUNTRIES);
            $countryName = ChatroomContentBank::COUNTRIES[$code][0];
            $amount = self::rand(75, 300) * 10;
            $method = self::pick(ChatroomContentBank::METHODS);
            $status = self::pick(ChatroomContentBank::WITHDRAWAL_STATUSES);

            $blob = ChatroomContentBank::withdrawalBlob($countryName, (float) $amount, $method, $status);

            $messages[] = [
                'sender' => 1000,
                'name' => 'Withdrawal',
                'country' => $code,
                'lang' => 'en',
                'base' => $blob,
                'type' => 'withdrawal',
                'amount' => (float) $amount,
                'method' => $method,
                'message' => $blob,
            ];

            // About 20% of the generated withdrawals draw one or two comments.
            if (self::rand(1, 100) <= 25) {
                $commenters = $cast['regulars'];
                shuffle($commenters);

                $comments = ChatroomContentBank::WITHDRAWAL_COMMENTS;
                shuffle($comments);

                $howMany = min(self::rand(1, 2), count($commenters), count($comments));

                for ($c = 0; $c < $howMany; $c++) {
                    $template = str_replace(
                        ['{amount}', '{method}'],
                        ['$'.number_format($amount, 0), $method],
                        $comments[$c]
                    );
                    $messages[] = self::msg($commenters[$c], $template);
                }
            }
        }

        return $messages;
    }

    /**
     * Build one message, translating the base English text into the speaker's
     * own language.
     */
    private static function msg(array $user, string $base): array
    {
        return [
            'sender' => $user['id'],
            'name' => $user['name'],
            'country' => $user['country'],
            'lang' => $user['lang'],
            'base' => $base,
            'message' => self::say($base, $user['lang']),
        ];
    }

    /**
     * Translate $base into $lang, falling back to the English base if the
     * translation service is unavailable. Results are memoised per process.
     */
    private static function say(string $base, string $lang): string
    {
        if (! self::$translate || Translation::isEnglish($lang)) {
            return $base;
        }

        $key = $lang.'|'.$base;

        if (isset(self::$memo[$key])) {
            return self::$memo[$key];
        }

        $result = Translation::translate($base, $lang);

        return self::$memo[$key] = ($result['text'] ?? null) ?: $base;
    }

    private static function rand(int $min, int $max): int
    {
        return mt_rand($min, $max);
    }

    private static function pick(array $items)
    {
        return $items[mt_rand(0, count($items) - 1)];
    }

    private static function pickKey(array $items)
    {
        $keys = array_keys($items);

        return $keys[mt_rand(0, count($keys) - 1)];
    }
}
