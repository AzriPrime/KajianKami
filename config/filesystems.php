<?php

return [
    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'visibility' => 'private',
            'throw' => true,
        ],
        'verification' => [
            'driver' => 'local',
            'root' => storage_path('app/media/verification'),
            'visibility' => 'private',
            'directory_visibility' => 'private',
            'throw' => true,
        ],
        'media' => [
            'driver' => 'local',
            'root' => storage_path('app/media/public-candidates'),
            'visibility' => 'private',
            'directory_visibility' => 'private',
            'throw' => true,
        ],
    ],

    'links' => [],
];
