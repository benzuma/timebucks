<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Lightweight text translation backed by public Google translate endpoints.
 *
 * No API key is required. Two keyless endpoints are tried in order so a
 * transient rate-limit on one still resolves. Results are cached so repeated
 * strings (common in chat) are only translated once. All failures are swallowed
 * and reported as null so a translation problem never blocks sending a message.
 */
class Translation
{
    /**
     * Google Translate codes that differ from the plain ISO-639-1 code we store.
     */
    private const GOOGLE_CODE_MAP = [
        'zh' => 'zh-CN',
        'he' => 'iw',
        'jv' => 'jw',
        'tl' => 'fil',
    ];

    /**
     * Whether a language code should be treated as English (and therefore
     * needs no translation).
     */
    public static function isEnglish(?string $lang): bool
    {
        return $lang === null || $lang === '' || strtolower(substr(trim($lang), 0, 2)) === 'en';
    }

    public static function googleCode(string $lang): string
    {
        $lang = strtolower(trim($lang));

        return self::GOOGLE_CODE_MAP[$lang] ?? $lang;
    }

    /**
     * Translate $text into $target (ISO-639-1). Returns the translated text,
     * the target code and the detected source language, or null when the text
     * cannot be translated.
     *
     * @return array{text: string, lang: string, source: ?string}|null
     */
    public static function translate(string $text, ?string $target): ?array
    {
        $text = trim($text);

        if ($text === '' || $target === null || trim($target) === '') {
            return null;
        }

        $target = self::googleCode((string) $target);
        $cacheKey = 'translation:'.md5($target.'|'.$text);

        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return $cached;
        }

        $result = self::viaTranslateSingle($text, $target) ?? self::viaDictChrome($text, $target);

        if ($result === null || $result['text'] === '') {
            return null;
        }

        $result['lang'] = $target;
        Cache::put($cacheKey, $result, now()->addDays(30));

        return $result;
    }

    /**
     * translate.googleapis.com/translate_a/single - richer response including
     * the detected source language.
     *
     * @return array{text: string, source: ?string}|null
     */
    private static function viaTranslateSingle(string $text, string $target): ?array
    {
        try {
            $response = Http::timeout(8)->get('https://translate.googleapis.com/translate_a/single', [
                'client' => 'gtx',
                'sl' => 'auto',
                'tl' => $target,
                'dt' => 't',
                'q' => $text,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Translation (single) request failed: '.$e->getMessage());

            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $json = $response->json();

        if (! is_array($json) || empty($json[0]) || ! is_array($json[0])) {
            return null;
        }

        $translated = '';

        foreach ($json[0] as $chunk) {
            $translated .= is_array($chunk) ? ($chunk[0] ?? '') : '';
        }

        return [
            'text' => trim($translated),
            'source' => isset($json[2]) && is_string($json[2]) ? $json[2] : null,
        ];
    }

    /**
     * clients5.google.com/translate_a/t - lighter fallback endpoint.
     *
     * @return array{text: string, source: ?string}|null
     */
    private static function viaDictChrome(string $text, string $target): ?array
    {
        try {
            $response = Http::timeout(8)->get('https://clients5.google.com/translate_a/t', [
                'client' => 'dict-chrome-ex',
                'sl' => 'auto',
                'tl' => $target,
                'q' => $text,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Translation (dict-chrome) request failed: '.$e->getMessage());

            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $json = $response->json();

        if (! is_array($json) || ! isset($json[0]) || ! is_array($json[0])) {
            return null;
        }

        $first = $json[0];

        if (is_string($first[0] ?? null)) {
            return [
                'text' => trim($first[0]),
                'source' => isset($first[1]) && is_string($first[1]) ? $first[1] : null,
            ];
        }

        // Some responses nest segments: [[["part", ...]], ...]
        if (is_array($first[0] ?? null)) {
            $translated = '';
            foreach ($first as $seg) {
                $translated .= is_array($seg) ? ($seg[0] ?? '') : '';
            }

            return [
                'text' => trim($translated),
                'source' => null,
            ];
        }

        return null;
    }

    /**
     * Translate unless the result is identical to the original (i.e. the text
     * was already in the target language).
     *
     * @return array{text: string, lang: string, source: ?string}|null
     */
    public static function translateIfDifferent(string $text, ?string $target): ?array
    {
        $result = self::translate($text, $target);

        if ($result === null) {
            return null;
        }

        if (mb_strtolower($result['text']) === mb_strtolower(trim($text))) {
            return null;
        }

        return $result;
    }
}
