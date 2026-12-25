<?php

namespace App\Console\Commands;

use App\Jobs\GenerateChatroomScripts;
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
    protected $description = 'Play the next unplayed chatroom script, generating fresh ones when the queue runs low';

    /** Generate more scripts once fewer than this many unplayed files remain. */
    private const MIN_AHEAD = 5;

    /** How many scripts to generate in one top-up. */
    private const BATCH = 20;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dir = storage_path('chatroom');
        $ledgerPath = $dir.'/played.json';

        // The ledger guarantees a script is never played twice. On its first
        // run every file already on disk is treated as aired, so the past files
        // are not replayed.
        $played = $this->played($dir, $ledgerPath);

        if (! cache('currentChatroomFile')) {
            Cache::forever('currentChatroomFile', $played ? max($played) : 0);
        }

        // Nothing to do while the current script is still being played.
        if (cache('chatroomIsActive')) {
            return;
        }

        $current = (int) cache('currentChatroomFile');

        // Keep a healthy queue of fresh scripts ahead of the player.
        $this->topUp($dir, $played, $current);

        // Next unplayed script after the pointer; if there is none, fall back to
        // the pointer itself when it has never been played.
        $next = $this->nextUnplayed($dir, $played, $current);

        if ($next === null && ! in_array($current, $played, true) && file_exists($dir.'/'.$current.'.json')) {
            $next = $current;
        }

        if ($next === null) {
            return;
        }

        $played[] = $next;
        $this->savePlayed($ledgerPath, $played);

        Cache::forever('currentChatroomFile', $next);

        Artisan::call('app:start-chatroom');
    }

    /**
     * Load the list of already-played file numbers, seeding the ledger with the
     * existing files the first time it runs.
     */
    private function played(string $dir, string $ledgerPath): array
    {
        if (file_exists($ledgerPath)) {
            $data = json_decode(file_get_contents($ledgerPath), true);

            return array_values(array_unique(array_map('intval', is_array($data) ? $data : [])));
        }

        $existing = $this->fileNumbers($dir);

        $this->savePlayed($ledgerPath, $existing);

        return $existing;
    }

    private function savePlayed(string $ledgerPath, array $played): void
    {
        file_put_contents($ledgerPath, json_encode(array_values(array_unique($played))));
    }

    /**
     * All unplayed file numbers greater than the current pointer, ascending.
     */
    private function filesAhead(string $dir, array $played, int $current): array
    {
        $ahead = [];

        foreach ($this->fileNumbers($dir) as $number) {
            if ($number > $current && ! in_array($number, $played, true)) {
                $ahead[] = $number;
            }
        }

        sort($ahead);

        return $ahead;
    }

    private function nextUnplayed(string $dir, array $played, int $current): ?int
    {
        return $this->filesAhead($dir, $played, $current)[0] ?? null;
    }

    /**
     * Numeric script file names in the chatroom directory (ignores played.json
     * and any other non-numeric files).
     */
    private function fileNumbers(string $dir): array
    {
        $numbers = [];

        foreach (glob($dir.'/*.json') ?: [] as $file) {
            $name = basename($file, '.json');

            if (ctype_digit($name)) {
                $numbers[] = (int) $name;
            }
        }

        return $numbers;
    }

    /**
     * Queue a background generation when the unplayed queue gets low, so the
     * room never runs dry and no one has to generate scripts by hand.
     */
    private function topUp(string $dir, array $played, int $current): void
    {
        if (Cache::has('chatroomGenerating')) {
            return;
        }

        if (count($this->filesAhead($dir, $played, $current)) >= self::MIN_AHEAD) {
            return;
        }

        Cache::put('chatroomGenerating', true, now()->addMinutes(30));

        // Generation is slow (live translation), so it runs as a queued job
        // with its own long timeout rather than inline in the scheduler.
        GenerateChatroomScripts::dispatch(self::BATCH);
    }
}
