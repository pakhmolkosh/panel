<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CORS — فقط مسیرهای لازم
    |--------------------------------------------------------------------------
    |
    | این پنل صرفاً در همان دامنه سرو می‌شود؛ CORS عمداً بسته است.
    */

    'paths' => ['api/*', 'chat/*/messages'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [env('APP_URL', 'http://localhost')],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['X-CSRF-TOKEN', 'Content-Type', 'Accept'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
