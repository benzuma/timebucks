<?php

namespace App\Services;

use App\Contracts\MalwareScanner;
use App\Exceptions\UnsafeUpload;
use App\Exceptions\UploadScannerUnavailable;

class ClamAvScanner implements MalwareScanner
{
    public function assertClean(string $path): void
    {
        $socket = @stream_socket_client(config('uploads.clamav_socket'), $errno, $error, 3);
        if (!$socket) {
            throw new UploadScannerUnavailable('File scanning is temporarily unavailable. Please try again later.');
        }
        stream_set_timeout($socket, config('uploads.scan_timeout', 30));
        $file = @fopen($path, 'rb');
        if (!$file) {
            fclose($socket);
            throw new UnsafeUpload('The uploaded file could not be read.');
        }

        try {
            $this->write($socket, "zINSTREAM\0");
            while (!feof($file)) {
                $chunk = fread($file, 65536);
                if ($chunk === false) {
                    throw new UnsafeUpload('The uploaded file could not be read.');
                }
                if ($chunk !== '') {
                    $this->write($socket, pack('N', strlen($chunk)).$chunk);
                }
            }
            $this->write($socket, pack('N', 0));
            $reply = '';
            while (!str_contains($reply, "\0") && strlen($reply) < 4096) {
                $part = fread($socket, 4096);
                if ($part === false || $part === '') {
                    break;
                }
                $reply .= $part;
            }
            if (str_ends_with(rtrim($reply, "\0\r\n"), ' FOUND')) {
                throw new UnsafeUpload('This file was blocked by the security scanner.');
            }
            // Errors, timeouts, truncated responses and exceeded scan limits cannot pass.
            if (stream_get_meta_data($socket)['timed_out'] || $reply !== "stream: OK\0") {
                throw new UploadScannerUnavailable('This file could not be fully scanned. Please try again later.');
            }
        } finally {
            fclose($file);
            fclose($socket);
        }
    }

    private function write($socket, string $bytes): void
    {
        while ($bytes !== '') {
            $written = @fwrite($socket, $bytes);
            if (!$written) {
                throw new UploadScannerUnavailable('File scanning is temporarily unavailable. Please try again later.');
            }
            $bytes = substr($bytes, $written);
        }
    }
}
