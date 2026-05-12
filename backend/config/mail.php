<?php

return [
    'default' => env('MAIL_MAILER', 'log'),
    'mailers' => [
        'log' => [
            'transport' => 'log',
        ],
    ],
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'no-reply@fabledops.test'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'FabledOps')),
    ],
];

