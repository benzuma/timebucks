<?php

namespace App\Services;

use App\Exceptions\UnsafeUpload;
use App\Exceptions\UploadScannerUnavailable;
use Symfony\Component\Process\Process;

class PdfUploadInspector
{
    public function assertPassive(string $path): void
    {
        $binary = config('uploads.qpdf_binary');
        if (!is_executable($binary) || !is_executable('/usr/bin/prlimit')) {
            throw new UploadScannerUnavailable('Document scanning is temporarily unavailable. Please try again later.');
        }
        $process = new Process(['/usr/bin/prlimit', '--as=268435456', '--cpu=8', '--', $binary, '--json', $path], base_path());
        $process->setTimeout(10);
        $output = '';
        $totalOutput = 0;
        try {
            $process->run(function ($type, $buffer) use (&$output, &$totalOutput) {
                $totalOutput += strlen($buffer);
                if ($totalOutput > 8 * 1024 * 1024) {
                    throw new UnsafeUpload('This PDF is too complex. Upload a flat copy instead.');
                }
                if ($type === Process::OUT) {
                    $output .= $buffer;
                }
            });
        } catch (UnsafeUpload $exception) {
            $process->stop(0);
            throw $exception;
        } catch (\Symfony\Component\Process\Exception\ProcessTimedOutException) {
            throw new UnsafeUpload('This PDF could not be checked. Upload a flat copy instead.');
        }
        $json = json_decode($output, true);
        if (!$process->isSuccessful() || !is_array($json) || (!isset($json['objects']) && !isset($json['qpdf']))) {
            throw new UnsafeUpload('This PDF is unreadable or protected. Upload a flat, unencrypted copy.');
        }
        $this->inspect($json);
    }

    private function inspect(array $value): void
    {
        $keys = ['/js', '/javascript', '/aa', '/a', '/openaction', '/launch', '/embeddedfile', '/embeddedfiles', '/filespec', '/richmedia', '/xfa', '/acroform'];
        $actions = ['/javascript', '/launch', '/submitform', '/gotor', '/gotoe', '/uri'];
        foreach ($value as $key => $item) {
            $decode = fn (string $name) => strtolower(preg_replace_callback('/#([0-9a-f]{2})/i', fn ($m) => chr(hexdec($m[1])), $name));
            if (($key === 'encrypted' && $item === true)
                || (is_string($key) && in_array($decode($key), $keys, true))
                || (is_string($item) && in_array($decode($item), $actions, true))) {
                throw new UnsafeUpload('This PDF contains active features. Upload a flat copy instead.');
            }
            if (is_array($item)) {
                $this->inspect($item);
            }
        }
    }
}
