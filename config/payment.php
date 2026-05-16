<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Payment methods (multiple)
    |--------------------------------------------------------------------------
    */
    'methods' => [
        'stripe' => [
            'name' => 'Stripe / Card',
            'enabled' => env('PAYMENT_STRIPE_ENABLED', false),
        ],
        'bank_transfer' => [
            'name' => 'Bank Transfer',
            'enabled' => true,
        ],
        'cash' => [
            'name' => 'Cash',
            'enabled' => true,
        ],
        'card' => [
            'name' => 'Credit/Debit Card',
            'enabled' => true,
        ],
        'cod' => [
            'name' => 'Cash on Delivery',
            'enabled' => true,
        ],
    ],

    'invoice_due_days' => (int) env('INVOICE_DUE_DAYS', 30),

];
