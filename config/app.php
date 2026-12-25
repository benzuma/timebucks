<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application, which will be used when the
    | framework needs to place the application's name in a notification or
    | other UI elements where an application name needs to be displayed.
    |
    */


    'telegram-care' => 'https://T.me/ethancranches',

    'webPush-vapid' => [
        'subject' => 'mailto:me@website.com', // can be a mailto: or your website address
        'publicKey' => 'BIdn6ZCKdj4ITBGmCXwlnuxY-okB1z6nEd4nSVNI7e-rDPQJTzwXmsWJY_WCetlqy5V9Kz8skP1s4Qz0a9pYNVo',
        'privateKey' => 'rQLbOJkRytZtChGMM_I3c4XoHtzF5cExYmjCXI5AFoE'
    ],

    'telegram-referral-support' => "https://T.me/ethancranches",

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),
    'telegram-channel' => 'https://t.me/+-La-LgZhH8E3NzM0',

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),
    'currency' => "USD",

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | the application so that it's available within Artisan commands.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),


    'chatroom-events' => [
        'messages' => "new.message.thecircle",
        'online-users' => "online.users.thecircle",
    ],


    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. The timezone
    | is set to "UTC" by default as it is suitable for most use cases.
    |
    */

    'timezone' => env('APP_TIMEZONE', 'UTC'),

    'activeDomain' => "https://timebucksad.com",

    'domains' => [
        // [
        //     'domain' => 'https://thecircleads.com',
        //     'probability' => 0.9,
        // ],
        [
            'domain' => 'https://timebucksad.com',
            'probability' => 1,
        ]
    ],



    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by Laravel's translation / localization methods. This option can be
    | set to any locale for which you plan to have translation strings.
    |
    */

    'nowpayment-api-key' => 'APGA688-WXY46E2-NXGSW7T-N8NE0K1',
    'nowpayment-email' => 'africaloantz.org@gmail.com',
    'nowpayment-password' => 'Stockbullca@2023@mercedes@24',

    'telegram-chat-id' => !((bool) env('APP_DEBUG')) ? '-1002284196793' : '@this_is_test_channell',
    // 'telegram-chat-id' => '@this_is_test_channell',

    'telegram-bot-token' => !((bool) env('APP_DEBUG')) ? '7322499416:AAG6DEFKv7WjzFMcYMSlAA8MGEh2SSx-myg' : '7244503517:AAHSi_tngpTn-0eyZLjrxaPeRLoducOcT0k',
    // 'telegram-bot-token' =>  '',


    'exclude-footer-routes' => ['credit-card-withdrawal', 'dashboard', 'team', 'support.ticket*', 'transactions', 'create.referrals'],
    'include-padding' => ['support.ticket.*', 'credit-card-withdrawal', 'search-results', 'fiat-payment-methods', 'create.referrals'],

    'admins' => ['demo@demo.com', 'admin@admin.com', 'Africasales11@gmail.com'],
    'superadmins' => ['demo@demo.com', 'admin@admin.com',],
    'customer-cares' => ['maelchester@gmail.com'],

    'developers' => ['demo@demo.com'],
    'etherscan-api-key' => "SMGK5F21GE9NC496GQMQ488AJAFDBEXXC4",

    'locale' => env('APP_LOCALE', 'en'),


    'facebook-messenger-care' => 'https://m.me/61584112195152',

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),
    'ticket-support-name' => "Customer Support",
    'ticket-bot-name' => "Support Assistant",

    'ticket-agent-names' => [
        "Jackson Miller",
        "Emma Johnson",
        "Liam Smith",
        "Olivia Davis",
        "Ethan Garcia",
        "Sophia Martinez",
        "Mason Lee",
        "Avery Wilson",
        "Logan Harris",
        "Chloe Anderson"
    ],

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is utilized by Laravel's encryption services and should be set
    | to a random, 32 character string to ensure that all encrypted values
    | are secure. You should do this prior to deploying the application.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    'ipinfo-api-key' => "9588b3f41e8a8e",

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Driver
    |--------------------------------------------------------------------------
    |
    | These configuration options determine the driver used to determine and
    | manage Laravel's "maintenance mode" status. The "cache" driver will
    | allow maintenance mode to be controlled across multiple machines.
    |
    | Supported drivers: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
