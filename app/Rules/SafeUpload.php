<?php

namespace App\Rules;

use App\Exceptions\UnsafeUpload;
use App\Exceptions\UploadScannerUnavailable;
use App\Services\UploadGuard;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class SafeUpload implements ValidationRule
{
    public function __construct(private bool $imagesOnly = false) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value instanceof UploadedFile) {
            $fail('A valid uploaded file is required.');
            return;
        }
        try {
            app(UploadGuard::class)->check($value, $this->imagesOnly);
        } catch (UnsafeUpload | UploadScannerUnavailable $e) {
            $fail($e->getMessage());
        }
    }
}
