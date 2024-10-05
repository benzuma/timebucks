<?php

use Illuminate\Support\Str;


function handleCorrections()
{
    if (!auth()->check()) {
        return;
    }

    $user = auth()->user();
    if (!$user->referral) {
        $user->referral()->create([
            'code' => fake()->randomNumber(8),
        ]);
    }



    if (!$user->account) {
        $user->account()->create();
    }



    if (!$user->uuid) {
        $user->update([
            'uuid' => Str::uuid()->toString(),
        ]);
    }
}
