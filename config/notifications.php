<?php

return [
    'channels' => [
        'database' => true,
        'mail' => true,
        'fcm' => env('FCM_ENABLED', false),
    ],

    'order_status' => [
        'channels' => ['database', 'mail'],
    ],

    'promotional' => [
        'channels' => ['database', 'mail', 'fcm'],
    ],

    'broadcast' => [
        'channels' => ['database', 'mail', 'fcm'],
    ],
];
