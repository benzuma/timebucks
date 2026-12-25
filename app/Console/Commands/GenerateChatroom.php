<?php

namespace App\Console\Commands;

use App\Support\ChatroomScriptGenerator;
use Illuminate\Console\Command;

class GenerateChatroom extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-chatroom
        {--files=20 : How many new script files to write}
        {--start= : First file number to use (defaults to the next free number)}
        {--no-translate : Skip translation and keep the English base text (for testing)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate fresh, non-repeating chatroom script files';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dir = storage_path('chatroom');

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $count = max(1, (int) $this->option('files'));
        $translate = ! $this->option('no-translate');

        $next = $this->option('start') !== null
            ? (int) $this->option('start')
            : $this->nextNumber($dir);

        $written = [];

        for ($i = 0; $i < $count; $i++) {
            // Skip any number already taken so we never overwrite a past file.
            while (file_exists($dir.'/'.$next.'.json')) {
                $next++;
            }

            $blocks = ChatroomScriptGenerator::file(null, $translate);

            file_put_contents(
                $dir.'/'.$next.'.json',
                json_encode($blocks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            $written[] = $next;
            $next++;
        }

        $this->info('Generated '.count($written).' new chatroom file(s): '.implode(', ', $written));

        return self::SUCCESS;
    }

    /**
     * The next free numeric file name in the chatroom directory.
     */
    private function nextNumber(string $dir): int
    {
        $max = 0;

        foreach (glob($dir.'/*.json') ?: [] as $file) {
            $name = basename($file, '.json');

            if (! ctype_digit($name)) {
                continue;
            }

            $number = (int) $name;

            if ($number > $max) {
                $max = $number;
            }
        }

        return $max + 1;
    }
}
