<?php

return [

    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [

        /*
        | فایل‌های خصوصی (پیوست وظایف و فایل‌های چت) روی دیسک local ذخیره می‌شوند
        | یعنی داخل storage/app — خارج از public — و فقط از طریق کنترلر و
        | با بررسی دسترسی (Policy) قابل دانلود هستند.
        */

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
