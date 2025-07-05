<?php

namespace App\Console\Commands;

use App\Http\Controllers\ChatroomController;
use Illuminate\Console\Command;

class StartChatroom extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:start-chatroom';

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
        ChatroomController::handleChats();
    }
}
