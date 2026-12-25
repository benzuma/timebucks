<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Global withdrawal limits (USD)
    |--------------------------------------------------------------------------
    |
    | These bounds apply to every payout method. A method may set a narrower
    | limit in the admin panel, but it can never fall outside this range.
    |
    */

    'min_withdrawal_usd' => 750,
    'max_withdrawal_usd' => 3000,

    /*
    | A payout rail whose natural ceiling is below the global minimum is not
    | withdrawn from the catalogue. It becomes a "special" rail that is still
    | offered, but only within this band of its own ceiling (e.g. 90%-100% of
    | its maximum), so a user can never withdraw more than the rail can move.
    */
    'special_min_ratio' => 0.9,

    /*
    |--------------------------------------------------------------------------
    | Recommended per-method limits (USD)
    |--------------------------------------------------------------------------
    |
    | Researched natural ceilings for real payout rails, keyed by normalised
    | method name. A method may never pay out more than it can naturally
    | support; methods whose ceiling falls below the global minimum are kept as
    | "special" rails (see special_min_ratio). Anything not listed here falls
    | back to family_limits.
    |
    */

    'method_limits' => [
        'mpesa' => ['min' => 750, 'max' => 1900],       // Safaricom M-PESA: KES 250,000/transaction
        'mpaisa' => ['min' => 750, 'max' => 1900],
        'paytm' => ['min' => 750, 'max' => 2500],       // full-KYC wallet
        'easypaisa' => ['min' => 750, 'max' => 1800],   // level-3 account
        'yape' => ['min' => 750, 'max' => 1300],
        'chipper' => ['min' => 750, 'max' => 1200],
        'whishmoney' => ['min' => 750, 'max' => 1000],
        'vodacom' => ['min' => 750, 'max' => 1000],
        // Natural ceilings below the $750 global minimum -> special rails.
        'bkash' => ['min' => 750, 'max' => 420],        // BDT 50,000/day
        'ezcash' => ['min' => 750, 'max' => 85],        // LKR 25,000/day
    ],

    'family_limits' => [
        'bank' => ['min' => 750, 'max' => 3000],
        'card' => ['min' => 750, 'max' => 3000],
        'coin' => ['min' => 750, 'max' => 3000],
        'wallet' => ['min' => 750, 'max' => 3000],
        'mobile' => ['min' => 750, 'max' => 1000],
    ],

    /*
    |--------------------------------------------------------------------------
    | Popular payout coins
    |--------------------------------------------------------------------------
    |
    | Shown as a coin picker on the cryptocurrency payout method. Each coin
    | carries its own icon (see crypto_icon_base), default network and a
    | wallet-address pattern used to "sense" (validate / auto-detect) the
    | address the user pastes.
    |
    */

    'crypto_icon_base' => 'https://cdn.jsdelivr.net/npm/cryptocurrency-icons@0.18.1/svg/color/',

    'crypto_coins' => [
        ['key' => 'btc',   'symbol' => 'BTC',   'name' => 'Bitcoin',      'network' => 'Bitcoin',    'pattern' => '^(bc1[a-z0-9]{25,59}|[13][a-km-zA-HJ-NP-Z1-9]{25,39})$'],
        ['key' => 'eth',   'symbol' => 'ETH',   'name' => 'Ethereum',     'network' => 'ERC20',      'pattern' => '^0x[a-fA-F0-9]{40}$'],
        ['key' => 'usdt',  'symbol' => 'USDT',  'name' => 'Tether',       'network' => 'TRC20',      'pattern' => '^T[1-9A-HJ-NP-Za-km-z]{33}$'],
        ['key' => 'usdc',  'symbol' => 'USDC',  'name' => 'USD Coin',     'network' => 'ERC20',      'pattern' => '^0x[a-fA-F0-9]{40}$'],
        ['key' => 'bnb',   'symbol' => 'BNB',   'name' => 'BNB',          'network' => 'BEP20',      'pattern' => '^0x[a-fA-F0-9]{40}$'],
        ['key' => 'sol',   'symbol' => 'SOL',   'name' => 'Solana',       'network' => 'Solana',     'pattern' => '^[1-9A-HJ-NP-Za-km-z]{32,44}$'],
        ['key' => 'trx',   'symbol' => 'TRX',   'name' => 'Tron',         'network' => 'TRC20',      'pattern' => '^T[1-9A-HJ-NP-Za-km-z]{33}$'],
        ['key' => 'ltc',   'symbol' => 'LTC',   'name' => 'Litecoin',     'network' => 'Litecoin',   'pattern' => '^(ltc1[a-z0-9]{25,59}|[LM3][a-km-zA-HJ-NP-Z1-9]{25,39})$'],
        ['key' => 'doge',  'symbol' => 'DOGE',  'name' => 'Dogecoin',     'network' => 'Dogecoin',   'pattern' => '^D[5-9A-HJ-NP-U][1-9A-HJ-NP-Za-km-z]{32}$'],
        ['key' => 'xrp',   'symbol' => 'XRP',   'name' => 'XRP',          'network' => 'XRP Ledger', 'pattern' => '^r[1-9A-HJ-NP-Za-km-z]{24,34}$'],
        ['key' => 'bch',   'symbol' => 'BCH',   'name' => 'Bitcoin Cash', 'network' => 'Bitcoin Cash', 'pattern' => '^((bitcoincash:)?[qp][a-z0-9]{41}|[13][a-km-zA-HJ-NP-Z1-9]{25,39})$'],
        ['key' => 'ada',   'symbol' => 'ADA',   'name' => 'Cardano',      'network' => 'Cardano',    'pattern' => '^addr1[a-z0-9]{20,}$'],
        ['key' => 'matic', 'symbol' => 'MATIC', 'name' => 'Polygon',      'network' => 'Polygon',    'pattern' => '^0x[a-fA-F0-9]{40}$'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Brand logos for payout methods
    |--------------------------------------------------------------------------
    |
    | Maps a normalised method name (lower-case, alphanumerics only) to a
    | Simple Icons slug, resolved against brand_icon_base. Methods without a
    | logo fall back to a country flag (for local rails) or a monogram badge.
    |
    */

    'brand_icon_base' => 'https://cdn.simpleicons.org/',

    'brand_icons' => [
        'paypal' => 'paypal',
        'payoneer' => 'payoneer',
        'binance' => 'binance',
        'venmo' => 'venmo',
        'paytm' => 'paytm',
        'vodacom' => 'vodafone',
        'skrill' => null,
    ],

];
