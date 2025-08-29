<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class UserIpAddress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:user-ip-address';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $users =  User::whereNull('country_id')->orWhere('ip_address', null);

        foreach ($users->cursor() as $user) {
            $user->ip_address = fake()->ipv4();
            $user->save();
        }
    }
}
