<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Display window
    |--------------------------------------------------------------------------
    |
    | How long a generated video comment stays visible on the watch page.
    | Older comments are not deleted, they simply stop being displayed once
    | they are past this many days.
    |
    */
    'display_days' => 30,

    /*
    |--------------------------------------------------------------------------
    | Uniqueness window
    |--------------------------------------------------------------------------
    |
    | Rolling window during which the exact same comment text may not be
    | reused anywhere on the site. Kept larger than the display window so a
    | text can never reappear while it is still visible somewhere.
    |
    */
    'unique_days' => 45,

    /*
    |--------------------------------------------------------------------------
    | Daily pacing per video
    |--------------------------------------------------------------------------
    |
    | Each video receives between this many new comments every day, spread
    | randomly across the day by the scheduler.
    |
    */
    'per_video_min' => 1,
    'per_video_max' => 2,

    /*
    |--------------------------------------------------------------------------
    | Safety limits
    |--------------------------------------------------------------------------
    |
    | Maximum number of comments created in a single scheduler run, and how
    | many times the generator retries when it produces a duplicate text.
    |
    */
    'max_per_run' => 25,
    'retry_attempts' => 8,

    /*
    |--------------------------------------------------------------------------
    | Always-visible general comments
    |--------------------------------------------------------------------------
    |
    | Every video is guaranteed to show at least this many general (non
    | withdrawal) comments, composed on the fly and stable for a given day,
    | so a comment section is never empty even before the scheduler has
    | stored anything. history_days controls how many past days the rolling
    | set is spread across (the set rolls forward one day at a time).
    |
    */
    'min_general' => 8,
    'history_days' => 30,

];
