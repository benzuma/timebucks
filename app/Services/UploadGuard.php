<?php

namespace App\Services;

use App\Contracts\MalwareScanner;
use App\Exceptions\UnsafeUpload;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class UploadGuard
{
    public const IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp'];

    private const TYPES = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/webp' => ['webp'],
        'application/pdf' => ['pdf'],
        'video/mp4' => ['mp4'],
    ];

    public function __construct(private MalwareScanner $scanner, private PdfUploadInspector $pdf) {}

    public function check(UploadedFile $file, bool $imagesOnly = false, bool $sanitizeImage = false): string
    {
        $name = $file->getClientOriginalName();
        $path = $file->getPathname();
        if (!$file->isValid() || !is_file($path) || is_link($path)
            || strlen($name) > 255 || str_starts_with($name, '.')
            || preg_match('/[\x00-\x1f\x7f\\\\\/%]/', $name)
            || preg_match('/\.(?:php\d*|pht|phtml|phar|shtml|html?|xhtml|svgz?|m?js|exe|dll|so|sh|bash|bat|cmd|ps1|vbs|scr|com|hta|jar|zip|rar|7z|tar|gz|asp[x]?|jsp|cgi|pl|py|rb)(?:\.|$)/i', $name)) {
            throw new UnsafeUpload('This file name or type is not allowed.');
        }
        $size = filesize($path);
        if (!$size || $size > config('uploads.max_kilobytes', 5120) * 1024) {
            throw new UnsafeUpload('Each file must be nonempty and no larger than 5 MB.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!isset(self::TYPES[$mime]) || !in_array($extension, self::TYPES[$mime], true)
            || ($imagesOnly && !in_array($mime, self::IMAGE_MIMES, true))) {
            throw new UnsafeUpload('The file contents do not match an allowed file type.');
        }
        $bytes = file_get_contents($path);
        // Short PHP tags require readable script text; binary media can contain
        // the same three punctuation bytes by chance.
        if (preg_match('/<\?(?:php\b|=(?=[\x09\x0a\x0d\x20-\x7e]{1,512}(?:\?>|$))|\s+(?:echo|eval|system)\b)|<script\b|<!doctype\s+html|<html\b/i', $bytes)) {
            throw new UnsafeUpload('Files containing executable script content are not allowed.');
        }
        $this->scanner->assertClean($path);

        if (in_array($mime, self::IMAGE_MIMES, true)) {
            $dimensions = @getimagesize($path);
            if (!$dimensions || $dimensions[0] > 6000 || $dimensions[1] > 6000
                || $dimensions[0] * $dimensions[1] > config('uploads.max_pixels', 12000000)) {
                throw new UnsafeUpload('This image is too large or invalid. Resize it and try again.');
            }
            if ($sanitizeImage) {
                $image = @imagecreatefromstring($bytes);
                if (!$image) {
                    throw new UnsafeUpload('This image could not be decoded.');
                }
                try {
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                    $written = match ($mime) {
                        'image/jpeg' => imagejpeg($image, $path, 90),
                        'image/png' => imagepng($image, $path, 6),
                        'image/webp' => imagewebp($image, $path, 90),
                    };
                    clearstatcache(true, $path);
                    if (!$written || filesize($path) > config('uploads.max_kilobytes', 5120) * 1024) {
                        throw new UnsafeUpload('The safe image copy is too large. Resize it and try again.');
                    }
                } finally {
                    imagedestroy($image);
                }
            }
        } elseif ($mime === 'application/pdf') {
            if (!str_starts_with($bytes, '%PDF-')) {
                throw new UnsafeUpload('This PDF is invalid.');
            }
            $this->pdf->assertPassive($path);
        } else {
            $this->checkMp4($bytes);
        }

        return self::TYPES[$mime][0];
    }

    private function checkMp4(string $bytes): void
    {
        $offset = 0;
        $boxes = [];
        $length = strlen($bytes);
        while ($offset < $length) {
            if ($length - $offset < 8) {
                throw new UnsafeUpload('This video file is invalid.');
            }
            $size = unpack('N', substr($bytes, $offset, 4))[1];
            $type = substr($bytes, $offset + 4, 4);
            $header = 8;
            if ($size === 1) {
                if ($length - $offset < 16) {
                    throw new UnsafeUpload('This video file is invalid.');
                }
                $large = unpack('Nhigh/Nlow', substr($bytes, $offset + 8, 8));
                if ($large['high'] !== 0) {
                    throw new UnsafeUpload('This video file is invalid.');
                }
                $size = $large['low'];
                $header = 16;
            } elseif ($size === 0) {
                $size = $length - $offset;
            }
            if ($size < $header || $size > $length - $offset) {
                throw new UnsafeUpload('This video file is invalid.');
            }
            $boxes[] = $type;
            $offset += $size;
        }
        if (($boxes[0] ?? '') !== 'ftyp' || !in_array('moov', $boxes, true) || !in_array('mdat', $boxes, true)) {
            throw new UnsafeUpload('Upload a complete MP4 video file.');
        }
    }
}
