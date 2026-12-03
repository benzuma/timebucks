<?php

namespace App\Http\Middleware;

use App\Exceptions\UnsafeUpload;
use App\Exceptions\UploadScannerUnavailable;
use App\Services\UploadGuard;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class ValidateUploads
{
    public function handle(Request $request, Closure $next)
    {
        $files = Arr::dot($request->allFiles());
        if ($files === []) {
            return $next($request);
        }
        abort_unless($request->user(), 401);
        if (count($files) > config('uploads.max_files', 10)) {
            throw ValidationException::withMessages(['attachments' => 'Upload no more than 10 files at a time.']);
        }
        $key = 'file-uploads:'.$request->user()->id;
        abort_if(RateLimiter::tooManyAttempts($key, 10), 429);
        RateLimiter::hit($key, 60);
        foreach ($files as $field => $file) {
            if (!$file instanceof \Symfony\Component\HttpFoundation\File\UploadedFile) {
                throw ValidationException::withMessages([$field => 'The upload did not complete. Please try again.']);
            }
            try {
                app(UploadGuard::class)->check($file, sanitizeImage: true);
            } catch (UnsafeUpload $e) {
                throw ValidationException::withMessages([$field => $e->getMessage()]);
            } catch (UploadScannerUnavailable $e) {
                abort(503, $e->getMessage());
            }
        }

        return $next($request);
    }
}
