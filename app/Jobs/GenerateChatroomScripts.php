<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Generates a batch of fresh chatroom scripts in the background.
 *
 * The generator translates every line into the speaker's own language, which
 * talks to a live translation API and can take a long time. That is why this
 * runs as a queued job with a generous timeout instead of inline in the
 * scheduler command.
 */
class GenerateChatroomScripts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Translation makes generation slow, so allow a long run. */
    public $timeout = 1800;

    public $tries = 1;

    public function __construct(public int $files = 20)
    {
    }

    public function handle(): void
    {
        try {
            Artisan::call('app:generate-chatroom', ['--files' => $this->files]);
        } finally {
            // Release the lock so the next top-up is not blocked forever.
            Cache::forget('chatroomGenerating');
        }
    }

    public function failed(Throwable $e): void
    {
        Cache::forget('chatroomGenerating');
    }
}
