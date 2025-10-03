<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class HandleChatroomFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:handle-chatroom-files';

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
        if (!cache('currentChatroomFile')) Cache::forever('currentChatroomFile', 1);


        $currentFile = (int) cache('currentChatroomFile');

        if (!cache('chatroomIsActive') && !Cache::has('chatroomIsEnabled')) {
            Artisan::call('app:start-chatroom');
        } else if (!cache('chatroomIsActive') && cache('chatroomIsEnabled')) {
            if (file_exists(storage_path('chatroom/' .  $currentFile++ . '.json'))) {
                Cache::forever('currentChatroomFile', $currentFile++);
                Artisan::call('app:start-chatroom');
            }
        }
    }
}
