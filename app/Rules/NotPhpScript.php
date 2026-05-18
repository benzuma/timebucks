<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class NotPhpScript implements ValidationRule
{
    /**
     * @var array<string>
     */
    private const BLOCKED_EXTENSIONS = [
        'inc',
        'phar',
        'php',
        'php3',
        'php4',
        'php5',
        'php7',
        'php8',
        'phtml',
    ];

    /**
     * @var array<string>
     */
    private const PHP_MIME_TYPES = [
        'application/x-httpd-php',
        'application/x-php',
        'application/x-php-script',
        'text/x-php',
    ];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_array($value)) {
            foreach ($value as $file) {
                $this->validate($attribute, $file, $fail);
            }

            return;
        }

        if (! $value instanceof UploadedFile) {
            return;
        }

        if (
            $this->hasBlockedExtension($value) ||
            $this->hasPhpMimeType($value) ||
            $this->containsPhpCode($value)
        ) {
            $fail('PHP scripts are not allowed.');
        }
    }

    private function hasBlockedExtension(UploadedFile $file): bool
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (in_array($extension, self::BLOCKED_EXTENSIONS, true)) {
            return true;
        }

        $segments = explode('.', strtolower($file->getClientOriginalName()));

        array_shift($segments);

        return count(array_intersect($segments, self::BLOCKED_EXTENSIONS)) > 0;
    }

    private function hasPhpMimeType(UploadedFile $file): bool
    {
        return in_array(strtolower($file->getMimeType() ?? ''), self::PHP_MIME_TYPES, true);
    }

    private function containsPhpCode(UploadedFile $file): bool
    {
        $path = $file->getRealPath() ?: $file->getPathname();

        if (! is_string($path) || ! is_readable($path)) {
            return false;
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            return false;
        }

        $tail = '';

        try {
            while (! feof($handle)) {
                $chunk = fread($handle, 8192);

                if ($chunk === false) {
                    break;
                }

                $haystack = strtolower($tail.$chunk);

                if (
                    str_contains($haystack, '<?php') ||
                    str_contains($haystack, '<?=') ||
                    preg_match('/<\?\s/', $haystack) === 1 ||
                    preg_match('/<script\s+language=["\']?php/i', $haystack) === 1
                ) {
                    return true;
                }

                $tail = substr($haystack, -32);
            }
        } finally {
            fclose($handle);
        }

        return false;
    }
}
