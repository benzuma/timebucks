<?php

namespace App\Console\Commands;

use App\Models\Video;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class HandleValidYoutubeImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:handle-valid-youtube-images';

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

        $videos = Video::get();

        $bar = $this->output->createProgressBar(count($videos));
        $bar->start();
        foreach ($videos as $video) {
            $response = Http::get('https://img.youtube.com/vi/' . $video->code . '/maxresdefault.jpg');

            if ($response->status() != 200) {
                $video->delete();
            }

            $bar->advance();
        }

        $bar->finish();


        // dd();
    }
}
