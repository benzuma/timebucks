<?php

return [
    'temporary_file_upload' => [
        'disk' => 'local',
        'directory' => 'upload-tmp',
        'rules' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp,pdf,mp4'],
        'middleware' => ['auth', 'throttle:10,1'],
        'preview_mimes' => ['jpg', 'jpeg', 'png', 'webp'],
        'max_upload_time' => 5,
        'cleanup' => true,
    ],
];
