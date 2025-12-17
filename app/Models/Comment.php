<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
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
            if ($kw === '' || str_contains($kw, ' ')) {
                continue;
            }

            // normalize keyword: remove punctuation (rip-off -> ripoff)
            $kw = preg_replace('/[^\p{L}\p{N}]+/u', '', $kw);
            if ($kw === '' || mb_strlen($kw) < 3) {
                continue;
            }

            $singleWords[] = $kw;
        }
        $singleWords = array_values(array_unique($singleWords));

        // 4) Joined-text scan to catch joined words like "whatthefuck"
        $joined = preg_replace('/\s+/', '', $clean);
        // Collapse long repeats: "fuuuuuck" -> "fuuck" (optional but useful)
        $joinedCollapsed = preg_replace('/(.)\1{2,}/u', '$1$1', $joined);

        // Only allow substring matching for curated "safe" embedded targets
        // (Do NOT include common words like "not", or you'll get false positives.)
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
                $hits[] = $w . '#'; // embedded match marker
            }
        }

        // 5) Phrase + whole-word exact matches
        foreach (self::$negativeWords as $kw) {
            $kw = mb_strtolower(trim((string) $kw));
            if ($kw === '') continue;

            if (str_contains($kw, ' ')) {
                // phrase match on cleaned text
                if (str_contains($clean, $kw)) {
                    $hits[] = $kw;
                }
            } else {
                // whole-word match
                $kwWord = preg_replace('/[^\p{L}\p{N}]+/u', '', $kw);
                if ($kwWord !== '' && preg_match('/\b' . preg_quote($kwWord, '/') . '\b/u', $clean)) {
                    $hits[] = $kwWord;
                }
            }
        }

        // 6) Fuzzy/typo matching (safe subset only)
        // Avoid fuzzy for risky words (short/profanity can cause false positives like duck->fuck)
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

            foreach ($typoTargets as $target) {
                if (mb_strlen($target) < 4) continue;

                // quick filter: first character must match
                if (($tNorm[0] ?? '') !== ($target[0] ?? '')) continue;

                $dist = levenshtein($tNorm, $target);

                if ($dist > 0 && $dist <= $maxEditsFor($target)) {
                    $hits[] = $target . '~' . $dist; // fuzzy hit marker
                }
            }
        }

        $hits = array_values(array_unique($hits));

        return [
            'is_negative' => count($hits) > 0,
            'hits'        => $hits,
        ];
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
