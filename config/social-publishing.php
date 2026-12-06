<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Social publishing
    |--------------------------------------------------------------------------
    |
    | Provider classes are intentionally left unconfigured until the official
    | Telegram and Instagram API credentials and account permissions are ready.
    |
    */
    'drivers' => [
        'telegram' => null,
        'instagram' => null,
        'whatsapp' => null,
    ],

    'queue' => env('SOCIAL_PUBLISHING_QUEUE', 'social-publishing'),
    'tries' => (int) env('SOCIAL_PUBLISHING_TRIES', 3),
    'backoff' => [60, 300, 900],
];
