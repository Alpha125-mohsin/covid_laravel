<?php

return [
    'exports' => [
        'store_path' => storage_path('app/exports'),
    ],

    'imports' => [
        'read_only' => true,
        'ignore_empty' => false,
        'heading_row' => [
            'formatter' => 'slug',
        ],
    ],

    'extension_detector' => [
        'xlsx' => 'Excel2007',
        'xls' => 'Excel5',
        'csv' => 'CSV',
    ],
];