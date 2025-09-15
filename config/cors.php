<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'api/v1/*', 'api', 'broadcasting/auth','storage/*', 'logo-image/*'. 'logos*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['http://localhost:4200', 'https://apiwahtermelon-staging.wah.ph', 'https://wahtermelon-staging.wah.ph', 'https://wahtermelon.wah.ph', 'https://*.wah.ph', 'http://wahtermelon.test', 'http://127.0.0.1:4200'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
