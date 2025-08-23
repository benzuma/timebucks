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
        //

        User::where('ip_address', null)->update(['ip_address' => fake()->ipv4]);
    }
}
