<?php

namespace App\Support;

/**
 * Static content bank used by ChatroomScriptGenerator to compose fresh,
 * non-repeating chatroom scripts for The Circle.
 *
 * Everything here is authored in plain English ("base text"). At generation
 * time each line is translated into the language of the user who is speaking,
 * so a user's name, country and language always match (see rule 9). Keep the
 * wording short and factual. Figures reflect the site's live rules
 * (config/payout.php, dashboard targets and the live plans tables).
 */
class ChatroomContentBank
{
    /**
     * Countries we serve. Each country maps a language to a pool of names that
     * actually belong to that language, so a Yoruba name is never used for an
     * Arabic speaker.
     *
     * Shape: CODE => [Country display name, [lang => [names...]]]
     */
    public const COUNTRIES = [
        'NG' => ['Nigeria', [
            'en' => ['Chinedu Okeke', 'Tunde Balogun', 'Blessing Adeyemi'],
            'ig' => ['Adaeze Okafor', 'Chidi Nwosu'],
            'pcm' => ['Ngozi Eze', 'Emeka Obi'],
            'yo' => ['Babatunde Adeyemi', 'Tolulope Ogundipe'],
        ]],
        'GH' => ['Ghana', [
            'en' => ['Kwame Mensah', 'Kwabena Boateng', 'Ama Serwaa'],
        ]],
        'KE' => ['Kenya', [
            'en' => ['Joseph Mukasa', 'Grace Mwangi'],
            'sw' => ['Wanjiru Kamau', 'Amina Yusuf'],
        ]],
        'PH' => ['Philippines', [
            'en' => ['Joshua Reyes', 'Anna Cruz'],
            'tl' => ['Maria Santos', 'Jose Dela Cruz'],
        ]],
        'ID' => ['Indonesia', [
            'id' => ['Budi Santoso', 'Siti Rahayu', 'Andi Pratama'],
            'en' => ['Dewi Lestari'],
        ]],
        'IN' => ['India', [
            'en' => ['Priya Nair', 'Ravi Verma', 'Anil Kapoor'],
            'hi' => ['Sunita Sharma', 'Ravi Verma'],
            'ta' => ['Karthik Iyer'],
        ]],
        'PK' => ['Pakistan', [
            'ur' => ['Ali Khan', 'Bilal Ahmed'],
            'en' => ['Fatima Noor'],
        ]],
        'BD' => ['Bangladesh', [
            'bn' => ['Rahim Uddin', 'Nasrin Akter'],
            'en' => ['Tanvir Hasan'],
        ]],
        'EG' => ['Egypt', [
            'ar' => ['Ahmed Mostafa', 'Salma Fathy'],
            'en' => ['Omar Hassan'],
        ]],
        'MA' => ['Morocco', [
            'ar' => ['Salma Ben Ali', 'Youssef Amrani'],
            'fr' => ['Nadia El Fassi'],
        ]],
        'TR' => ['Turkey', [
            'tr' => ['Mehmet Yılmaz', 'Elif Demir'],
            'en' => ['Burak Celik'],
        ]],
        'BR' => ['Brazil', [
            'pt' => ['João Silva', 'Carlos Souza', 'Ana Paula'],
        ]],
        'MX' => ['Mexico', [
            'es' => ['Carlos Hernández', 'María López'],
        ]],
        'FR' => ['France', [
            'fr' => ['Émile Laurent', 'Sophie Bernard'],
        ]],
        'PT' => ['Portugal', [
            'pt' => ['Pedro Alves', 'Inês Costa'],
        ]],
        'VN' => ['Vietnam', [
            'vi' => ['Nguyen Van An', 'Tran Thi Mai'],
        ]],
        'ZA' => ['South Africa', [
            'en' => ['Thabo Mokoena', 'Lerato Dube'],
            'zu' => ['Sipho Nkosi', 'Nomvula Dlamini'],
        ]],
        'UG' => ['Uganda', [
            'en' => ['Joseph Mukasa', 'Sarah Nakato'],
        ]],
        'ET' => ['Ethiopia', [
            'am' => ['Abebe Bekele', 'Hanna Tesfaye'],
            'en' => ['Dawit Alemu'],
        ]],
        'RU' => ['Russia', [
            'ru' => ['Ivan Petrov', 'Elena Ivanova'],
            'en' => ['Sergey Volkov'],
        ]],
        'PL' => ['Poland', [
            'pl' => ['Marek Kowalski', 'Anna Nowak'],
            'en' => ['Piotr Zielinski'],
        ]],
        'RO' => ['Romania', [
            'ro' => ['Daniela Popa', 'Andrei Ionescu'],
            'en' => ['Mihai Radu'],
        ]],
        'CZ' => ['Czechia', [
            'cs' => ['Lena Novak', 'Petr Svoboda'],
            'en' => ['Jan Dvorak'],
        ]],
        'KR' => ['South Korea', [
            'ko' => ['Hana Kim', 'Minjun Lee'],
            'en' => ['Hana Kim'],
        ]],
        'JO' => ['Jordan', [
            'ar' => ['Omar Haddad', 'Lina Nassar'],
            'en' => ['Omar Haddad'],
        ]],
        'SN' => ['Senegal', [
            'fr' => ['Fatou Diallo', 'Moussa Ndiaye'],
        ]],
    ];

    /**
     * Support agents on duty. The customer care agent answers in a longer,
     * professional tone (see rule 5) and always speaks English. The chat model
     * shows sender id 1 as "Customer support", so this display name is only a
     * fallback.
     */
    public const AGENTS = ['Customer Support'];

    /**
     * Topics. Each topic holds short user questions (base English), short
     * answers from knowledgeable users, and optional longer professional
     * replies from the agent on duty.
     */
    public const TOPICS = [
        'watch' => [
            'questions' => [
                'Do I really need 750 minutes myself?',
                'Does the 750 minutes apply to me alone?',
                'Can I withdraw without watching 750 minutes?',
                'Is the 750 minutes per person or per team?',
                'The 750 minutes is mine alone, right?',
            ],
            'answers' => [
                'Yes, 750 minutes is personal.',
                'You need 750 minutes of your own watch time.',
                'Yes — 750 minutes personally, no shortcut.',
                'Personal 750, no way around it.',
            ],
        ],
        'pause' => [
            'questions' => [
                'Does pausing stop my earnings?',
                'If I pause the video, does the timer stop?',
                'My earnings froze after I paused, why?',
                'Do paused minutes still count?',
            ],
            'answers' => [
                'Yes, pausing stops the count.',
                'Earnings only move while the video is playing.',
                'Resume and it continues from where it stopped.',
            ],
        ],
        'invites' => [
            'questions' => [
                'Do I need 15 invites to withdraw?',
                'Where do I find my invite link?',
                'Must all my invites watch videos?',
                'Is 15 people really required?',
            ],
            'answers' => [
                'Yes, 15 invites.',
                'Not all must watch, but the group total counts.',
                'On your dashboard — copy the link and share it.',
                '15 invites, and your team must pass 1,500 minutes.',
            ],
        ],
        'team' => [
            'questions' => [
                'Do my friends have to watch 1,500 minutes?',
                'Is it 1,500 minutes for the whole team?',
                'What if my team watches less than 1,500?',
            ],
            'answers' => [
                'Yes, 1,500 minutes across your team.',
                'It is the total across all your referrals.',
                'Then you have not reached the withdrawal stage yet.',
            ],
        ],
        'plans' => [
            'questions' => [
                'How do I hire a marketer?',
                'Do I pay before or after the invites?',
                'How much is a marketer?',
                'Can I pay with crypto?',
            ],
            'answers' => [
                'On the hire a marketer page, pay with crypto or card.',
                'Marketers start around $70.',
                'You pay first, then your invites are promoted.',
                'Yes, crypto and card.',
            ],
        ],
        'borrow' => [
            'questions' => [
                'What is the postpaid marketer service?',
                'How much is the postpaid option?',
                'When do I pay the $100?',
                'Do I pay the marketer upfront?',
            ],
            'answers' => [
                'It is $100, paid when your withdrawal is pending.',
                'No upfront pay — the marketer works first.',
                'You pay only once your withdrawal is processing.',
            ],
            'agent' => [
                'Hi — with the postpaid service you pay $100 only when your withdrawal is waiting for processing. If you would rather not pay it, you can cancel the postpaid service once you have invited 15 people yourself and cleared your withdrawal requests; then the sponsored invites detach and no fee is due. The full instructions and checklist are on your referral page.',
            ],
        ],
        'cancel' => [
            'questions' => [
                'Can I cancel the postpaid service?',
                'How do I cancel the sponsored invites?',
                'Can I stop the $100 request?',
            ],
            'answers' => [
                'Yes, once you invite 15 yourself and clear your withdrawals.',
                'Invite 15 people yourself first, then cancel.',
                'Cancel all withdrawal requests and the option unlocks.',
            ],
            'agent' => [
                'Hi — you can cancel the postpaid service instead of paying. Requirements: you must have made at least one withdrawal request, invited 15 people yourself, and cancelled every withdrawal request on your account. Once those are met the cancel button on your referral page unlocks, the sponsored invites detach, and the $100 request disappears automatically. This cancellation is permanent.',
            ],
        ],
        'withdraw' => [
            'questions' => [
                'How long does a withdrawal take?',
                'What is the minimum withdrawal?',
                'Can I withdraw less than $750?',
                'Why is my withdrawal still pending?',
                'How many days for a bank withdrawal?',
                'What is the most I can ever withdraw?',
            ],
            'answers' => [
                'Most take 48 hours, banks 3 to 5 days.',
                'Minimum $750, maximum $3,000 per withdrawal.',
                'Crypto is fastest, sometimes 12 hours.',
                'There is a disbursement attempt every 6 hours.',
                '$3,000 at a time, up to $100,000 in total.',
            ],
        ],
        'methods' => [
            'questions' => [
                'Which withdrawal methods are available?',
                'Is bank transfer supported?',
                'Do you support Binance?',
                'Which method is the fastest?',
            ],
            'answers' => [
                'Crypto is fastest; banks are slower.',
                'Your country methods plus the common ones.',
                'Binance and other crypto wallets are supported.',
                'The payout page only shows methods for your country.',
            ],
        ],
        'kyc' => [
            'questions' => [
                'Do I need KYC to withdraw?',
                'Will I get banned for two accounts?',
                'Can a banned account be unbanned?',
                'I forgot my password, what do I do?',
                'Is the same wifi for two accounts risky?',
            ],
            'answers' => [
                'One device or IP for many accounts is risky.',
                'Bans can be reviewed, open a ticket.',
                'Use forgot password on the login page.',
                'Verification is only required where flagged.',
            ],
            'agent' => [
                'Hi — bans can be reviewed. Please open a ticket from support with the account details and the team will look into an unban. Once your account is restored it returns to good standing and future withdrawals proceed normally, provided all minimum withdrawal requirements are met.',
            ],
        ],
        'phishing' => [
            'questions' => [
                'Someone said they are from support and asked for my code, real?',
                'I got an SMS asking me to pay outside the site, is that you?',
                'Is this email from you asking for my password?',
            ],
            'answers' => [
                'That is phishing — support never asks for that.',
                'Never share credentials or pay outside the platform.',
                'Report it to support straight away.',
            ],
        ],
    ];

    /**
     * Testimonial / passing statements that fit the "relatable content" bucket.
     */
    public const STATEMENTS = [
        'Just got my payout, thank you team 🙏',
        'Mine landed in 12 hours, crypto is really fast.',
        'Withdrew last week, arrived fine.',
        'Used mine to pay school fees.',
        'Started a small business with my payout.',
        'Crypto paid me in 12 hours, respect.',
        'Still waiting but I trust the process.',
        'Got mine within 72 hours, all good.',
    ];

    /**
     * Stray users who just pass through with something unrelated (rule 6).
     */
    public const STRAY = [
        'hello everyone',
        'good morning',
        'just passing',
        'just checking on you all',
        'did you see today news?',
        'anyone here from Nairobi?',
        'hope you are all winning today',
        'just passing, good luck all',
        'good evening from my side',
        'how is everyone doing today?',
        'just popped in to say hi',
        'anyone watching the game tonight?',
        'weather is crazy here today',
        'keep going guys, all the best',
        'morning all, have a good one',
        'just reading the chats, carry on',
    ];

    /**
     * Comments about a withdrawal that just appeared in the room (rule 7).
     * Placeholders: {amount}, {method}.
     */
    public const WITHDRAWAL_COMMENTS = [
        'Who just pulled {amount}? 😳',
        '{method} again, that one lands fast.',
        'Huge one! congratulations 🙌',
        '{amount} in one go, respect.',
        '{method} ya, that is quick 🔥',
        'I cannot wait for mine like that.',
        'Whose withdrawal is that? nice one.',
        'Which method was that one?',
        'Get withdrawal sent, mine is next.',
        'That was fast, {method} is the way.',
        'Seeing withdrawals like this gives me hope 🙏',
        '{amount}, wow. congrats to whoever.',
        'That is a serious payout, well done.',
        '{method} again, I need to switch.',
    ];

    /**
     * Withdrawal methods used to build the system withdrawal messages.
     */
    public const METHODS = [
        'Bank transfer', 'Card', 'Binance', 'USDT (TRC20)', 'USDT (ERC20)',
        'Bitcoin', 'Ethereum', 'PayPal', 'GCash', 'M-Pesa', 'Paytm', 'bKash',
    ];

    /**
     * Withdrawal statuses shown on a system withdrawal line.
     */
    public const WITHDRAWAL_STATUSES = ['PROCESSING', 'PENDING'];

    /**
     * Build the "*NEW PENDING WITHDRAWAL*" blob exactly as it appears in the
     * room.
     */
    public static function withdrawalBlob(string $country, float $amount, string $method, string $status): string
    {
        return "*NEW PENDING WITHDRAWAL*\n\n"
            ."*🏳️Country:* {$country}\n"
            ."*⏳Status:* {$status}\n"
            .'*💰Amount:* $'.number_format($amount, 2)."\n"
            ."*Ⓜ️Method:* {$method}\n"
            .'*⚠️Account Status:* VERIFIED';
    }
}
