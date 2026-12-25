<?php

namespace App\Services;

use Illuminate\Support\Collection;

class FakeCommentGenerator
{
    private ?Collection $groups = null;

    private ?Collection $users = null;

    /**
     * Build a single fresh comment with random selection (used by the daily
     * scheduler). A comment is assembled from a random greeting, one or two
     * random body sentences and an optional closing, so the number of
     * distinct sentences is large enough to avoid repetition.
     *
     * @return array{name: string, content: string, content_hash: string}|null
     */
    public function generate(): ?array
    {
        $groups = $this->groups();
        $users = $this->users();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $group = $groups->random();

            $flag = fake()->randomElement($group['flags']);
            $userGroup = $users->firstWhere('flag', $flag);

            if (!$userGroup || empty($userGroup['names'])) {
                continue;
            }

            $content = $this->compose($group, fn (int $n) => fake()->numberBetween(0, max(0, $n - 1)));

            if ($content === '') {
                continue;
            }

            return [
                'name' => explode(' ', fake()->randomElement($userGroup['names']))[0],
                'content' => $content,
                'content_hash' => sha1($content),
            ];
        }

        return null;
    }

    /**
     * Build one comment that is fully determined by the given seed, so the
     * same seed always yields the same author and text. This lets the watch
     * page show a stable, language-matched set of comments for a video
     * without writing anything to the database.
     *
     * @return array{name: string, content: string}|null
     */
    public function generateDeterministic(string $seed): ?array
    {
        $groups = $this->groups();
        $users = $this->users();

        if ($groups->isEmpty() || $users->isEmpty()) {
            return null;
        }

        $pick = $this->makePicker($seed);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $group = $groups[$pick($groups->count())];
            $flag = $group['flags'][$pick(count($group['flags']))];
            $userGroup = $users->firstWhere('flag', $flag);

            if (!$userGroup || empty($userGroup['names'])) {
                continue;
            }

            $content = $this->compose($group, $pick);

            if ($content === '') {
                continue;
            }

            return [
                'name' => explode(' ', $userGroup['names'][$pick(count($userGroup['names']))])[0],
                'content' => $content,
            ];
        }

        return null;
    }

    /**
     * Assemble a natural comment from the group's greetings, bodies and
     * closings. Bodies are full sentences, so joining any of them stays
     * grammatically valid in every language. $pick(n) must return an integer
     * in [0, n).
     *
     * @param  array{greetings: array<int, string>, bodies: array<int, string>, closings: array<int, string>}  $group
     */
    private function compose(array $group, callable $pick): string
    {
        $bodies = array_values($group['bodies'] ?? []);

        if ($bodies === []) {
            return '';
        }

        $greetings = array_values($group['greetings'] ?? []);
        $closings = array_values($group['closings'] ?? []);

        $parts = [];

        if ($greetings !== [] && $pick(100) < 70) {
            $parts[] = $greetings[$pick(count($greetings))];
        }

        $first = $bodies[$pick(count($bodies))];
        $parts[] = $first;

        if (count($bodies) > 1 && $pick(100) < 50) {
            $others = array_values(array_diff($bodies, [$first]));
            $parts[] = $others[$pick(count($others))];
        }

        if ($closings !== [] && $pick(100) < 60) {
            $parts[] = $closings[$pick(count($closings))];
        }

        return trim(implode(' ', $parts));
    }

    /**
     * Deterministic integer generator: every call advances a simple linear
     * congruential generator and returns an index in [0, n).
     */
    private function makePicker(string $seed): callable
    {
        $state = crc32($seed);

        return function (int $n) use (&$state): int {
            $state = ($state * 1103515245 + 12345) & 0x7fffffff;

            return $n <= 1 ? 0 : $state % $n;
        };
    }

    private function groups(): Collection
    {
        return $this->groups ??= $this->load('fake_video_comments_general.json');
    }

    private function users(): Collection
    {
        return $this->users ??= $this->load('random_users.json');
    }

    private function load(string $file): Collection
    {
        return collect(json_decode(file_get_contents(storage_path($file)), true) ?? []);
    }
}
