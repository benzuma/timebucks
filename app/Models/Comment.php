<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;

    protected $guarded = [];



    public const VIDEO = 1;

    public const POSTPAID_MARKETER = 2;

    public const TYPES = [
        FakeComment::VIDEO => "VIDEO",
        FakeComment::POSTPAID_MARKETER => "POSTPAID MARKETER"
    ];


    public function referralPlan()
    {
        return $this->belongsTo(ReferralPlan::class);
    }

    public function getTypeAttribute($type)
    {
        return FakeComment::TYPES[$type];
    }

    protected $appends = [
        'date',
    ];

    public function getDateAttribute()
    {
        return Carbon::parse($this->created_at)->format('M d, Y g:i A');
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public static function analyzeText(string $text): array
    {
        // 0) Quick language gate: reject non-English text
        if (!self::looksLikeEnglish($text)) {
            return [
                'is_negative' => true,
                'hits'        => ['non_english'],
            ];
        }

        // 1) Normalize (lowercase, strip punctuation -> spaces, collapse spaces)
        $clean = mb_strtolower($text);
        $clean = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $clean);
        $clean = preg_replace('/\s+/', ' ', trim($clean));

        $hits = [];

        // 2) Tokenize
        $tokens = preg_split('/\s+/', $clean, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        // 3) Build normalized SINGLE-word list (no spaces) from negativeWords
        $singleWords = [];
        foreach (self::$negativeWords as $kw) {
            $kw = mb_strtolower(trim((string) $kw));
            if ($kw === '' || str_contains($kw, ' ')) continue;

            $kw = preg_replace('/[^\p{L}\p{N}]+/u', '', $kw);
            if ($kw === '' || mb_strlen($kw) < 3) continue;

            $singleWords[] = $kw;
        }
        $singleWords = array_values(array_unique($singleWords));

        // 4) Joined-text scan to catch joined words like "whatthefuck"
        $joined = preg_replace('/\s+/', '', $clean);
        $joinedCollapsed = preg_replace('/(.)\1{2,}/u', '$1$1', $joined);

        $embeddedAllowList = [
            'fuck',
            'shit',
            'bitch',
            'asshole',
            'bastard',
            'scam',
            'scammer',
            'fraud',
            'phishing',
            'malware',
            'ripoff',
        ];

        foreach ($embeddedAllowList as $w) {
            $w = preg_replace('/[^\p{L}\p{N}]+/u', '', mb_strtolower($w));
            if ($w === '' || mb_strlen($w) < 3) continue;

            if (str_contains($joinedCollapsed, $w)) {
                $hits[] = $w . '#';
            }
        }

        // 5) Phrase + whole-word exact matches
        foreach (self::$negativeWords as $kw) {
            $kw = mb_strtolower(trim((string) $kw));
            if ($kw === '') continue;

            if (str_contains($kw, ' ')) {
                if (str_contains($clean, $kw)) $hits[] = $kw;
            } else {
                $kwWord = preg_replace('/[^\p{L}\p{N}]+/u', '', $kw);
                if ($kwWord !== '' && preg_match('/\b' . preg_quote($kwWord, '/') . '\b/u', $clean)) {
                    $hits[] = $kwWord;
                }
            }
        }

        // 6) Fuzzy/typo matching (safe subset only)
        $typoBlockList = ['fuck', 'shit', 'bitch', 'thief', 'loser'];
        $typoTargets = array_values(array_diff($singleWords, $typoBlockList));

        $maxEditsFor = static function (string $word): int {
            $len = mb_strlen($word);
            if ($len <= 4) return 1;
            if ($len <= 7) return 2;
            return 2;
        };

        foreach ($tokens as $t) {
            $tNorm = preg_replace('/[^\p{L}\p{N}]+/u', '', $t);
            if ($tNorm === '' || mb_strlen($tNorm) < 4) continue;

            $tFirst = mb_substr($tNorm, 0, 1);

            foreach ($typoTargets as $target) {
                if (mb_strlen($target) < 4) continue;

                $targetFirst = mb_substr($target, 0, 1);
                if ($tFirst !== $targetFirst) continue;

                $dist = levenshtein($tNorm, $target);
                if ($dist > 0 && $dist <= $maxEditsFor($target)) {
                    $hits[] = $target . '~' . $dist;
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
     * Heuristic English detector (no external libs):
     * - Rejects obvious non-Latin scripts (Arabic/Cyrillic/Han/etc.)
     * - For Latin text, requires some “English signal” (common words) when there are enough words.
     */
    private static function looksLikeEnglish(string $text): bool
    {
        $raw = trim($text);
        if ($raw === '') return false;

        // If it contains strong non-Latin scripts, reject
        if (preg_match('/\p{Arabic}|\p{Cyrillic}|\p{Han}|\p{Hiragana}|\p{Katakana}|\p{Thai}|\p{Devanagari}|\p{Hebrew}/u', $raw)) {
            return false;
        }

        $lower = mb_strtolower($raw);

        // Extract simple a-z words (English signal)
        preg_match_all('/\b[a-z]{2,}\b/', $lower, $m);
        $words = $m[0] ?? [];
        $wordCount = count($words);

        // If no a-z words (only numbers/emojis/symbols), don’t approve
        if ($wordCount === 0) return false;

        // Allow very short common English replies
        $shortAllow = ['ok', 'okay', 'yes', 'no', 'hi', 'hello', 'hey', 'thanks', 'thank', 'pls', 'please', 'cool', 'nice'];
        if ($wordCount <= 2) {
            foreach ($words as $w) {
                if (in_array($w, $shortAllow, true)) return true;
            }
            // If short but contains only ascii a-z words, still allow (names/short msgs)
            return true;
        }

        // Common English “function words” to detect Englishness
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

        // If there are enough words and almost no English signal -> reject
        if ($wordCount >= 4) {
            $score = $hits / $wordCount;
            return $score >= 0.20; // tune: higher = stricter
        }

        // For 3-word phrases, require at least one stopword
        return $hits >= 1;
    }



    public function applyModerationRules(): void
    {
        $result = self::analyzeText((string) $this->content);

        $this->is_negative = $result['is_negative'];

        if ($result['is_negative']) {
            // Hide/pending
            $this->active = 0;
            $this->flag_reason = 'keyword:' . implode(',', array_slice($result['hits'], 0, 10));
        } else {
            // Auto-approve
            $this->active = 1;
            $this->flag_reason = null;
        }
    }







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
        'fake'
    ];
}
