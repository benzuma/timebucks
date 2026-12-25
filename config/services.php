<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Support-chat answer generation
    |--------------------------------------------------------------------------
    |
    | When a member writes something the assistant has no topic for, the words
    | can be written on the spot and folded back into the knowledge as a new
    | topic for review. Any OpenAI-compatible endpoint works — OpenRouter and
    | NanoGPT both accept crypto top-ups and speak this shape — so only the
    | base URL, key and model differ between providers. With no key set the
    | feature stays off and the assistant behaves exactly as before.
    |
    | LLM_MODELS is the priority list, comma-separated, tried in order: a free
    | model first so nothing is spent while it is serving, and a paid model
    | behind it so an answer still comes back when the free one is busy or
    | rate-limited. LLM_MODEL is the single-model fallback when no list is set.
    |
    */

    'llm' => [
        'base_url' => env('LLM_BASE_URL', 'https://openrouter.ai/api/v1'),
        'key' => env('LLM_API_KEY'),
        'model' => env('LLM_MODEL', 'openrouter/free'),
        'models' => env('LLM_MODELS', 'openrouter/free,deepseek/deepseek-chat'),
        // A model that can read images, used only when the member has attached
        // one. Comma-separated, tried in order. Leave empty and the plain
        // models above are used, which will ignore any attached image.
        'vision' => env('LLM_VISION_MODEL', ''),
        'timeout' => (int) env('LLM_TIMEOUT', 30),
    ],

];
