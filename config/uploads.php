<?php

return [
    'max_kilobytes' => 5120,
    'max_files' => 10,
    'max_pixels' => 12000000,
    'clamav_socket' => env('UPLOAD_CLAMAV_SOCKET', 'unix:///run/clamav/clamd.ctl'),
    'scan_timeout' => 30,
    'qpdf_binary' => env('UPLOAD_QPDF_BINARY', '/usr/bin/qpdf'),
];
