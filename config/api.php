<?php

return [
    /*
    |--------------------------------------------------------------------------
    | API Throttling
    |--------------------------------------------------------------------------
    | Requests per minute per user/key. Authenticated users can have a higher
    | limit. Use 'api' and 'api-auth' rate limiter names in middleware.
    */
    'throttle' => [
        'guest' => (int) env('API_THROTTLE_GUEST', 60),
        'auth' => (int) env('API_THROTTLE_AUTH', 120),
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'default' => (int) env('API_PAGINATION_DEFAULT', 15),
        'max' => (int) env('API_PAGINATION_MAX', 50),
    ],

    /*
    |--------------------------------------------------------------------------
    | Response cache (for GET list/detail endpoints)
    |--------------------------------------------------------------------------
    | TTL in seconds. Set to 0 to disable. Use cache tags per resource when
    | using a store that supports tags (e.g. redis).
    */
    'cache' => [
        'enabled' => env('API_CACHE_ENABLED', true),
        'ttl' => (int) env('API_CACHE_TTL', 300), // 5 minutes
        'tags_prefix' => 'api:',
    ],

    /*
    |--------------------------------------------------------------------------
    | Error response codes (string keys for consistency)
    |--------------------------------------------------------------------------
    */
    'error_codes' => [
        'validation' => 'VALIDATION_ERROR',
        'unauthorized' => 'UNAUTHORIZED',
        'forbidden' => 'FORBIDDEN',
        'not_found' => 'NOT_FOUND',
        'too_many_requests' => 'TOO_MANY_REQUESTS',
        'server_error' => 'SERVER_ERROR',
    ],
];
