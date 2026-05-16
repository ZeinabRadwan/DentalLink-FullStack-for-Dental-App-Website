<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default shipment statuses
    |--------------------------------------------------------------------------
    */
    'statuses' => [
        'pending',
        'picked',
        'in_transit',
        'out_for_delivery',
        'delivered',
        'failed',
        'returned',
    ],

    /*
    |--------------------------------------------------------------------------
    | Auto-record status event when shipment status is updated
    |--------------------------------------------------------------------------
    */
    'record_timeline' => true,
];
