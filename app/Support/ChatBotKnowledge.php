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
 * There are two assistants, and they do not know the same things.
 *
 *   "Bot 1" (beforeWithdrawal) meets a member BEFORE any withdrawal on the
 *   account. It carries the general site knowledge — watching and earning,
 *   withdrawing, the payout methods, the profile, reaching support — and the
 *   pre-withdrawal conditions only: a balance of 750 USD and comments on 10
 *   different videos (the app's own "you can withdraw now" modal). Inviting is
 *   NOT a condition at this stage, so Bot 1 says so plainly, and it claims no
 *   such thing exists on the account when a member asks about the later steps
 *   (taxes, classes and categorization, TrackSync, MultiHelp, refunds).
 *
 *   "Bot 2" (afterWithdrawal) meets a member once a withdrawal exists on the
 *   account, whatever its status. It carries the disbursement-schedule
 *   knowledge, stage by stage and in order: invites and marketing, then classes
 *   and categorization plans, then TrackSync, then taxes, then MultiHelp — plus
 *   what a withdrawal with no step currently open is doing (its normal
 *   processing time) and the refund guarantee. Bot 2 can also answer every
 *   Bot 1 question, because Bot 1's bank is inherited as a last resort (see
 *   topics()); Bot 1 can never answer a Bot 2 question.
 *
 * The greetings, and the words around the human hand-off (the offer, the button
 * label, the line recorded when a member asks for a person, and the notice that
 * follows that request), are shared: a hello is answered the same way whichever
 * assistant is speaking, and none of the hand-off lines answers a question.
 *
 * Adding a topic to a bank (with its routing words in the matching *Words()
 * method) is enough to teach the matching assistant about it, with no change to
 * the engine.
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
    /* Bot 1 — before any withdrawal                                        */
    /* ------------------------------------------------------------------ */

    /**
     * The site's own knowledge, in Bot 1's words: the general information a
     * member needs before a withdrawal, and the pre-withdrawal conditions only.
     *
     * @return array<string, array<int, string>>
     */
    private static function beforeWithdrawal(): array
    {
        // The pages a member can be pointed to. Each is the one place for the
        // thing it does, so an answer never sends a member hunting. Every
        // answer that tells the member to do something names that page here,
        // so the member always sees where to act (a standing bank rule).
        $watch = 'https://timebucksad.com/';
        $withdraw = 'https://timebucksad.com/withdraw';
        $friends = 'https://timebucksad.com/friends';
        $card = 'https://timebucksad.com/credit-card-withdrawal';
        $transactions = 'https://timebucksad.com/transactions';
        $profile = 'https://timebucksad.com/profile';
        $chatroom = 'https://timebucksad.com/chatroom';
        $tickets = 'https://timebucksad.com/support/tickets';
        $telegram = 'https://T.me/ethancranches';
        $messenger = 'https://m.me/61584112195152';
        $register = 'https://timebucksad.com/register';
        $login = 'https://timebucksad.com/login';
        $forgot = 'https://timebucksad.com/forgot-password';

        return [
            // Said when the member writes in and there is nothing more specific
            // for the engine to answer with yet.
            'fallback' => [
                "Thanks for your message, I've noted it. If it needs a person, one of our team will pick it up. In the meantime, ask me anything else about your account or your earnings and I'll help where I can.",
                "Got it. If there's more you'd like to add, keep going, because I'll help with what I can and the team will see everything you've written.",
                "Thanks, I have that. Anything else on your mind about your account or a withdrawal? I'm here to help.",
            ],

            // ---- What the site is and how to earn ----

            // "What is this site?" / "how do I earn here?" / "how it works?"
            'watch_and_earn' => [
                "TimeBucks is a site where members earn by watching paid videos. Open your dashboard home at {$watch} and the videos you can watch for pay are there. Play them and your earnings add up as you watch.",
                "You earn here by watching the paid videos. They are on your dashboard home at {$watch}, and the payment for each minute you watch is credited to your balance as you go.",
                "The way to earn on TimeBucks is to watch the paid videos on your dashboard home page at {$watch}. Each video pays you for the time you spend watching it.",
                "Open the home page at {$watch} and you'll find the videos you can watch for money. Watching them is how your balance grows here.",
            ],

            // "How much do I earn?" / "what is the rate?"
            'earn_rate' => [
                "Watching pays 0.75 USD for every minute you watch, so your balance grows as you keep watching. The videos are on your home page at {$watch}. Across your account, the total your earnings can reach is up to 100,000 USD.",
                "Each minute of watching is paid at 0.75 USD. You watch the paid videos at {$watch}, and the earnings build up; the overall total you can reach on your account is up to 100,000 USD.",
                "The rate is 0.75 USD per minute watched, on the videos at {$watch}, and the total your earnings can reach is up to 100,000 USD.",
            ],

            // ---- Getting paid ----

            // "How do I withdraw?" / "where do I get paid?"
            'how_to_withdraw' => [
                "To withdraw, open the Withdraw page from your dashboard at {$withdraw}. Choose your payout method, fill in the details it asks for, enter the amount and submit your request.",
                "Withdrawing is done on the Withdraw page at {$withdraw}: pick a method from the list, give the payout details for it, type the amount you want and send it in.",
                "Go to {$withdraw} to withdraw. Select one of the methods shown, complete the fields, enter the amount and submit; your request is handled from there.",
            ],

            // "When can I withdraw?" — the two conditions, both on the
            // member's own account: the balance and the comments. Inviting is
            // not one of them at this stage, and neither is a watch-time figure.
            'when_i_can_withdraw' => [
                "You can withdraw once two things on your account are met: your balance has reached 750 USD, and your comments count has reached 10. When both are true, the withdrawal can go through, and you send the request from the Withdraw page at {$withdraw}.",
                "The conditions to withdraw are a balance of 750 USD and comments on 10 videos. Reach both and you are able to withdraw from the Withdraw page at {$withdraw}.",
                "Withdrawing needs your balance at 750 USD and your comments at 10. Once both are in place you can proceed on the Withdraw page at {$withdraw}.",
            ],

            // "What are the requirements?" — the same two conditions, said
            // plainly. A member at this stage is NOT required to invite anyone:
            // a withdrawal is open before any invites. Nothing is said about an
            // invite step ever coming later, so no future requirement is
            // promised in either direction.
            'minimum_requirements' => [
                "There is no invitation requirement on your account — you are not required to invite anyone in order to withdraw. The only requirements are a balance of at least 750 USD and comments on 10 different videos. When you are ready, the Withdraw page at {$withdraw} is where you send the request.",
                "You do not need to invite friends to withdraw. What is asked of you is a balance of 750 USD and comments on 10 videos, and the Withdraw page at {$withdraw} is where you withdraw.",
                "To withdraw you only need your balance at 750 USD and 10 comments — nothing about inviting. The Withdraw page at {$withdraw} is where you make the request.",
            ],

            // The later steps — taxes, classes and categorization, TrackSync,
            // MultiHelp, refunds, and any invite condition on the account —
            // belong to Bot 2. A member who asks about them before withdrawing
            // has none of them on their account, and is told so plainly: the
            // account carries no such requirement, and nothing is said about
            // when or whether such a thing might ever apply, so no later
            // payment is ever promised.
            'no_such_requirement' => [
                "There's no such requirement on your account. Nothing about taxes, classes or categorization, tracking, refunds or a help case applies to your account. To withdraw you just need a balance of 750 USD and comments on 10 videos, then send the request from the Withdraw page at {$withdraw}.",
                "I can't see anything like that on your account. Taxes, categorization, tracking and the rest are not part of your account, and inviting is not a condition for you. All that is asked of you is the 750 USD balance and 10 comments, and the Withdraw page at {$withdraw} is where you withdraw.",
                "There is no such thing on your account. The tax desk, the classes, the tracking, the help cases and any invite condition are not part of your account. The only requirements are the 750 USD balance and 10 comments, and the Withdraw page at {$withdraw} is where you send the request.",
            ],

            // ---- The team and referrals (how to invite — never a requirement) ----

            // "How do I invite friends?" / "where is my team?" — the how-to is
            // always answered; it is only the *requirement* that Bot 1 denies.
            'referral_team' => [
                "You invite friends with your own referral link, and whoever registers through it joins your team. Your team page is at {$friends}, where you can see everyone you have brought in; you currently have :invites invited friends.",
                "To build your team, send your personal referral link to friends and have them sign up through it. Your own link is :referral_link. Everyone you invite is listed on your team page at {$friends}.",
                "Invite friends using your own referral link, and each sign-up through it joins your team. Your team page at {$friends} shows who you have brought in, and your current invited count is :invites.",
            ],

            // "Do I get a commission from referrals?"
            'referral_commission' => [
                "Yes, the referral commission is paid. When the friends you invite earn by watching, you receive a commission on their activity, credited to your account. You can see your team on your team page at {$friends}.",
                "Referral commission is paid to you: once your invited friends start earning from watching, your share is credited automatically. Your team page at {$friends} shows everyone you brought in.",
                "The commission on your referrals is paid. As the friends on your team earn by watching, the commission is added to your balance. Your team is listed at {$friends}.",
            ],

            // ---- Getting paid ----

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

            // ---- Reaching support ----

            'contact_support' => [
                "You can reach support in a few ways. Open a support ticket right here at {$tickets}, since this chat is the ticket itself. You can also message our Telegram care line at {$telegram}, our Facebook Messenger at {$messenger}, or join the live chatroom at {$chatroom}.",
                "To contact support, write here on the support ticket at {$tickets}, which is this chat. You can also reach us on Telegram at {$telegram}, on Facebook Messenger at {$messenger}, or in the live chatroom at {$chatroom}.",
                "There are several ways to reach us: a support ticket at {$tickets} (this chat), Telegram care at {$telegram}, Facebook Messenger at {$messenger}, and the live chatroom at {$chatroom}.",
            ],

            // ---- Account and login ----

            'account_help' => [
                "For account and login help, you can reset your password from the sign-in page at {$login}: use the Forgot password link at {$forgot} and follow the email. If you are still stuck signing in, tell me what happens when you try and I'll help you through it.",
                "If you cannot sign in, open {$login} and use the Forgot password link at {$forgot} to set a new password from the email we send. For anything else about your account, write it here and I'll help.",
                "Login and account problems are handled here. Sign in at {$login} and reset your password through the Forgot password link at {$forgot}, or tell me what is going wrong and I'll take you through it.",
            ],

            'register_help' => [
                "You can create an account on the registration page at {$register}. Fill in your details, confirm your email and you are set up.",
                "To register, open {$register}, enter your details, choose a password and submit; your account is created right away.",
                "Signing up is done at {$register}. Complete the form and you join TimeBucks in a moment.",
            ],

            'language_help' => [
                "TimeBucks supports many languages, so write to me in whichever language you are most comfortable with. You can set the language for your account on your profile page at {$profile}.",
                "You can use the site in many languages. Choose your language on your profile page at {$profile}, and I can read what you write whichever language you choose.",
                "The platform works with many languages. Pick the language you prefer for the site on your profile page at {$profile}, and feel free to message me in it.",
            ],

            // ---- Payout methods, in the member's own country ----
            //
            // The methods a member can withdraw with are a fact of their
            // country and are shown on the Withdraw page at all times —
            // nothing has to be met first. These answers name the member's own
            // country's methods, the ceiling of a method they ask about, and
            // whether a figure they name fits; the engine settles which one is
            // wanted, against the member's own account (see ChatBot::resolve()).

            // A method question we could not pin to a named method, or the
            // list asked for in general.
            'withdraw_method' => [
                "The payout methods open to you are the ones listed on the Withdraw page at {$withdraw}, chosen for your country. Open it and pick the one you want to be paid through.",
                "You withdraw through one of the methods shown on the Withdraw page at {$withdraw}; the list is set for your country. Choose a method there and the page asks for that method's details.",
                "To withdraw, open {$withdraw} and select any of the methods listed for your country, then fill in what that method asks for.",
            ],
            'withdraw_method_list' => [
                "In your country you can withdraw through :methods. They are all on the Withdraw page at {$withdraw}, and the amount is handled in :currency.",
                "The methods you can use in your country are :methods. Open the Withdraw page at {$withdraw} and choose any of them; payouts are made in :currency.",
                "Your country can withdraw through :methods. Pick one on {$withdraw}, and the amount is handled in :currency.",
            ],
            'withdraw_method_unknown' => [
                "I could not match that to a method we hold. In your country the payout methods are :methods — open the Withdraw page at {$withdraw} and choose the one you mean from the list shown there.",
                "That name is not one of the methods on file. The methods your country can use are :methods; they are all listed on the Withdraw page at {$withdraw}.",
                "I don't hold a method by that name. Your country withdraws through :methods, all shown on {$withdraw}.",
            ],
            'withdraw_method_available_yes' => [
                "Yes — :method is available in your country, and it pays out in :currency. Choose it on the Withdraw page at {$withdraw} and enter the details it asks for.",
                ":method is offered in your country and pays in :currency. Select it at {$withdraw} and complete the fields shown.",
                "You can use :method — it is available in your country and pays in :currency. Pick it on {$withdraw}.",
            ],
            'withdraw_method_available_no' => [
                "That method, :method, is not offered in :country, so it is not on your Withdraw page. The methods your country can use are shown at {$withdraw}; choose one of those.",
                ":method is not available in :country. Open {$withdraw} and use one of the methods listed for your country instead.",
                "I'm afraid :method is not among the methods served in :country. The ones you can use are on the Withdraw page at {$withdraw}.",
            ],
            'withdraw_method_max' => [
                "The most you can withdraw with :method in a single request is :max USD. You can send a request for any amount from 750 USD up to that figure.",
                "With :method the ceiling for one withdrawal is :max USD — from 750 USD up to :max USD per request.",
                ":method can carry up to :max USD in one withdrawal; the least is 750 USD.",
            ],
            'withdraw_method_amount_yes' => [
                "Yes, :method can carry :amount USD — that is within the method's ceiling of :max USD, so you can request that amount through it.",
                ":amount USD is fine with :method; the method's ceiling is :max USD, so the amount fits. You can go ahead and request it.",
                "You can withdraw :amount USD through :method — that is inside its :max USD limit.",
            ],
            'withdraw_method_amount_no' => [
                ":method cannot carry :amount USD in one request — its ceiling is :max USD. Request :max USD or less through :method.",
                ":amount USD is above the :max USD ceiling for :method. The most one request with :method can move is :max USD.",
                ":method tops out at :max USD per request, so :amount USD is too much. Try :max USD or less.",
            ],
            'withdraw_method_details' => [
                "To be paid through :method, the Withdraw page at {$withdraw} asks you for :fields. Have those ready and submit the request.",
                ":method needs :fields; you enter them on the Withdraw page at {$withdraw} when you make the request.",
                "When you choose :method you'll be asked for :fields on the Withdraw page at {$withdraw}.",
            ],
            'withdraw_methods_shown' => [
                "The methods are shown for you at all times — nothing has to be met to see them. In :country you can withdraw through :methods; open the Withdraw page at {$withdraw} and they are listed there.",
                "You do not need to meet anything to see your methods. The ones for :country — :methods — are always on the Withdraw page at {$withdraw}.",
                "Your country's methods are :methods, and they are listed on {$withdraw}; you can open that page any time to see them.",
            ],

            // "Can I withdraw X?" — a figure weighed against the 750–3,000
            // dollar range a single request allows.
            'withdraw_amount_check' => [
                "A withdrawal can be for any amount from 750 USD up to 3,000 USD in a single request. Name a figure and I'll tell you whether it fits.",
                "You can request a withdrawal of between 750 USD and 3,000 USD. If you tell me the amount you have in mind I'll check it.",
                "Single withdrawal requests run from 750 USD to 3,000 USD. Tell me the figure you want and I'll confirm it.",
            ],
            'withdraw_below_minimum' => [
                "The least you can withdraw in one request is 750 USD, which is about :local :currency. A request below that is not accepted, so aim for the minimum or more.",
                "The minimum for a single request is 750 USD — around :local :currency. Anything below the minimum cannot be sent; the smallest accepted withdrawal is 750 USD.",
                "Withdrawals start at 750 USD (about :local :currency). A figure under the minimum is not accepted, so the smallest request is 750 USD.",
            ],
            'withdraw_max_amount' => [
                "The most you can withdraw in a single request is 3,000 USD. For anything above that, split it into more than one request.",
                "A single request tops out at 3,000 USD. If you want to draw more, make it across two or more requests.",
                "One request can move up to 3,000 USD. Above that, send it as several requests.",
            ],
            'withdraw_local_currency' => [
                "Your balance and your payouts are handled in :currency in :country. Your balance of :balance USD is about :local :currency, and you withdraw in that currency.",
                "Payouts in :country are made in :currency. Your :balance USD balance is about :local :currency; you withdraw in :currency.",
                "In :country the currency is :currency, so your :balance USD balance (about :local :currency) is withdrawn in :currency.",
            ],

            // "Can I withdraw to my bank?" — settled by whether the member's
            // country has a bank payout at all.
            'withdraw_with_bank' => [
                "If your country has a bank payout, you withdraw to your bank from the Withdraw page at {$withdraw} — choose the bank method there and enter your bank details.",
                "A bank payout, where your country has one, is made from the Withdraw page at {$withdraw}: pick the bank option and give your account details.",
                "To be paid to your bank, open {$withdraw} and choose the bank method listed for your country, then fill in your bank details.",
            ],
            'withdraw_with_bank_yes' => [
                "Yes — :country has a bank payout, so you can withdraw to :bank. Open {$withdraw}, choose the bank method and enter your account details.",
                ":country is served by a bank payout, so :bank works. Pick the bank option on the Withdraw page at {$withdraw} and add your details there.",
                "You can withdraw to :bank: :country has a bank payout. Set it up on the Withdraw page at {$withdraw}.",
            ],
            'withdraw_with_bank_no' => [
                "There is no bank payout in :country at the moment, so a bank withdrawal is not among your options. The methods you can use are the ones listed on the Withdraw page at {$withdraw}.",
                ":country has no bank payout on the list right now, so you cannot withdraw straight to a bank. Use one of the methods shown on {$withdraw} instead.",
                "A bank payout is not offered in :country, so that route is not available to you. The Withdraw page at {$withdraw} shows the methods you can use.",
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
            'watch_and_earn' => 'what is timebucks, what is this site, what is this website, what is this platform, how do i earn, how to earn, how do i make money, how to make money, how do i earn money, how does this work, how it works, how this works, how does it work, how does timebucks work, how does timebucksad work, how does the site work, how does this site work, how does this website work, how does the website work, how does the platform work, how do i use this site, how do i use this website, how do i use timebucks, how do i get started, how do i start, how do i begin, where do i start, what can i do here, what can i do on this site, what does this site do, what is this about, what is the site about, where do i earn, how do i earn here, how do i make money here, how to earn here, how do i get paid on timebucks, watch videos to earn, paid videos, watch and earn, where are the videos, where do i watch videos, how do i watch videos, how do i start earning, how do i begin earning',
            'earn_rate' => 'how much do i earn, how much per minute, how much per video, what is the rate, earning rate, pay rate, how much for watching, how much can i earn, how much can i make, how much will i earn, total earnings, maximum earnings, how much per minute do i get, how much do videos pay, what is the earning rate, how much do i get per minute',

            // ---- Getting paid ----
            'how_to_withdraw' => 'how do i withdraw, how to withdraw, how do i make a withdrawal, how to make a withdrawal, how do i cash out, how to cash out, withdraw my money, i want to withdraw, i would like to withdraw, withdrawal process, how does withdrawal work, how does withdrawing work, how do i request a withdrawal, steps to withdraw, where do i withdraw, how do i take my money out, how do i get my money out',
            'when_i_can_withdraw' => 'when can i withdraw, when am i able to withdraw, when can i cash out, when can i withdraw my money, conditions to withdraw, how do i qualify to withdraw, when do i qualify, what do i need to withdraw, requirements to withdraw, when is withdrawal possible, can i withdraw yet, how many comments to withdraw, comment requirement, comments needed to withdraw, balance to withdraw, when can i start withdrawing, how many comments do i need, watch time requirement, do i need watch time',
            'minimum_requirements' => 'minimum requirements, what are the requirements, full requirements, what do i need to qualify, requirements to qualify, what is required to qualify, how to fully qualify, qualification requirements, how do i fully qualify, do i need to invite anyone, do i need to invite, do i have to invite, do i have to invite anyone, must i invite, is inviting required, is an invite required, is an invitation required, invite required, invitation required, required to invite, am i required to invite, will i be required to invite, will i need to invite, will i be asked to invite, do i need to invite people, do i need referrals to withdraw, can i withdraw without inviting',

            // The later steps do not exist on a member's account before the
            // withdrawal is being processed. The words below route those
            // questions here, where the answer says there is no such thing.
            'no_such_requirement' => 'do i need to pay tax, is there a tax, tax, taxes, tax on my withdrawal, do i pay tax, categorization, categorisation, categorize, categorise, categorization plans, withdrawal class, withdrawal classes, class, classes, choose a class, do i need a class, tracking, tracksync, track sync, tracking scan, multihelp, multi help, multihelp center, help case, refund, refunds, refund guarantee, money back guarantee, is there a guarantee',

            // ---- The team and referrals ----
            'referral_team' => 'referral link, my referral link, invite friends, invite link, refer friends, how do i invite, how to invite friends, how do i invite my friends, my team, team page, referrals, refer a friend, build my team, my referrals, invited friends, where is my team, how do i refer, how do i build my team, my invite link',
            'referral_commission' => 'referral commission, do i get commission, how does commission work, commission on referrals, do i earn from referrals, earn from my team, referral earnings, commission paid, do i get a commission, how is commission paid',

            // ---- Getting paid ----
            'card_withdrawal' => 'credit card withdrawal, debit card withdrawal, card withdrawal, withdraw to card, withdraw to my card, card payout, withdraw to my credit card, withdraw to my debit card, can i withdraw to my card, can i withdraw to a card',
            'payment_methods_scope' => 'payment methods, which methods, what methods, withdrawal methods, payout methods, methods available, what methods can i use, which methods can i use, how can i get paid, methods by country, does it vary by country, what payment options, available payment methods',
            'transactions_page' => 'transactions, my transactions, transaction history, my history, payment history, withdrawal history, my records, where are my transactions, my activity, where can i see my history',

            // ---- Profile and verification ----
            'profile_kyc' => 'my profile, profile page, identity verification, kyc, verify my identity, identity check, verification, where is my profile, edit my profile, verify my account, my identity, how do i verify my account',

            // ---- The live room ----
            'chatroom_help' => 'chatroom, chat room, live room, the room, where is the chatroom, join the chatroom, live chatroom, where do members chat, is there a chatroom',

            // ---- Reaching support ----
            'contact_support' => 'contact support, how do i contact support, how do i reach support, how to reach support, reach your team, contact your team, telegram, messenger, facebook, support ticket, open a ticket, open a support ticket, how do i open a ticket, how to open a ticket, do you have telegram, do you have a messenger, do you have facebook, is there a telegram, is there a messenger, is there facebook, support channels, other ways to contact you, other ways to reach you, message you on telegram, message you on facebook',

            // ---- Account and login ----
            'account_help' => 'forgot my password, forgot password, reset my password, reset password, change my password, cannot log in, cant log in, cannot sign in, cant sign in, login problem, sign in problem, account problem, problem with my account, help me log in, help me sign in, i am locked out, locked out of my account',
            'register_help' => 'how do i register, how to register, how do i sign up, how to sign up, how do i create an account, how to create an account, how do i open an account, registration, sign up, create an account, how do i join, how to join, make an account, new account',
            'language_help' => 'language, languages, change language, set language, my language, which languages, what languages, do you support my language, can i use my language, is it in my language, language support, translation, another language',

            // ---- Payout methods, in the member's own country ----
            // "can I use PayPal", "is mpesa available", "what is the max for
            // Skrill", "which methods can I use", "can I withdraw 100?" — the
            // method named (or the figure) is read by the engine, which settles
            // the real answer against the member's country (see resolve()).
            'withdraw_method' => 'which method can i use, what method can i use, can i withdraw with, withdraw with, withdraw using, can i withdraw through, withdraw through, payout method, payment method, do you support, do you accept, is it available, is it supported',
            'withdraw_method_max' => 'maximum withdrawal, max withdrawal, withdrawal limit, limit for withdrawal, maximum amount, max amount, how much can i withdraw with, the ceiling, highest amount',
            'withdraw_method_details' => 'what details, what information do i need, details needed, what do i need to provide, what information is required, details for the withdrawal, what do you need from me to withdraw',
            'withdraw_methods_shown' => 'banking app, bank app, my app, mobile app, app to withdraw, why cant i see the methods, where are the methods, methods not showing, cannot see my methods',
            'withdraw_amount_check' => 'how much can i withdraw, can i withdraw an amount, withdraw this amount, is this amount ok, withdraw a certain amount, minimum withdrawal, what is the minimum i can withdraw',
            'withdraw_local_currency' => 'local currency, in my currency, my currency, withdraw in my currency, payout in my currency, currency of my country, will i be paid in my currency, whats my currency',
            'withdraw_with_bank' => 'withdraw to my bank, my bank, bank account, bank transfer, bank payout, withdraw to a bank, pay into my bank account',
        ];
    }

    /* ------------------------------------------------------------------ */
    /* Bot 2 — once a withdrawal exists                                     */
    /* ------------------------------------------------------------------ */

    /**
     * Bot 2's bank: the disbursement-schedule knowledge, written stage by stage
     * and in the order the stages follow each other — invites and marketing,
     * then classes and categorization plans, then TrackSync, then taxes, then
     * MultiHelp — with the words for a withdrawal that has no step open yet (its
     * normal processing time) and the refund guarantee alongside.
     *
     * Every line is authored from the app's own dashboard modals and the pages
     * those modals point at (see App\Http\Controllers\Helpers\ModalsHelper), so
     * the assistant and the screen the member is looking at agree. The engine
     * (see ChatBot::beyondStage()) withholds any line that speaks of a step the
     * member has not reached, so a member is only ever answered about their own
     * step and the steps behind it.
     *
     * @return array<string, array<int, string>>
     */
    public static function afterWithdrawal(): array
    {
        $disbursement = 'https://timebucksad.com/disbursement-attempt';
        $friends = 'https://timebucksad.com/friends';
        $marketers = 'https://timebucksad.com/postpaid-marketers';
        $hire = 'https://timebucksad.com/hire-a-marketer';
        $membership = 'https://timebucksad.com/withdraw-membership';
        $tracking = 'https://timebucksad.com/withdrawal-tracking';
        $invoice = 'https://timebucksad.com/invoice';
        $multihelp = 'https://timebucksad.com/multihelp-center';
        $refund = 'https://timebucksad.com/refund-agreement';
        $support = 'https://T.me/ethancranches';

        return [
            // Said when nothing more specific fits yet. Kept the same shape as
            // Bot 1's, and pointed at the disbursement page so a member asking
            // anything unplaceable still learns where their withdrawal stands.
            'fallback' => [
                "Thanks for the message, I've noted it. If it needs a person, one of our team will pick it up shortly. In the meantime, your withdrawal's progress is on your disbursement page at {$disbursement}.",
                "Got it. Keep going if there is more you'd like to add, and the team will see everything you have written. You can also follow each stage on your disbursement page at {$disbursement}.",
                "Thanks, I have that. Ask me anything else and I'll help where I can; your disbursement page at {$disbursement} shows where your withdrawal has reached.",
            ],

            // ---- The withdrawal itself, and no step open yet ----

            // A member on a withdrawal with no dashboard step currently open
            // asks where their money is: the request is inside its normal
            // processing time, and the disbursement page shows each stage.
            'withdrawal_processing_normal' => [
                "Your withdrawal is in its normal processing time, so there is nothing you need to do right now — it is moving through the queue as it should. To follow it, open your disbursement page at {$disbursement}; it shows each stage as your request passes it.",
                "Everything is as it should be: your withdrawal is within its normal processing time and is being handled. For the full picture, view your disbursement page at {$disbursement}, where the stages are listed as they come.",
                "There is no step open on your side at the moment — your withdrawal is simply in its normal processing time. Open your disbursement page at {$disbursement} to see the progress and what comes next.",
            ],

            // "How long will it take?" — the whole request, start to finish.
            'withdrawal_timeframe' => [
                "A withdrawal is processed within 48 to 72 hours at most. It moves through its steps in order, one after the other, and each step is shown on your disbursement page at {$disbursement}.",
                "Withdrawals take up to 48 to 72 hours to be processed, at the most. You can follow every step of that on your disbursement page at {$disbursement}.",
                "The maximum a withdrawal takes is 48 to 72 hours. The steps follow one another in order, and your disbursement page at {$disbursement} shows you where yours currently stands.",
            ],

            // "Where can I see the stages / the schedule?"
            'disbursement_page' => [
                "The stages of your withdrawal are on your disbursement page at {$disbursement}. Open it to see the schedule and where your request has reached.",
                "Your disbursement page at {$disbursement} lists each stage in the order they follow and marks the one your withdrawal is on.",
                "To see the schedule and follow your withdrawal, use the disbursement page at {$disbursement}.",
            ],

            // ---- Stage 1 — invites and marketing ----

            // A member whose withdrawal is being processed is now at the
            // invites step: 15 invited friends whose watching totals 1,500
            // minutes. This is the step that opens once the withdrawal is under
            // way — not before it.
            'invite_requirement' => [
                "Your withdrawal has reached the invites stage. For it to be processed, you need 15 invited friends, and those friends' watching together needs to total 1,500 minutes. Your team page at {$friends} shows everyone you have invited so far.",
                "This step is about your team: the disbursement waits on 15 invited friends and 1,500 minutes of combined referral watching. Your referral link is :referral_link, and your team page at {$friends} shows who has joined.",
                "At this stage your withdrawal needs 15 friends on your team and 1,500 minutes of their watching in total. Share your referral link :referral_link to grow the team, and track it on {$friends}.",
            ],

            // "How do I invite?" — the how-to, referral link and all.
            'invite_how' => [
                "You invite friends with your own referral link, which is :referral_link. Share it with people and have them register through it, and each one who joins is counted on your team. Your team page at {$friends} shows them as they come in.",
                "Your personal referral link is :referral_link — send it to your friends and have them sign up through it, and they join your team. You can see everyone you have invited on {$friends}.",
                "To invite, share your referral link :referral_link with your friends and have them register through it; they will appear on your team page at {$friends}.",
            ],

            // "How many more invites do I need?" — answered from the member's
            // own count (see ChatBot::resolve()).
            'invite_my_count' => [
                "You currently have :invites friends on your team. You still need :needed more to reach the 15 your withdrawal asks for; when they join, their watching adds to the 1,500 minutes. Your team page at {$friends} shows them.",
                "Your team stands at :invites invited friends, so :needed more are needed to reach the 15. Keep sharing your referral link :referral_link and they will show on {$friends}.",
                "So far :invites friends have joined your team, and :needed more are still needed to make the 15. Watch them arrive on {$friends}.",
            ],

            'invite_my_count_ready' => [
                "You already have :invites friends on your team, which meets the 15 the withdrawal asks for. What remains is the combined 1,500 minutes of their watching; your team page at {$friends} shows where that stands.",
                "Your team is complete at :invites invited friends — well past the 15 needed. The withdrawal now waits only on the combined referral watching reaching 1,500 minutes.",
                "You have :invites friends on your team, so the invites are settled. The step now is the 1,500 minutes of their watching together, which your disbursement page at {$friends} follows.",
            ],

            // "Can I withdraw without inviting?" — they already have. The point
            // is that the invites are what the processing waits on now.
            'invite_must' => [
                "You did not need to invite anyone to make the withdrawal — a withdrawal is open before the invites come into it, and yours is already in. But now that it is being processed, the invites are what the disbursement waits on: 15 friends and 1,500 minutes of their watching. Your team page at {$friends} shows them.",
                "To be clear, inviting was never required to withdraw — you withdrew already. The invites matter now, at the processing stage: 15 friends with 1,500 minutes of watching between them is what the disbursement rests on. Follow it on {$friends}.",
                "Withdrawing never required the invites, and you have already withdrawn. It is at this processing step that the 15 friends and their 1,500 minutes of watching are needed. Your referral link :referral_link starts the team.",
            ],

            // "Where do I get the invites? Can I buy/borrow the service?" — the
            // marketing stage that rides with the invites.
            'marketing_overview' => [
                "You do not have to do the inviting alone. There is a list of marketers on the site who carry out marketing services for members, and you can hire one from your own region to bring in the invites for you. Open the marketers page at {$marketers} to see them and their rates.",
                "The invite step can be handled for you: TimeBucks has a list of marketers offering their services, and you can buy or borrow from one near you. Browse them at {$marketers}, or start the process on {$hire}.",
                "If you would rather not invite the whole team yourself, hire one of the available marketers from your region to do the marketing for you. You can see the marketers and their services at {$marketers}.",
            ],

            'marketing_postpaid' => [
                "You can borrow the marketing service now and pay later — this is the postpaid option. You take it up, the marketer does the work, and the fee is settled afterwards. See the postpaid marketers at {$marketers}.",
                "The postpaid option lets you take the marketing on credit: the marketer works first, and you pay the fee after. Choose one from {$marketers}.",
                "With the postpaid (borrow-now, pay-later) service, the marketers bring in the invites and the fee follows later. Open {$marketers} to see who is available.",
            ],

            'marketing_prepaid' => [
                "You can also pay for the marketing up front, choosing a plan that suits the number of invites you want. The plans are on the marketers page at {$marketers}.",
                "For the prepaid option you pay for the service as you take it; the available marketing plans are on {$marketers}.",
                "The prepaid marketing plans let you pay for the invites directly. You can see the plans and prices at {$marketers}.",
            ],

            // "Do I have a marketer working for me? Have I borrowed?" — read
            // from the member's own account (see ChatBot::resolve()).
            'marketing_borrow_status' => [
                "Let me check your account for that — the status of any borrowed marketing on it, and how many of your invites came from it.",
            ],
            'marketing_borrow_status_yes' => [
                "Yes — you have a marketing service at work on your account. Of your team, :borrowed invite(s) came from the marketer and :own are your own. If the work is still under way, please allow the marketer time to finish; your team page at {$friends} shows the arrivals.",
                "You do have a borrowed marketing service running. :borrowed of your invites came from the marketer and :own are your own inviting. Give the marketer the time to complete the work; watch it on {$friends}.",
                "There is a marketer's service on your account: :borrowed invite(s) from them, :own from you. While it is being carried out, please allow it time to finish, and follow it on {$friends}.",
            ],
            'marketing_borrow_status_no' => [
                "I can't see a borrowed marketing service on your account — the invites on your team are your own. If you would like one to do the inviting for you, the marketers are listed at {$marketers}.",
                "There is no marketer's service on your account at the moment. Every invite is your own. If you want the work handled for you, you can hire a marketer from {$marketers}.",
                "No borrowed marketing is on your account; your invites came from your own link. You can take up a marketer's service at {$marketers} if you wish.",
            ],

            // "Can I pay the loan after I get my money?"
            'loan_pay_after_withdrawal' => [
                "The marketer's fee is not paid out of the withdrawal, so it cannot wait on the money arriving — it is settled on its own so the fieldwork can be completed. You can pay it on the payment page, and the amount stays the same whichever way you clear it.",
                "The fee is separate from your withdrawal and is paid for the work itself, so it is not taken from the money you are waiting on. Settle it and the marketer completes the invites.",
                "The fee does not come out of the withdrawal, so it is cleared on its own rather than after the money lands. Paying it lets the marketing work finish.",
            ],

            // "Can I pay the loan in instalments / a little at a time?"
            'loan_installments' => [
                "The fee can be paid down in parts — you can clear it in stages rather than all at once, and whatever you pay goes against the one amount so it always shows what is left. When it is complete the account moves on.",
                "Yes, you can pay it a bit at a time; the payments add up against the single amount and the balance falls as you go. Once it is cleared the step is done.",
                "You may settle it in instalments — pay what you can when you can, and the outstanding balance drops with each payment until it is met.",
            ],

            'loan_clear' => [
                "There is an outstanding marketer's fee on your account. Clear it on the payment page and the marketing work proceeds; your disbursement page at {$disbursement} shows where the step stands once it is paid.",
                "To move the step on, the marketer's fee needs clearing. Pay it on the payment page — the amount is fixed — and the invites follow.",
                "The step waits on the marketer's fee being paid. Once it is cleared, the marketing work completes and your withdrawal moves forward.",
            ],

            'marketer_support' => [
                "If you need to reach the marketing desk about a marketer's work, you can write to the referral support line on Telegram at {$support}.",
                "The marketing desk is reachable on Telegram at {$support} if you have a question about a marketer's service.",
                "For anything about a marketer or their work, the referral support line is at {$support}.",
            ],

            // ---- Refund guarantee ----

            'refund_guarantee' => [
                "Your withdrawal carries a refund guarantee — the terms are set out in the refund agreement at {$refund}, so you can read exactly what it covers.",
                "There is a guarantee behind the withdrawal. Its full terms are in the refund agreement at {$refund}, where you can review them.",
                "The refund guarantee and its conditions are written in the agreement at {$refund}; open it to read what it provides.",
            ],

            // ---- Stage 2 — classes and categorization plans ----

            // A withdrawal that is not yet categorized: the member chooses a
            // class, and the class must be able to carry their total withdrawal.
            'plan_overview' => [
                "Your withdrawal is not yet categorized, and only categorized accounts are disbursed. To categorize it, choose the withdrawal class that fits your total on the membership page at {$membership}. If the class cannot carry your total, you will be asked to add the difference to move up to one that can.",
                "The step here is categorizing your account. Open {$membership} and choose a withdrawal class; the class has to be able to accommodate your total withdrawal, and any shortfall toward the right class is shown there.",
                "You need to categorize the withdrawal by choosing a class on {$membership}. Pick the class that supports your total — if it falls short, you add the difference to be placed in a class that can carry it.",
            ],

            'plan_amount' => [
                "Your total withdrawal falls into :plan, whose amount is :plan_amount USD. The full set of classes is :plans. You can pay the amount in your own currency — about :local :currency — at checkout.",
                "The class your withdrawal needs is :plan, at :plan_amount USD. The classes run :plans. In your own currency the amount is about :local :currency.",
                ":plan is the class that covers your withdrawal, and its amount is :plan_amount USD. The classes are :plans; the amount converts to about :local :currency at checkout.",
            ],

            'plan_local_currency' => [
                "The class amount is fixed in US dollars — :plan_amount USD for :plan — but you are not limited to dollars: you can pay it in your own currency, about :local :currency, through the card and local-payment option at checkout.",
                "You can pay the class in your local currency. :plan is :plan_amount USD, which is about :local :currency where you are, and the checkout converts it for you.",
                "The amount is :plan_amount USD for :plan, and you can settle it in your own currency — roughly :local :currency — at checkout.",
            ],

            // The upgrade step: the class chosen cannot carry the total, so the
            // difference is added to move up. The member's own plan and the
            // amount still open are filled in (see ChatBot::resolve()).
            'upgrade_which_plan' => [
                "Your chosen class cannot carry your total withdrawal, so you need to move up to :plan, which supports it. To do that, add the outstanding :add USD and you will be placed in :plan.",
                "To be disbursed, your withdrawal has to sit in :plan, which can support your total. Add the remaining :add USD and it will be placed there.",
                "The class that fits your total is :plan. Adding the :add USD still open moves you into it.",
            ],

            'upgrade_whole_amount' => [
                "You can pay the outstanding :add USD in one go to move into :plan; the whole amount can be paid at once on the payment page.",
                "Yes — the :add USD can be settled in full in a single payment, and you are placed in :plan.",
                "The full :add USD outstanding for :plan can be paid as one amount if you prefer.",
            ],

            'upgrade_cancel' => [
                "The step can't simply be cancelled — the withdrawal has to be categorized to be disbursed, so the class stands. If the amount is the difficulty, the outstanding :add USD can be paid in parts, and help is available if you need it.",
                "There is no cancelling this step: an uncategorized withdrawal is not disbursed, so the class is needed. If the :add USD is hard right now, it can be paid gradually, or you can ask for a hand.",
                "The categorization cannot be skipped — without a class the withdrawal is not paid out. What still stands is the :add USD toward :plan, which can be paid little by little.",
            ],

            'upgrade_no_money' => [
                "If the outstanding :add USD is difficult right now, it can be paid in parts rather than all at once, and you are free to reach out for help if you need it. The step only moves when the amount is met.",
                "The :add USD does not have to be found all at once — pay what you can, when you can, until it is met. If you are stuck, support can help you find the way.",
                "You can build the :add USD up in instalments rather than in one payment, and support is here if you would like help with the options.",
            ],

            'upgrade_help' => [
                "If you need a hand with this step, the plan you are being moved into and the amount still open are both shown on your membership page at {$membership}. Tell me what you are seeing and I'll help you through it.",
                "For help with the categorization, open {$membership} — your class and the amount outstanding are shown there. Ask me anything about it and I'll take you through.",
                "I can help with the class step: your plan and the outstanding amount are on {$membership}. Let me know what you need.",
            ],

            // ---- Stage 3 — TrackSync ----

            // The pre-payout scan on the withdrawal once the class is complete.
            'tracksync_overview' => [
                "Your withdrawal is now at the tracking stage, where a scan is run against the request before payout. You can follow the scan on the tracking page at {$tracking}. If it pauses part way, the page shows exactly where and why.",
                "The step here is the withdrawal tracking scan. Watch it on {$tracking}; when it completes, the payout follows. If it stops short, the reason is shown there.",
                "A tracking scan runs on your withdrawal at this stage. Open {$tracking} to see its progress — where it is, and any part that still needs attention.",
            ],

            // "My tracking stopped at X%" — the exact point and reason are
            // named from the member's own scan (see ChatBot::resolve()).
            'tracksync_stopped_at' => [
                "Let me read your tracking and name exactly where it paused and why.",
            ],

            'tracksync_stop_1' => [
                "Your tracking has stopped early in the scan, around :progress% complete. That is the first check on the request, and it usually means a detail on the withdrawal does not yet match the account. Open the tracking page at {$tracking} to see the exact point, and I'll help you clear it.",
                "The scan paused in its first stretch, at about :progress%. This is normally a mismatch in the request details; the tracking page at {$tracking} shows the exact stop, and we can put it right from there.",
                "It has stopped in the opening part of the scan, around :progress%. That early a pause is a request detail that needs correcting — the tracking page at {$tracking} shows what, and I'll walk you through it.",
            ],

            'tracksync_stop_2' => [
                "Your tracking paused at about :progress%, a little way into the scan. This is usually a second-stage check on the withdrawal; the tracking page at {$tracking} names the exact stop so it can be cleared.",
                "The scan stopped around :progress% — part way in. That point in the scan is where the next check sits; open {$tracking} to see the reason at once.",
                "It has stopped at roughly :progress%, part way through. The tracking page at {$tracking} shows the precise check it is on, and we take it from there.",
            ],

            'tracksync_stop_3' => [
                "Your tracking stopped near the middle of the scan, at about :progress%. This is a mid-scan check on the request, and the tracking page at {$tracking} shows the exact point so it can be resolved.",
                "The scan paused around :progress%, midway. A mid-scan stop is a specific check the request has not yet passed; see {$tracking} for the exact stop.",
                "It has stopped at about :progress%, half way. The reason is on the tracking page at {$tracking}; open it and I'll help you clear it.",
            ],

            'tracksync_stop_4' => [
                "Your tracking stopped late in the scan, at about :progress%. It is close to completing, with one of the final checks left; the tracking page at {$tracking} shows the exact point.",
                "The scan paused at roughly :progress% — near the end. Only the last checks remain, and the tracking page at {$tracking} names the one it stopped on.",
                "It has stopped at about :progress%, late in the process. The tracking page at {$tracking} shows the final check it is on, and we finish it from there.",
            ],

            'tracksync_stop_5' => [
                "Your tracking stopped very near the end, at about :progress%, with the last check of the scan remaining. The tracking page at {$tracking} shows the exact point, and once it is cleared the payout follows.",
                "The scan paused at about :progress% — almost complete. One final check is left, shown on {$tracking}; clear it and the withdrawal moves to payout.",
                "It has stopped at roughly :progress%, right at the finish. The tracking page at {$tracking} names the last check, after which the payout proceeds.",
            ],

            // ---- Stage 4 — taxes ----

            // The tax desk, opened once the tracking step is passed.
            'tax_overview' => [
                "Your withdrawal has reached the tax stage. A tax is collected on the withdrawal before it is released — the amount due, after any waiver, is shown on the tax page at {$invoice}, where you can clear it.",
                "This step is the tax on the withdrawal. The tax desk at {$invoice} shows exactly what is due for your account, and the payment clears it.",
                "A tax applies to the withdrawal before payout. Open the tax page at {$invoice} to see the amount for your account and settle it.",
            ],

            // "How much is the tax?" — the member's own figure (see
            // ChatBot::resolve()).
            'tax_amount' => [
                "Let me read the exact amount from your tax desk.",
            ],

            'tax_amount_due' => [
                "The amount still due on your tax desk is :amount USD, after a waiver of :waiver USD has already been applied in your favour. You can clear it on the tax page at {$invoice}.",
                "Your tax desk shows :amount USD still due, with :waiver USD already waived for you. Settle it at {$invoice} and the withdrawal moves on.",
                "What remains is :amount USD, once the :waiver USD waiver is taken into account. Pay it on the tax page at {$invoice}.",
            ],

            'tax_amount_zero' => [
                "Nothing is levied for your account at this stage, so there is no tax amount to pay — the desk is clear for you. Your withdrawal continues on its own.",
                "Good news: no tax applies to your account here, so there is nothing to pay. The withdrawal carries on.",
                "There is no tax due on your account — the desk shows nothing to pay, so nothing is owed at this step.",
            ],

            // "Can it be taken from my withdrawal/balance?"
            'tax_deduct' => [
                "The tax cannot be taken out of the withdrawal or your balance — it is paid on its own. A waiver of :waiver USD has already been applied, leaving :amount USD to settle at {$invoice}.",
                "It is not deducted from the withdrawal; the tax is cleared separately. :waiver USD has already been waived, so :amount USD remains to pay.",
                "The tax is settled on its own rather than subtracted from your money. With the :waiver USD waiver applied, :amount USD is left to pay.",
            ],

            'tax_no_money' => [
                "If the :amount USD is difficult right now, it can be paid in parts rather than at once, and support can help you find the best way — the tax desk at {$invoice} shows the figure and accepts the payment when you are ready.",
                "You do not have to find the :amount USD in one go; it can be paid bit by bit, and support is here to help. The amount and its waiver are on {$invoice}.",
                "The :amount USD can be built up over several payments if that is easier, and help is available. Your tax page at {$invoice} shows exactly what is owed.",
            ],

            // "How much do I add / what is the balance?"
            'taxbal_amount' => [
                "The amount still open on your tax desk is :amount USD, after the :waiver USD waiver already applied. You can pay it on the tax page at {$invoice}.",
                "What remains to add is :amount USD, with :waiver USD waived for you. Settle it at {$invoice}.",
                "The outstanding balance is :amount USD, once the :waiver USD waiver is counted. Clear it on {$invoice}.",
            ],

            'taxbal_missing' => [
                "What is missing is :amount USD on your tax desk; :waiver USD has already been waived. Once you pay it on {$invoice}, the balance clears.",
                "The part still missing is :amount USD — the :waiver USD waiver has been applied. Pay the remainder at {$invoice}.",
                "The missing amount is :amount USD after the :waiver USD waiver. Clear it on the tax page at {$invoice}.",
            ],

            'taxbal_why' => [
                "The balance is the part of the tax still open on your account: :amount USD, after :waiver USD was waived. It stands because the desk clears only once the full amount is received.",
                "What you see is the outstanding tax — :amount USD once the :waiver USD waiver is taken off — which stays until the full payment is in.",
                "The balance is simply what is left of the tax: :amount USD, with :waiver USD already waived. It clears when the payment completes.",
            ],

            'taxbal_deduct' => [
                "This balance cannot be taken from your withdrawal or your balance; it is settled on its own. A :waiver USD waiver has been applied, leaving :amount USD, paid at {$invoice}.",
                "The balance is not deducted from your money — it is paid separately. With the :waiver USD waiver, :amount USD remains at {$invoice}.",
                "It is cleared on its own rather than subtracted from your money: :amount USD left after the :waiver USD waiver, paid on {$invoice}.",
            ],

            'taxbal_no_money' => [
                "If the :amount USD is hard right now, it can be paid gradually, and support can help with the options. Your tax desk at {$invoice} shows the figure and the waiver.",
                "The :amount USD does not have to be paid all at once — instalments are fine, and support is here to help. See {$invoice} for the figures.",
                "You can spread the :amount USD over several payments, and reach out if you would like help. The amount and waiver are on {$invoice}.",
            ],

            // ---- Stage 5 — MultiHelp ----

            // The final desk: once the tax is cleared, the member books a case
            // with the MultiHelp Center to complete the disbursement.
            'multihelp_overview' => [
                "Your withdrawal is at its final step. To complete the disbursement, you now book a case with the MultiHelp Center and reserve your live meeting. Open {$multihelp} and book with the MultiHelp Center.",
                "You are at the last stage: book a case with the MultiHelp Center to finish the disbursement and reserve your live meeting. The desk is at {$multihelp}.",
                "To complete the payout, a case has to be booked with the MultiHelp Center. Open {$multihelp} and reserve your live meeting to finish up.",
            ],

            // ---- Bot 1 questions Bot 2 must still answer ----

            'withdraw_requirements' => [
                "You have already withdrawn, so the starting conditions are behind you. What your withdrawal now follows is the disbursement schedule, shown on your disbursement page at {$disbursement}. Your balance stands at :balance USD.",
                "The withdrawal is already made, so the question now is the disbursement steps, which your page at {$disbursement} shows in order. Your balance is :balance USD.",
                "Since the withdrawal is in, the stages on your disbursement page at {$disbursement} are what follow. Your current balance is :balance USD.",
            ],

            'withdraw_no_deposit' => [
                "A deposit is never required to withdraw — it is not part of the process, and nothing has to be paid in to unlock it.",
                "You do not need to deposit anything to withdraw. No money is asked for up front.",
                "No deposit is ever needed to withdraw. There is nothing to pay in before the withdrawal goes through.",
            ],

            'withdraw_now' => [
                "Let me check what your balance allows right now.",
                "One moment while I read your balance and what you can take now.",
                "Let me look at your account balance and see.",
            ],

            'withdraw_now_ready' => [
                "You can withdraw now: your balance is :balance USD, and a single request can take up to :now USD. Open the Withdraw page to send the request in.",
                "Your balance of :balance USD is ready to draw on — a request can carry up to :now USD at a time. Start it on the Withdraw page.",
                "With :balance USD available, you can withdraw up to :now USD in one request. Submit it from the Withdraw page.",
            ],

            'withdraw_now_low' => [
                "Your balance is :balance USD at the moment, so there is :short USD still to reach before a withdrawal can be sent. Keep watching and it will build toward that.",
                "You have :balance USD so far — :short USD short of the amount a withdrawal needs. Watching adds to it, so it will get there.",
                "At :balance USD, you are :short USD away from being able to withdraw. Keep at it and the balance will rise to meet it.",
            ],
        ];
    }

    /**
     * The routing words for Bot 2. Each entry sends the member's own phrasing to
     * the matching answer in afterWithdrawal(). Bot 1's words are read as a
     * second pass by the engine (see ChatBot::matchTopic()), so Bot 2 answers
     * every Bot 1 question without those words being repeated here.
     *
     * @return array<string, string>
     */
    public static function afterWithdrawalWords(): array
    {
        return [
            // ---- The withdrawal itself, and no step open yet ----
            'withdrawal_processing_normal' => 'normal processing time, in normal processing, still in processing, why is my withdrawal taking so long, my withdrawal is taking long, taking too long, still processing, when will my money come, where is my money, processing time, is it normal',
            'withdrawal_timeframe' => 'how long does withdrawal take, how long will my withdrawal take, how long will it take, when will i receive my withdrawal, when will i get my payment, how many days, 48 hours, 72 hours, 48 to 72 hours, how long is processing',
            'disbursement_page' => 'disbursement, disbursement page, disbursement link, disbursement schedule, disbursement process, stages, the schedule, list of stages, view disbursement',

            // ---- Stage 1 — invites and marketing ----
            'invite_requirement' => 'invite, invites, inviting, invited, invitation, invitations, referral, referrals, refer, referred, friends, friend, team, my team, 15 friends, fifteen friends, 1500 minutes, 1,500 minutes, referral minutes, referral watch time, invite requirement, invites required',
            'invite_how' => 'referral link, my referral link, invite link, invite links, how do i invite, how to invite, refer friends, my invite link, my link, share my link',
            'invite_my_count' => 'how many more invites, how many invites do i have, how many invites do i need, my invite count, how many referrals do i have, how many friends do i have, invite count',
            'invite_must' => 'without referring, without inviting, without invites, without friends, without referral, do i have to invite, do i need to invite, must i invite, invite required, why do i need to invite',
            'marketing_overview' => 'marketer, marketers, marketing, hire a marketer, hire marketers, buy marketing, marketing services, sponsored referrals, marketing service, how do i get invites, do the invites for me',
            'marketing_postpaid' => 'borrow, borrowed, postpaid, post paid, pay later, borrow marketing, marketing loan, borrow invites, take a loan for invites',
            'marketing_prepaid' => 'prepaid, pre paid, pay for marketing, marketing plans, buy referrals, purchase invites, pay for invites',
            'marketing_borrow_status' => 'check if i borrowed, have i borrowed, did the marketer, borrowed invites, status of my marketing, is a marketer working, has the marketer finished, marketer working for me',
            'loan_pay_after_withdrawal' => 'pay after, pay later after withdrawal, pay when i receive, pay after withdrawal, pay after i get my money',
            'loan_installments' => 'installments, instalments, in small amounts, pay slowly, bit by bit, little by little, minimum amount to pay, pay in parts, pay in stages',
            'loan_clear' => 'clear the loan, pay the loan, marketer fee, marketing fee, 100 dollars, hundred dollars, outstanding fee, marketing arrears',
            'marketer_support' => 'contact the marketer, marketer support, marketing agent, referral support, talk to the marketer',
            'refund_guarantee' => 'refund, refunds, refund guarantee, money back, money back guarantee, guarantee, refund agreement',

            // ---- Stage 2 — classes and categorization plans ----
            'plan_overview' => 'categorize, categorise, categorization, categorisation, categorized, categorised, uncategorized, unclassified, class, classes, withdrawal class, withdrawal classes, choose a class, choose a plan, membership, my class, what class',
            'plan_amount' => 'how much is the plan, plan amount, how much do i pay for the plan, cost of the plan, fund plan, how much is the class, how much for the class',
            'plan_local_currency' => 'plan in my currency, pay the plan in zar, local currency for the plan, plan in rands, class in my currency',
            'upgrade_which_plan' => 'which plan, what plan do i choose, upgrade to which plan, suitable plan, right plan, plan for my withdrawal, which class',
            'upgrade_whole_amount' => 'pay the whole amount, pay in full, whole plan amount, pay it all at once, full amount',
            'upgrade_cancel' => 'cancel the plan, cancel my plan, stop the plan, refund the plan, cancel the class',
            'upgrade_no_money' => 'no money for the plan, cannot afford the plan, i have no money, no money for the class, cannot afford it',
            'upgrade_help' => 'help with the plan, help me with my plan, plan help, help with the class, help with categorization',

            // ---- Stage 3 — TrackSync ----
            'tracksync_overview' => 'tracksync, track sync, tracking, tracking scan, withdrawal tracking, tracking progress, the scan, scan, tracking has stopped, tracking is stuck, tracking paused',
            'tracksync_stopped_at' => 'stopped at, it stopped at, tracking stopped, paused at, why has tracking stopped, tracking stopped at, it paused, scan stopped',

            // ---- Stage 4 — taxes ----
            'tax_overview' => 'tax, taxes, taxation, 4 percent tax, four percent tax, tax on my withdrawal, do i pay tax, how is tax paid, tax page, invoice, tax desk',
            'tax_amount' => 'how much tax, how much tax do i pay, tax amount, how much is the tax, what is the tax',
            'tax_deduct' => 'deduct the tax, take tax from my withdrawal, subtract the tax, deduct from my withdrawal, tax from my balance',
            'tax_no_money' => 'no money for tax, cannot afford the tax, i have no money for tax, no money to pay tax',
            'taxbal_amount' => 'how much do i add, tax balance, how much is left for tax, missing tax, outstanding tax, how much do i pay',
            'taxbal_missing' => 'what is missing, tax missing, what is missing from tax',
            'taxbal_why' => 'why do i have a tax balance, why the balance, why is there a balance, why a tax balance',
            'taxbal_deduct' => 'deduct from my balance, deduct the balance, take the tax balance from my balance',
            'taxbal_no_money' => 'no money for the balance, cannot afford the balance, no money for the tax balance',

            // ---- Stage 5 — MultiHelp ----
            'multihelp_overview' => 'multihelp, multi help, multihelp center, book a case, book a meeting, live meeting, reserve a meeting, my withdrawal has not arrived, withdrawal not received, i did not receive my withdrawal, book with multihelp, final step',

            // ---- Bot 1 questions Bot 2 must still answer ----
            'withdraw_requirements' => 'requirements to withdraw, what are the requirements, conditions to withdraw, do i still need to invite, do i need comments, what do i need, how do i qualify',
            'withdraw_no_deposit' => 'do i need a deposit, deposit required, is a deposit needed, do i have to deposit, do i need to deposit, is a deposit necessary, must i deposit',
            'withdraw_now' => 'can i withdraw now, am i able to withdraw, can i cash out now, withdraw now, can i withdraw again, can i make another withdrawal',
        ];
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
