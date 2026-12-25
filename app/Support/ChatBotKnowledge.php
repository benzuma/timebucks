<?php

namespace App\Support;

/**
 * The chat assistant's own lines for TimeBucks, in English.
 *
 * This is the only place the assistant's wording is authored. Every line is
 * written here once, as a handful of paraphrases per topic, so that two members
 * asking the same thing do not read the same sentence: the engine
 * (App\Support\ChatBot) picks one wording per member and translates it into the
 * member's own language on the way out.
 *
 * There are two assistants, and they do not know the same things. The first
 * ("Bot 1") meets a member before any withdrawal on the account; the second
 * meets a member once a withdrawal exists. Each keeps its own bank of answers
 * below — beforeWithdrawal() and afterWithdrawal() — so teaching one of them
 * something never leaks it into the other. The second assistant's bank is left
 * as a scaffold here; the first, which is the persona that is live, carries the
 * whole site knowledge.
 *
 * The greetings, and the words around the human hand-off (the offer, the button
 * label, the line recorded when a member asks for a person, and the notice that
 * follows that request), are shared: a hello is answered the same way whichever
 * assistant is speaking, and none of the hand-off lines answers a question.
 *
 * Adding a topic to beforeWithdrawal() (with its routing words in
 * beforeWithdrawalWords()) is enough to teach the matching assistant about it,
 * with no change to the engine.
 */
class ChatBotKnowledge
{
    /** The topic a brand-new ticket opens with. */
    public const OPENING_TOPIC = 'greeting';

    /**
     * Every greeting topic: the plain one plus the three that answer a member
     * who greets by the time of day. A reply on any of these already is a
     * greeting, so the opening line is never said on top of it.
     */
    public const GREETING_TOPICS = ['greeting', 'greeting_morning', 'greeting_afternoon', 'greeting_evening'];

    /** The topic used when nothing more specific matches. */
    public const FALLBACK_TOPIC = 'fallback';

    /**
     * The greeting that fits the hour of the day (0-23). Used for the line that
     * opens a brand-new ticket, so the assistant meets the member in kind even
     * when their first message is a question rather than a hello.
     */
    public static function greetingTopicForHour(int $hour): string
    {
        if ($hour < 12) {
            return 'greeting_morning';
        }

        if ($hour < 17) {
            return 'greeting_afternoon';
        }

        return 'greeting_evening';
    }

    /**
     * Words both assistants say the same way: the greetings that open a
     * conversation and answer a hello, and the lines around the human hand-off.
     * None of these depends on the account's state, so both assistants read
     * them identically. The site's own contact links live in the
     * before-withdrawal bank instead (see contact_support), because a member who
     * has not withdrawn is the one who asks how to reach us.
     *
     * @return array<string, array<int, string>>
     */
    public static function shared(): array
    {
        return [
            // The greeting: the line that opens a new conversation and the
            // answer to a member who simply says hello. Shared, so a hello is
            // met the same way before and after a withdrawal.
            'greeting' => [
                "Hello and welcome. I'm the support assistant on this chat, here for anything to do with your TimeBucks account. What can I do for you?",
                "Hi there! You're chatting with the support assistant. Tell me what you need and I'll take care of it right away.",
                "Hey, good to see you. I'm the assistant looking after this conversation. Ask me anything and I'll help however I can.",
                "Welcome to TimeBucks support. I'm the support assistant here to help you with your account and your earnings. What can I do for you today?",
            ],

            // A member who greets by the time of day is answered in kind, so a
            // "good morning" is met with a morning greeting of its own.
            'greeting_morning' => [
                "Good morning! I'm the support assistant, and I hope your day is off to a good start. What can I help you with?",
                "Good morning, and welcome. I'm the support assistant here, so go ahead and tell me what you need.",
                "Morning! You've reached the support assistant. Whatever brought you here, I'm glad to help. What's on your mind?",
            ],

            'greeting_afternoon' => [
                "Good afternoon! I'm the support assistant, and I'm glad you stopped by. How can I help you today?",
                "Good afternoon, and welcome. I'm the support assistant on this chat. Tell me what you need and I'll sort it out.",
                "Good afternoon! You're chatting with the support assistant. Ask away and I'll help however I can.",
            ],

            'greeting_evening' => [
                "Good evening! I'm the support assistant, and you're welcome here. What can I do for you tonight?",
                "Good evening, and welcome. I'm the support assistant here. Let me know what you need and I'll help right away.",
                "Good evening! You've reached the support assistant. Tell me what's on your mind and I'll take care of it.",
            ],

            // A member asking after the assistant rather than asking a question:
            // answer the greeting, then invite theirs.
            'how_are_you' => [
                "I'm doing well, thank you for asking, and I'm here and ready to help. What can I do for you?",
                "All good here, thanks for asking! Tell me what you need and I'll help right away.",
                "I'm well, thanks. Glad to be of help. What can I do for you today?",
            ],

            // A member who only asks for help, with nothing more specific to go
            // on. A plain offer, and an invitation to say what it is.
            'help' => [
                "I'm here to help, so just tell me what you need. Describe what you're trying to do or where you've got stuck, and I'll take you through it step by step.",
                "Of course, I can help with that. Let me know what you need a hand with and I'll guide you through it from here.",
                "Happy to help. Go ahead and tell me what it is you need, or where it isn't working, and I'll walk you through it.",
            ],

            // A member asking how to contact or reach us is already where they
            // need to be. The answer sends them nowhere else: the assistant
            // handles every issue itself in this chat.
            'contact_here' => [
                "You're already in the right place. I'm the support assistant and I take care of every issue right here in this chat. Just write your question and I'll sort it out for you straight away.",
                "There's no need to go anywhere else: I'm the support assistant, and everything is handled here. Tell me what you need and I'll sort it out right here and now.",
                "You've reached support already. I'm the support assistant and I deal with every issue myself in this chat. Send me your question and I'll take care of it.",
            ],

            // Appended on and after the tenth assistant reply, alongside the
            // button that hands the conversation to a person.
            'human_offer' => [
                "If you'd rather talk to a real person, press the button below and a support agent will take over.",
                "Need a hand from someone on our team? Tap the button below and an agent will step in for you.",
                "You can bring a human into this chat whenever you like — just use the button below and an agent will join.",
            ],

            // The label on that button.
            'human_button' => [
                "Talk to our team",
                "Get human help",
                "Connect with an agent",
            ],

            // Recorded as the member's own message when they press the button.
            'human_requested' => [
                "I'd like to speak with a human support agent, please.",
                "Please connect me with a member of the support team.",
                "I'd prefer to talk to a person from support.",
            ],

            // Said once the member has asked for a person: the request is in,
            // someone is on the way, and the member can sharpen their question
            // so the agent can follow it.
            'human_requested_notice' => [
                "Thanks, I've asked a member of our support team to join this chat. A live person will be with you soon. In the meantime, please send one clear, detailed question so the agent can pick it up straight away.",
                "Got it. I've requested a human agent for you, and someone will attend to you shortly. Go ahead and write your question out in as much detail as you can, so the agent can follow along.",
                "Your request for a live agent is in, and a member of the team will be with you as soon as possible. To help them get started, please send a well-detailed question.",
            ],

            // Said while the assistant writes a fresh answer to a question none
            // of its topics covers yet.
            'looking_up' => [
                "Let me look that up for you. One moment while I find the exact answer.",
                "Good question. Give me a moment to check the details and I'll answer properly.",
                "I'm checking that for you now. Bear with me a moment and I'll come back with the answer.",
            ],

            // Said when the search window has passed with no answer written: the
            // assistant steps back and a live agent takes the issue on.
            'live_followup' => [
                "I'm taking longer than I'd like to pin this down, so I've passed it to a live agent. A member of our support team will look into your issue and come back to you with the answer.",
                "I don't want to keep you waiting on me, so I've handed this to a live agent. Someone from the support team will look into your issue and get back to you.",
                "Since I can't give you a firm answer right away, I've opened this up to a live agent. A member of the team will review your issue and reply with the answer.",
            ],

            // Appended when a member has asked the very same thing several times
            // with nothing settling it: an invitation to send a screenshot of
            // what they see, so the answer can be read from the screen itself.
            'screenshot_offer' => [
                "If it's easier, send a screenshot of what you're seeing and I'll read it and take it from there.",
                "Feel free to attach a screenshot of the screen you're on, and I'll look at it and help you from there.",
                "A screenshot of what you see on your side would help me pin this down — attach one and I'll take it from there.",
            ],
        ];
    }

    /**
     * Everything the given assistant can say, with a few paraphrases each.
     *
     * The assistant's own bank takes precedence; the shared greetings and
     * hand-off words fill in the topics it does not define. The second
     * assistant also inherits the first assistant's bank as a last resort, so
     * the site-wide answers stay available to a member who has already
     * withdrawn.
     *
     * @param  int|null  $persona
     * @return array<string, array<int, string>>
     */
    public static function topics(?int $persona = null): array
    {
        $after = self::isAfterWithdrawal($persona);

        $own = $after ? self::afterWithdrawal() : self::beforeWithdrawal();

        $bank = $own + self::shared();

        if ($after) {
            $bank += self::beforeWithdrawal();
        }

        return $bank;
    }

    /**
     * Keywords that route a member's message to a topic, for the given
     * assistant. Each assistant routes on its own words, so a keyword that
     * belongs to one of them never reaches the other. Each entry is a
     * comma-separated list of the words and phrases a member would type; the
     * engine splits it and scores the match.
     *
     * @param  int|null  $persona
     * @return array<string, string> topic => comma-separated keywords
     */
    public static function topicWords(?int $persona = null): array
    {
        return self::isAfterWithdrawal($persona)
            ? self::afterWithdrawalWords()
            : self::beforeWithdrawalWords();
    }

    /* ------------------------------------------------------------------ */
    /* The first assistant — before any withdrawal                          */
    /* ------------------------------------------------------------------ */

    /**
     * The site's own knowledge, in the first assistant's words.
     *
     * @return array<string, array<int, string>>
     */
    private static function beforeWithdrawal(): array
    {
        // The pages a member can be pointed to. Each is the one place for the
        // thing it does, so an answer never sends a member hunting.
        $withdraw = 'https://timebucksad.com/withdraw';
        $membership = 'https://timebucksad.com/withdraw-membership';
        $friends = 'https://timebucksad.com/friends';
        $invoice = 'https://timebucksad.com/invoice';
        $tracking = 'https://timebucksad.com/withdrawal-tracking';
        $card = 'https://timebucksad.com/credit-card-withdrawal';
        $transactions = 'https://timebucksad.com/transactions';
        $profile = 'https://timebucksad.com/profile';
        $chatroom = 'https://timebucksad.com/chatroom';
        $multihelp = 'https://timebucksad.com/multihelp-center';
        $tickets = 'https://timebucksad.com/support/tickets';
        $telegram = 'https://T.me/ethancranches';
        $messenger = 'https://m.me/61584112195152';
        $register = 'https://timebucksad.com/register';

        return [
            // Said when the member writes in and there is nothing more specific
            // for the engine to answer with yet.
            'fallback' => [
                "Thanks for your message, I've noted it. If it needs a person, one of our team will pick it up. In the meantime, ask me anything else about your account or your earnings and I'll help where I can.",
                "Got it. If there's more you'd like to add, keep going, because I'll help with what I can and the team will see everything you've written.",
                "Thanks, I have that. Anything else on your mind about your account or a withdrawal? I'm here to help.",
            ],

            // ---- What the site is and how to earn ----

            // "What is this site?" / "how do I earn here?"
            'watch_and_earn' => [
                "TimeBucks is a site where members earn by watching paid videos. Open your dashboard, and the videos you can watch for pay are on the home page. Play them and your earnings add up as you watch.",
                "You earn here by watching the paid videos. The videos are on your dashboard home, and the payment for each minute you watch is credited to your balance as you go.",
                "The way to earn on TimeBucks is to watch the paid videos on your dashboard home page. Each video pays you for the time you spend watching it.",
                "Open the home page of your dashboard and you'll find the videos you can watch for money. Watching them is how your balance grows here.",
            ],

            // "How much do I earn?" / "what is the rate?"
            'earn_rate' => [
                "Watching pays 0.75 USD for every minute you watch, so your balance grows as you keep watching. Across your account, the total your earnings can reach is up to 100,000 USD.",
                "Each minute of watching is paid at 0.75 USD. Keep watching and the earnings build up; the overall total you can reach on your account is up to 100,000 USD.",
                "The rate is 0.75 USD per minute watched, and the total your earnings can reach is up to 100,000 USD.",
            ],

            // ---- Getting paid ----

            // "How do I withdraw?" / "where do I get paid?"
            'how_to_withdraw' => [
                "To withdraw, open the Withdraw page from your dashboard at {$withdraw}. Choose your payout method, fill in the details it asks for, enter the amount and submit your request.",
                "Withdrawing is done on the Withdraw page at {$withdraw}: pick a method from the list, give the payout details for it, type the amount you want and send it in.",
                "Go to {$withdraw} to withdraw. Select one of the methods shown, complete the fields, enter the amount and submit; your request is handled from there.",
            ],

            // "When can I withdraw?" — the comments count and the balance.
            'when_i_can_withdraw' => [
                "You can withdraw once two things on your account are met: your comments count has reached 10, and your balance has reached 750 USD. When both are true, the withdrawal can go through.",
                "The conditions to withdraw are a comments count of 10 and a balance of 750 USD. Once your comments reach 10 and your balance reaches 750 USD, you are able to withdraw.",
                "Withdrawing needs your comment count at 10 and your balance at 750 USD. Reach both and you can proceed with a withdrawal.",
            ],

            // "What are the requirements?" — the invited friends and the
            // referral watch time.
            'minimum_requirements' => [
                "To fully qualify, two further requirements apply: you invite 15 friends, and those referrals together watch 1,500 minutes. Meeting all the requirements is what fully qualifies your account.",
                "The full requirements are 15 invited friends and 1,500 minutes of watch time from those referrals. With those in place, along with your comments and your balance, your account is fully qualified.",
                "Full qualification means 15 people you invited and 1,500 minutes of watching from those referrals. Together with the comments count and the balance, that is everything the requirements ask for.",
            ],

            // ---- The team and referrals ----

            // "How do I invite friends?" / "where is my team?"
            'referral_team' => [
                "You invite friends with your own referral link, and whoever registers through it joins your team. Your team page is at {$friends}, where you can see everyone you have brought in; you currently have :invites invited friends.",
                "To build your team, send your personal referral link to friends and have them sign up through it. Your own link is :referral_link. Everyone you invite is listed on your team page at {$friends}.",
                "Invite friends using your own referral link, and each sign-up through it joins your team. Your team page at {$friends} shows who you have brought in, and your current invited count is :invites.",
            ],

            // "Do I get a commission from referrals?"
            'referral_commission' => [
                "Yes, the referral commission is paid. When the friends you invite earn by watching, you receive a commission on their activity, credited to your account.",
                "Referral commission is paid to you: once your invited friends start earning from watching, your share is credited automatically.",
                "The commission on your referrals is paid. As the friends on your team earn by watching, the commission is added to your balance.",
            ],

            // ---- Account categorization ----

            // "Why is my watching limited?" / "how do I choose a plan?"
            'choose_a_plan' => [
                "An account that is not yet categorized is limited to 50 minutes of watching a day. To lift that, choose your withdrawal class on the membership page at {$membership}.",
                "Until you categorize your account, you can watch up to 50 minutes a day. Categorizing is done by choosing a withdrawal class at {$membership}.",
                "If your account has not been categorized, the daily watching limit is 50 minutes. Go to {$membership} and choose the withdrawal class that suits you to categorize it.",
            ],

            // ---- Tax ----

            // "Is there a tax?" / "how is it paid?"
            'tax_overview' => [
                "A 4% tax applies to the withdrawal total. It is paid on the tax page at {$invoice}.",
                "Withdrawals carry a 4% tax on the total, and you settle it on the tax page at {$invoice}.",
                "There is a 4% tax on the total you withdraw. It is paid on the tax page at {$invoice}.",
            ],

            // ---- Following a withdrawal ----

            'withdrawal_tracking' => [
                "You can follow each stage of a withdrawal at {$tracking}, where its progress through the stages is shown.",
                "The stages of your withdrawal are shown on the tracking page at {$tracking}. Open it to see how far along the request has come.",
                "To see where a withdrawal has reached, use the tracking page at {$tracking}; it lists the stages as they are passed.",
            ],

            // "Can I withdraw to a card?"
            'card_withdrawal' => [
                "Withdrawing to a credit or debit card is handled on the card withdrawal page at {$card}.",
                "If you want your payout on a card, the credit and debit card withdrawal page is at {$card}.",
                "For card payouts, use the credit or debit card withdrawal page at {$card}.",
            ],

            // "Which methods can I use?" — they depend on the country.
            'payment_methods_scope' => [
                "The payment methods open to you depend on your country, and the ones you can use are shown on the Withdraw page at {$withdraw}.",
                "Which methods you can withdraw with varies by country. Open the Withdraw page at {$withdraw} and the methods for your country are listed there.",
                "The methods differ from country to country; the ones available to you appear on the Withdraw page at {$withdraw}.",
            ],

            // "Where can I see my history?"
            'transactions_page' => [
                "Your transactions and history are on the transactions page at {$transactions}, where you can review your activity and past entries.",
                "To see your history, open the transactions page at {$transactions}; it lists your transactions and their details.",
                "Your transaction history lives at {$transactions}. Open it to review what has come and gone on your account.",
            ],

            // ---- Profile and verification ----

            'profile_kyc' => [
                "Your profile, and the identity verification section, are on your profile page at {$profile}. Open it to update your details or to start verification.",
                "Profile settings and identity verification are both on your profile page at {$profile}. Go there to change your details or to complete the verification form.",
                "To manage your profile or to do your identity verification, open {$profile}; the profile and its verification section are both there.",
            ],

            // ---- The live room ----

            'chatroom_help' => [
                "There is a live chatroom at {$chatroom} where members talk in real time. Open it to join the conversation.",
                "The live room is the chatroom at {$chatroom}. You can drop in and chat with other members there.",
                "You can join the live room at {$chatroom}; it is open for live conversations between members.",
            ],

            // ---- Help that has not arrived ----

            // "My withdrawal has not arrived." — book help.
            'multihelp_help' => [
                "If a withdrawal has not arrived, you can book help at the MultiHelp Center at {$multihelp}. Open it and book an appointment for your case.",
                "For a withdrawal that has not come through, book help on the MultiHelp Center page at {$multihelp}.",
                "When a withdrawal has not arrived, the place to book help is the MultiHelp Center at {$multihelp}. Open it and book.",
            ],

            // ---- Reaching support ----

            'contact_support' => [
                "You can reach support in a few ways. Open a support ticket right here at {$tickets}, since this chat is the ticket itself. You can also message our Telegram care line at {$telegram}, our Facebook Messenger at {$messenger}, or join the live chatroom at {$chatroom}.",
                "To contact support, write here on the support ticket at {$tickets}, which is this chat. You can also reach us on Telegram at {$telegram}, on Facebook Messenger at {$messenger}, or in the live chatroom at {$chatroom}.",
                "There are several ways to reach us: a support ticket at {$tickets} (this chat), Telegram care at {$telegram}, Facebook Messenger at {$messenger}, and the live chatroom at {$chatroom}.",
            ],

            // ---- Account and login ----

            'account_help' => [
                "For account and login help, you can reset your password from the sign-in page: use the Forgot password link and follow the email. If you are still stuck signing in, tell me what happens when you try and I'll help you through it.",
                "If you cannot sign in, use the Forgot password link on the sign-in page to set a new password from the email we send. For anything else about your account, write it here and I'll help.",
                "Login and account problems are handled here. Reset your password through the Forgot password link at sign-in, or tell me what is going wrong and I'll take you through it.",
            ],

            'register_help' => [
                "You can create an account on the registration page at {$register}. Fill in your details, confirm your email and you are set up.",
                "To register, open {$register}, enter your details, choose a password and submit; your account is created right away.",
                "Signing up is done at {$register}. Complete the form and you join TimeBucks in a moment.",
            ],

            'language_help' => [
                "TimeBucks supports many languages, so write to me in whichever language you are most comfortable with. The site can show its pages in your language too.",
                "You can use the site in many languages. The interface supports them, and I can read what you write whichever language you choose.",
                "The platform works with many languages. Pick the language you prefer for the site, and feel free to message me in it.",
            ],
        ];
    }

    /**
     * The routing words for the first assistant. Each entry sends the member's
     * own phrasing to the matching answer in beforeWithdrawal(); the answer is
     * then translated into the member's language on the way out, so the member
     * reads it in their own tongue whichever words they wrote in.
     *
     * @return array<string, string>
     */
    public static function beforeWithdrawalWords(): array
    {
        return [
            // ---- Greetings (shared with the second assistant) ----
            'greeting' => 'hello, hi, hey, hi there, hey there, hello there, good day, greetings, hiya, heya, hola, bonjour, hallo, ciao, oi, halo',
            'greeting_morning' => 'morning, good morning, goodmorning, morning to you, top of the morning',
            'greeting_afternoon' => 'afternoon, good afternoon, goodafternoon, afternoon to you',
            'greeting_evening' => 'evening, good evening, goodevening, night, good night, evening to you',
            'how_are_you' => 'how are you, how are you doing, how you doing, how are you today, how is it going, hows it going, how are things, whats up, what is up, whats good, sup, how do you do',

            // A plain ask for help, with nothing more specific to go on.
            'help' => 'help, help me, help me please, please help, please help me, i need help, i need your help, i need some help, can you help me, can you help, could you help me, i need assistance, need assistance, i need some assistance, assist me, kindly assist, i need support, i need your support, i need a hand, customer support, i need help with something',

            // A member asking how to contact or reach us — answered from the
            // top of the bank (see contact_here), which sends them nowhere else.
            'contact_here' => 'how to contact you, how can i contact you, how do i contact you, how to contact us, how can i contact us, how does one contact you, i want to contact you, how to reach you, how can i reach you, how do i reach you, how to reach us, how can i reach us, reach out to you, how do i get in touch, how can i get in touch, how to get in touch, get in touch, get in touch with you, your contact, your contact details, what is your contact, your number, contact number, do you have a phone number, what is your email',

            // ---- What the site is and how to earn ----
            'watch_and_earn' => 'what is timebucks, what is this site, what is this website, what is this platform, how do i earn, how to earn, how do i make money, how to make money, how do i earn money, how does this work, how does timebucks work, what can i do here, where do i earn, how do i get paid on timebucks, watch videos to earn, paid videos, watch and earn, where are the videos, where do i watch videos, how do i watch videos, how do i start earning, how do i begin earning',
            'earn_rate' => 'how much do i earn, how much per minute, how much per video, what is the rate, earning rate, pay rate, how much for watching, how much can i earn, how much can i make, how much will i earn, total earnings, maximum earnings, how much per minute do i get, how much do videos pay, what is the earning rate, how much do i get per minute',

            // ---- Getting paid ----
            'how_to_withdraw' => 'how do i withdraw, how to withdraw, how do i make a withdrawal, how to make a withdrawal, how do i cash out, how to cash out, withdraw my money, i want to withdraw, i would like to withdraw, withdrawal process, how does withdrawal work, how does withdrawing work, how do i request a withdrawal, steps to withdraw, where do i withdraw, how do i take my money out, how do i get my money out',
            'when_i_can_withdraw' => 'when can i withdraw, when am i able to withdraw, when can i cash out, when can i withdraw my money, conditions to withdraw, how do i qualify to withdraw, when do i qualify, what do i need to withdraw, requirements to withdraw, when is withdrawal possible, can i withdraw yet, how many comments to withdraw, comment requirement, comments needed to withdraw, balance to withdraw, when can i start withdrawing, how many comments do i need',
            'minimum_requirements' => 'minimum requirements, what are the requirements, full requirements, what do i need to qualify, how many friends do i need, how many invites do i need, how many people do i invite, 15 friends, 1500 minutes, 1,500 minutes, referral minutes, referral watch time, watch time requirement, requirements to qualify, what is required to qualify, how to fully qualify, qualification requirements, how do i fully qualify',

            // ---- The team and referrals ----
            'referral_team' => 'referral link, my referral link, invite friends, invite link, refer friends, how do i invite, how to invite friends, how do i invite my friends, my team, team page, referrals, refer a friend, build my team, my referrals, invited friends, where is my team, how do i refer, how do i build my team, my invite link',
            'referral_commission' => 'referral commission, do i get commission, how does commission work, commission on referrals, do i earn from referrals, earn from my team, referral earnings, commission paid, do i get a commission, how is commission paid',

            // ---- Account categorization ----
            'choose_a_plan' => 'categorize my account, categorise my account, categorize, categorise, categorization, categorisation, choose a plan, choose a class, withdrawal class, withdraw class, choose membership, membership plan, 50 minutes a day, daily limit, account limit, how do i categorize my account, my account is not categorized, limit of 50 minutes, why is my limit 50 minutes, why can i only watch 50 minutes',

            // ---- Tax ----
            'tax_overview' => 'tax, taxes, the 4% tax, 4 percent tax, how much tax, do i pay tax, tax on withdrawal, tax on my withdrawal, how is tax paid, where do i pay tax, tax page, tax percentage, withdrawal tax, is there a tax',

            // ---- Following a withdrawal ----
            'withdrawal_tracking' => 'track my withdrawal, withdrawal tracking, track withdrawal, track my withdrawal status, where is my withdrawal, withdrawal status, withdrawal stage, stages of my withdrawal, follow my withdrawal, withdrawal progress, how do i track my withdrawal, check my withdrawal',
            'card_withdrawal' => 'credit card withdrawal, debit card withdrawal, card withdrawal, withdraw to card, withdraw to my card, card payout, withdraw to my credit card, withdraw to my debit card, can i withdraw to my card, can i withdraw to a card',
            'payment_methods_scope' => 'payment methods, which methods, what methods, withdrawal methods, payout methods, methods available, what methods can i use, which methods can i use, how can i get paid, methods by country, does it vary by country, what payment options, available payment methods',
            'transactions_page' => 'transactions, my transactions, transaction history, my history, payment history, withdrawal history, my records, where are my transactions, my activity, where can i see my history',

            // ---- Profile and verification ----
            'profile_kyc' => 'my profile, profile page, identity verification, kyc, verify my identity, identity check, verification, where is my profile, edit my profile, verify my account, my identity, how do i verify my account',

            // ---- The live room ----
            'chatroom_help' => 'chatroom, chat room, live room, the room, where is the chatroom, join the chatroom, live chatroom, where do members chat, is there a chatroom',

            // ---- Help that has not arrived ----
            'multihelp_help' => 'multihelp, multi help, multihelp center, book help, book an appointment, my withdrawal has not arrived, withdrawal has not arrived, i did not receive my withdrawal, withdrawal not arrived, i have not received my withdrawal, need help with my withdrawal, book a meeting',
            'contact_support' => 'contact support, how do i contact support, how do i reach support, how to reach support, reach your team, contact your team, telegram, messenger, facebook, support ticket, open a ticket, open a support ticket, how do i open a ticket, how to open a ticket, do you have telegram, do you have a messenger, do you have facebook, is there a telegram, is there a messenger, is there facebook, support channels, other ways to contact you, other ways to reach you, message you on telegram, message you on facebook',

            // ---- Account and login ----
            'account_help' => 'forgot my password, forgot password, reset my password, reset password, change my password, cannot log in, cant log in, cannot sign in, cant sign in, login problem, sign in problem, account problem, problem with my account, help me log in, help me sign in, i am locked out, locked out of my account',
            'register_help' => 'how do i register, how to register, how do i sign up, how to sign up, how do i create an account, how to create an account, how do i open an account, registration, sign up, create an account, how do i join, how to join, make an account, new account',
            'language_help' => 'language, languages, change language, set language, my language, which languages, what languages, do you support my language, can i use my language, is it in my language, language support, translation, another language',
        ];
    }

    /* ------------------------------------------------------------------ */
    /* The second assistant — once a withdrawal exists (scaffold)           */
    /* ------------------------------------------------------------------ */

    /**
     * SCAFFOLD ONLY. The second assistant's bank is left minimal here; the
     * before-withdrawal bank is inherited as a last resort (see topics()), so
     * the site-wide answers still reach a member who has withdrawn. Only the
     * fallback placeholder is defined for now.
     *
     * @return array<string, array<int, string>>
     */
    public static function afterWithdrawal(): array
    {
        return [
            'fallback' => [
                "Thanks for the message, I've noted it. If it needs a person, one of our team will pick it up shortly.",
                "Got it. Keep going if there is more you'd like to add, and the team will see everything you have written.",
                "Thanks, I have that. Ask me anything else and I'll help where I can.",
            ],
        ];
    }

    /**
     * SCAFFOLD ONLY. No routing words are defined for the second assistant yet,
     * so its messages fall through to the inherited site knowledge.
     *
     * @return array<string, string>
     */
    public static function afterWithdrawalWords(): array
    {
        return [];
    }

    /**
     * Whether the given persona is the after-withdrawal assistant. Persona 1 is
     * the before-withdrawal assistant; persona 2 and above meet a member who
     * has a withdrawal on the account.
     */
    public static function isAfterWithdrawal(?int $persona): bool
    {
        return ($persona ?? 0) >= 2;
    }
}
