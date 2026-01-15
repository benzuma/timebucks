<?php

namespace App\Services;


class MessageModerator
{
    /**
     * Tune these
     */
    private const MIN_LATIN_LETTER_RATIO = 0.85; // if letters exist and < 85% are Latin => non-English
    private const MIN_STOPWORD_HITS = 1;         // for longer messages, require some English stopwords
    private const STOPWORD_MIN_TOKENS = 4;       // only apply stopword gate if message has >= 4 tokens

    /**
     * Severe phrases (always flag)
     * @var string[]
     */
    private static array $hardBanned = [
        'kill yourself',
        'i will kill you',
    ];

    /**
     * General negative keywords/phrases (flag)
     * @var string[]
     */


    private static array $negativeWords = [
        // trust / fraud / spam
        'spam',
        'spammer',
        'scam',
        'scammer',
        'fraud',
        'fraudulent',
        'fake',
        'faker',
        'counterfeit',
        'phishing',
        'malware',
        'virus',
        'trojan',
        'ransomware',
        'spyware',
        'hack',
        'hacked',
        'hacker',
        'stolen',
        'steal',
        'stole',
        'theft',
        'ripoff',
        'rip-off',
        'ponzi',
        'pyramid',
        'mlm',
        'not legit',
        'not legitimate',
        'not real',
        'not',
        'not genuine',
        'thief',
        'thieves',
        'real',
        'reall',
        'legit',
        'lost',
        'doubt',
        'lie',
        'subscrib',
        'avoid',
        'off',

        'categorise',
        'avoid',
        'category',
        'refund',
        'delay',
        'not good',
        'slow',
        'beleive',
        'processing',
        'verified',

        // hate / abuse (generic terms, avoids protected-class slurs)
        'offensive',
        'abusive',
        'harass',
        'harassment',
        'hate',
        'hateful',
        'racist',
        'sexist',
        'threat',
        'threaten',
        'threatening',
        'bully',
        'bullying',
        'toxic',

        // common profanity (English)
        'fuck',
        'fucking',
        'fucked',
        'fucker',
        'motherfucker',
        'mf',
        'shit',
        'shitty',
        'bullshit',
        'ass',
        'asses',
        'asshole',
        'a-hole',
        'bitch',
        'bitches',
        'bastard',
        'dick',
        'dickhead',
        'dickhead',
        'cock',
        'prick',
        'cunt',
        'pussy',
        'slut',
        'whore',
        'hoe',
        'wank',
        'wanker',
        'twat',
        'jackass',

        // insults / name-calling
        'idiot',
        'moron',
        'imbecile',
        'stupid',
        'dumb',
        'brain-dead',
        'loser',
        'jerk',
        'scumbag',
        'douche',
        'douchebag',
        'trash',
        'garbage',
        'piece of shit',
        'pos',
        'pathetic',
        'disgusting',
        'gross',
        'creep',
        'creepy',
        'pervert',
        'retard',
        'retarded',
        'verify',

        // aggressive phrases / harassment shorthand
        'stfu',
        'shut up',
        'gtfo',
        'go to hell',
        'fuck you',
        'f you',
        'fu',
        'eat shit',
        'screw you',
        'damn',
        'dammit',

        // threats / violence (for detection)
        'kys',
        'kill yourself',
        'go die',
        'die',
        'i will kill',
        'i\'ll kill',
        'death threat',

        // complaints / product issues
        'broken',
        'bug',
        'buggy',
        'glitch',
        'error',
        'failed',
        'crash',
        'crashed',
        "doesn't work",
        'doesnt work',
        'not working',
        'useless',

        // payout / money complaints (optional)
        'pay',
        'fund',
        'buy',

        'not paid',
        'unpaid',
        'no payout',
        'refund',
        'refunded',
        'chargeback',
        "can't withdraw",
        'cant withdraw',
        'withdrawal rejected',
        'payment failed',

        // general negative sentiment
        'terrible',
        'awful',
        'worst',
        'bad',
        'poor',
        'waste',
        'rip off',
        'ripped off',


        // Typos
        'facke',
        'fac',
        'fake',




        'delay',
        'Categorise',
        'Avoid',
        'category',
        'refund',
        'delay',
        'not good',
        'slow',
        'beleive',
        'processing',
        'verified',
        'verify',
        'problem'
    ];

    /**
     * Words that are dangerous even when embedded in joined text like "whatthefuck"
     * Keep this list short & intentional.
     * @var string[]
     */
    private static array $embeddedAllowList = [
        'bastard',
        'scammer',
        'phishing',
        'malware',
        'ripoff',
    ];

    /**
     * Fuzzy/typo matching allow-list (SAFE ONLY)
     * Avoid fuzzy matching profanity to reduce false positives.
     * @var string[]
     */
    private static array $typoAllowList = [
        'fuck',
        'shit',
        'bitch',
        'thief',
        'loser'
    ];

    /**
     * English stopwords heuristic (helps distinguish "English-ish" vs random latin text)
     * @var string[]
     */

    public static function analyzeText(string $text): array
    {
        // 0) Quick language gate: reject non-English text (heuristic)
        if (!self::looksLikeEnglish($text)) {
            return [
                'is_negative' => true,
                'hits'        => ['non_english'],
            ];
        }


        // 0b) Hard block: URLs / emails / phone numbers
        if (self::containsUrl($text)) {
            return ['is_negative' => true, 'hits' => ['url']];
        }

        if (self::containsEmail($text)) {
            return ['is_negative' => true, 'hits' => ['email']];
        }

        if (self::containsPhoneNumber($text)) {
            return ['is_negative' => true, 'hits' => ['phone']];
        }




        // 1) Normalize (lowercase, strip punctuation -> spaces, collapse spaces)
        $clean = self::normalize($text);

        $hits = [];

        // 2) Tokenize
        $tokens = $clean === '' ? [] : preg_split('/\s+/u', $clean, -1, PREG_SPLIT_NO_EMPTY);
        $tokens = $tokens ?: [];

        // 3) Build normalized SINGLE-word list (no spaces) from negativeWords
        $singleWords = [];
        foreach (self::$negativeWords as $kw) {
            $kw = mb_strtolower(trim((string) $kw), 'UTF-8');
            if ($kw === '' || str_contains($kw, ' ')) continue;

            // normalize keyword: remove non letters/numbers (rip-off -> ripoff)
            $kw = preg_replace('/[^\p{L}\p{N}]+/u', '', $kw) ?? '';
            if ($kw === '' || mb_strlen($kw, 'UTF-8') < 3) continue;

            $singleWords[] = $kw;
        }
        $singleWords = array_values(array_unique($singleWords));



        // 4) Joined-text scan to catch joined words like "whatthefuck" and "f.u.c.k"
        $joined = preg_replace('/\s+/u', '', $clean) ?? '';
        // collapse long repeats so "fuuuuuck" becomes "fuuck"
        $joinedCollapsed = preg_replace('/(.)\1{2,}/u', '$1$1', $joined) ?? $joined;

        // Build embedded targets from ALL single-word negatives,
        // then remove "exceptions" (false-positive prone substrings).
        $embeddedExceptions = [];
        foreach (self::$embeddedAllowList as $ex) {
            $ex = mb_strtolower(trim((string) $ex), 'UTF-8');
            $ex = preg_replace('/[^\p{L}\p{N}]+/u', '', $ex) ?? '';
            if ($ex !== '') $embeddedExceptions[$ex] = true;
        }

        $embeddedTargets = array_values(array_filter($singleWords, function (string $w) use ($embeddedExceptions) {
            return !isset($embeddedExceptions[$w]);
        }));

        foreach ($embeddedTargets as $w) {
            if (str_contains($joinedCollapsed, $w)) {
                $hits[] = $w . '#'; // "#" means embedded/joined hit
            }
        }


        // 5) Hard-banned phrases (exact + joined)
        foreach (self::$hardBanned as $phrase) {
            $p = self::normalize($phrase);
            if ($p === '') continue;

            $pj = preg_replace('/\s+/u', '', $p) ?? '';

            if (str_contains($clean, $p) || ($pj !== '' && str_contains($joinedCollapsed, $pj))) {
                $hits[] = 'hard:' . $p;
            }
        }

        // 6) Spam patterns
        if (self::looksLikeSpam($text, $clean)) {
            $hits[] = 'spam';
        }

        // 7) Phrase + whole-word exact matches (from negativeWords)
        foreach (self::$negativeWords as $kw) {
            $kw = mb_strtolower(trim((string) $kw), 'UTF-8');
            if ($kw === '') continue;

            if (str_contains($kw, ' ')) {
                // phrase match in clean text
                $p = self::normalize($kw);
                if ($p !== '' && str_contains($clean, $p)) {
                    $hits[] = $p;
                }
            } else {
                // whole-word match
                $kwWord = preg_replace('/[^\p{L}\p{N}]+/u', '', $kw) ?? '';
                if ($kwWord !== '' && preg_match('/\b' . preg_quote($kwWord, '/') . '\b/u', $clean)) {
                    $hits[] = $kwWord;
                }
            }
        }

        // 8) Fuzzy/typo matching (SAFE allow-list only)
        $typoTargets = array_values(array_unique(array_intersect($singleWords, self::$typoAllowList)));

        foreach ($tokens as $t) {
            // normalize token to ASCII-ish for levenshtein safety
            $tNorm = self::asciiWord($t);
            if ($tNorm === '' || strlen($tNorm) < 4) continue;

            // reduce repeats: "scaaammm" -> "scaamm"
            $tNorm = preg_replace('/(.)\1{2,}/', '$1$1', $tNorm) ?? $tNorm;

            $tFirst = $tNorm[0];

            foreach ($typoTargets as $target) {
                $targetNorm = self::asciiWord($target);
                if ($targetNorm === '' || strlen($targetNorm) < 4) continue;

                if ($tFirst !== $targetNorm[0]) continue;

                $maxEdits = self::maxEditsFor($targetNorm);
                if (abs(strlen($tNorm) - strlen($targetNorm)) > $maxEdits) continue;

                $dist = levenshtein($tNorm, $targetNorm);
                if ($dist > 0 && $dist <= $maxEdits) {
                    $hits[] = $targetNorm . '~' . $dist; // "~" means typo hit
                }
            }
        }

        $hits = array_values(array_unique($hits));

        return [
            'is_negative' => count($hits) > 0,
            'hits'        => $hits,
        ];
    }

    /**
     * Heuristic "English detection":
     * 1) If text contains letters and most letters are not Latin => reject
     * 2) If it looks Latin and has >= STOPWORD_MIN_TOKENS tokens, require some English stopwords
     */

    private static function looksLikeEnglish(string $text): bool
    {
        $raw = trim($text);
        if ($raw === '') return false;

        // 0) Reject strong non-Latin scripts (fast & reliable)
        if (preg_match('/\p{Arabic}|\p{Cyrillic}|\p{Han}|\p{Hiragana}|\p{Katakana}|\p{Thai}|\p{Devanagari}|\p{Hebrew}/u', $raw)) {
            return false;
        }

        // 1) Use the same normalizer used by the rest of the filter
        $lower = self::normalize($raw);

        // 2) Extract plain a-z words (English signal)
        preg_match_all('/\b[a-z]{2,}\b/u', $lower, $m);
        $words = $m[0] ?? [];
        $wordCount = count($words);

        // If no a-z words (only numbers/emojis/symbols), don’t approve as "English"
        if ($wordCount === 0) return false;

        // 3) Allow very short common English replies (avoid false rejects)
        $shortAllow = [
            'ok',
            'okay',
            'yes',
            'no',
            'hi',
            'hello',
            'hey',
            'thanks',
            'thank',
            'pls',
            'please',
            'cool',
            'nice',
            'sure',
            'yo',
            'yep',
            'nope',
            'alright',
            'fine'
        ];

        if ($wordCount <= 2) {
            foreach ($words as $w) {
                if (in_array($w, $shortAllow, true)) return true;
            }
            // If short but contains only ascii a-z words, still allow (names/short msgs)
            return true;
        }

        // 4) English stopwords: strong signal for English sentences
        $stop = [
            'the',
            'and',
            'to',
            'of',
            'in',
            'is',
            'it',
            'you',
            'i',
            'a',
            'for',
            'on',
            'with',
            'that',
            'this',
            'be',
            'are',
            'was',
            'were',
            'not',
            'have',
            'has',
            'at',
            'as',
            'but',
            'or',
            'we',
            'they',
            'them',
            'from',
            'by',
            'will',
            'can',
            'my',
            'your',
            'our',
            'their',
            'me',
            'us',
            'do',
            'does',
            'did',
            'so',
            'if',
            'then',
            'there',
            'here',
            'what',
            'when',
            'where',
            'why',
            'how'
        ];

        $hits = 0;
        foreach ($words as $w) {
            if (in_array($w, $stop, true)) $hits++;
        }

        // 5) Decision rules (tuned for chat)
        if ($wordCount >= 4) {
            $score = $hits / $wordCount;
            return $score >= 0.20; // tune: higher = stricter, lower = more permissive
        }

        // For 3-word phrases, require at least one stopword
        return $hits >= 1;
    }


    private static function countStopwords(array $tokens, array $stopwords): int
    {
        $set = array_fill_keys($stopwords, true);
        $hits = 0;
        foreach ($tokens as $t) {
            if (isset($set[$t])) $hits++;
        }
        return $hits;
    }



    /**
     * Reject non-English-ish text by script:
     * If the message contains letters and most letters are NOT Latin, reject.
     */
    private static function passesLatinGate(string $text, float $minLatinRatio): bool
    {
        $letters = preg_match_all('/\p{L}/u', $text) ?: 0;
        if ($letters === 0) return true; // no letters (emojis/numbers) -> allow

        $latin = preg_match_all('/\p{Latin}/u', $text) ?: 0;
        $ratio = $latin / $letters;

        return $ratio >= $minLatinRatio;
    }


    private static function normalize(string $text): string
    {
        $t = mb_strtolower($text, 'UTF-8');

        // Remove zero-width chars
        $t = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]+/u', '', $t) ?? $t;

        // punctuation -> spaces
        $t = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $t) ?? $t;

        // collapse spaces
        $t = preg_replace('/\s+/u', ' ', trim($t)) ?? '';

        return $t;
    }

    private static function asciiWord(string $w): string
    {
        $w = mb_strtolower($w, 'UTF-8');
        // Keep only a-z0-9 for stable levenshtein behavior
        $w = preg_replace('/[^a-z0-9]+/u', '', $w) ?? '';
        return $w;
    }

    private static function maxEditsFor(string $word): int
    {
        $len = strlen($word);
        if ($len <= 4) return 1;
        if ($len <= 7) return 2;
        return 2;
    }

    private static function looksLikeSpam(string $raw, string $clean): bool
    {
        // too many links
        if (preg_match_all('~https?://~i', $raw) >= 2) return true;

        // repeated characters: "!!!!!!" or "loooooool"
        if (preg_match('/(.)\1{6,}/u', $raw)) return true;

        // too many digits (wallets/phones spam-ish)
        $digits = preg_match_all('/\d/u', $raw);
        if ($digits !== false && $digits >= 18) return true;

        // repeated words
        $words = $clean === '' ? [] : explode(' ', $clean);
        if (count($words) >= 6) {
            $counts = array_count_values($words);
            if (max($counts) >= 4) return true;
        }

        return false;
    }


    private static function containsUrl(string $text): bool
    {
        // explicit protocols
        if (preg_match('~\bhttps?://\S+~i', $text)) return true;

        // www.
        if (preg_match('~\bwww\.\S+~i', $text)) return true;

        // bare domains like example.com or example.co.ke (avoid matching simple "a.b")
        if (preg_match('~\b[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.(?:com|net|org|info|biz|xyz|io|me|co|app|dev|ai|tv|site|online|store|shop|ke|tz|ug|rw|za|ng|gh)(?:/[^\s]*)?~i', $text)) {
            return true;
        }

        return false;
    }

    private static function containsEmail(string $text): bool
    {
        return (bool) preg_match(
            '~\b[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}\b~i',
            $text
        );
    }

    private static function containsPhoneNumber(string $text): bool
    {
        // Match phone-ish strings containing digits with optional separators
        if (!preg_match('~(?<!\d)(?:\+?\d[\d\s\-\(\)\.]{8,}\d)(?!\d)~u', $text, $m)) {
            return false;
        }

        // Count digits in the matched candidate
        $candidate = $m[0];
        $digitsOnly = preg_replace('/\D+/', '', $candidate) ?? '';
        $digitCount = strlen($digitsOnly);

        // International phone numbers are typically 10-15 digits (E.164 max is 15)
        return $digitCount >= 10 && $digitCount <= 15;
    }
}
