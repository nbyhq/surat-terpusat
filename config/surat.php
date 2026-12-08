<?php

return [
    'seed' => [
        'operator' => [
            'name' => env('SURAT_OPERATOR_NAME', 'Operator Demo'),
            'username' => env('SURAT_OPERATOR_USERNAME', 'operator'),
            'email' => env('SURAT_OPERATOR_EMAIL', 'operator@example.test'),
            'password' => env('SURAT_OPERATOR_PASSWORD'),
        ],
    ],
];
