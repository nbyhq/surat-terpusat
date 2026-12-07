<?php

return [
    'seed' => [
        'admin' => [
            'name' => env('SURAT_ADMIN_NAME', 'Administrator'),
            'username' => env('SURAT_ADMIN_USERNAME', 'admin'),
            'email' => env('SURAT_ADMIN_EMAIL', 'admin@example.test'),
            'password' => env('SURAT_ADMIN_PASSWORD'),
        ],

        'operator' => [
            'name' => env('SURAT_OPERATOR_NAME', 'Operator Demo'),
            'username' => env('SURAT_OPERATOR_USERNAME', 'operator'),
            'email' => env('SURAT_OPERATOR_EMAIL', 'operator@example.test'),
            'password' => env('SURAT_OPERATOR_PASSWORD'),
        ],
    ],
];
