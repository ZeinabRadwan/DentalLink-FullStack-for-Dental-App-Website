<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Product import debug logging
    |--------------------------------------------------------------------------
    |
    | When true, logs worksheet drawing inventory, per-row pic resolution,
    | storage verification, and media IDs. Set PRODUCT_IMPORT_DEBUG in .env.
    |
    | Failed URL/token resolution and failed embedded drawings always log a
    | warning (product row is still saved).
    |
    */

    'debug_log' => (bool) env('PRODUCT_IMPORT_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Verbose import tracing (per-row logs, gallery attach begin/end)
    |--------------------------------------------------------------------------
    |
    | When true, logs each validated row and gallery phases. Can be noisy on
    | large sheets. Set PRODUCT_IMPORT_TRACE_LOG in .env.
    |
    */

    'trace_log' => (bool) env('PRODUCT_IMPORT_TRACE_LOG', false),

    /*
    |--------------------------------------------------------------------------
    | Max upload size (kilobytes) — Laravel "max" rule for the import file field.
    | Ensure PHP upload_max_filesize and post_max_size are >= this value.
    |--------------------------------------------------------------------------
    */

    'max_file_kb' => max(1, (int) env('PRODUCT_IMPORT_MAX_FILE_KB', 102400)),

    /*
    |--------------------------------------------------------------------------
    | Create missing brands / categories during import
    |--------------------------------------------------------------------------
    |
    | When a row includes brand or category text that does not match an existing
    | record, create it automatically (active, slug from name). Set to false to
    | only link products to brands/categories that already exist in admin.
    |
    */

    'create_missing_taxonomy' => (bool) env('PRODUCT_IMPORT_CREATE_MISSING_TAXONOMY', true),

];
