<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TestController extends Controller
{
    public function createFakeUsers()
    {

        for ($i = 0; $i < 20; $i++) {

            $user = User::create([
                'name' => fake()->firstName(),
                'email' => fake()->email,
                'password' => Hash::make('demodemo'),
            ]);

            $user->account()->create();

            $user->referral()->create([
                'code' => fake()->randomNumber(8),
            ]);
        }
    }
}
