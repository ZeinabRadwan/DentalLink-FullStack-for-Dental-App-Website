<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Low stock threshold for inventory alerts
    |--------------------------------------------------------------------------
    */
    'low_stock_threshold' => (int) env('REPORTING_LOW_STOCK_THRESHOLD', 10),

    /*
    |--------------------------------------------------------------------------
    | Default date range (days) when no filter is applied
    |--------------------------------------------------------------------------
    */
    'default_days' => (int) env('REPORTING_DEFAULT_DAYS', 30),

    /*
    |--------------------------------------------------------------------------
    | Max items in "top" reports (e.g. top products, top clinics)
    |--------------------------------------------------------------------------
    */
    'top_limit' => (int) env('REPORTING_TOP_LIMIT', 10),
];
