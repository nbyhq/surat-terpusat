<?php

return [
    'seed' => [
        'operator' => [
            'name' => env('SURAT_OPERATOR_NAME', 'Rudi Hartanto'),
            'username' => env('SURAT_OPERATOR_USERNAME', 'operator'),
            'email' => env('SURAT_OPERATOR_EMAIL', 'operator@kantor.internal'),
            'password' => env('SURAT_OPERATOR_PASSWORD'),
        ],
    ],
        'report' => [
        // Batas dokumen per file Excel (PhpSpreadsheet menyimpan seluruh sel di memori).
        'max_export_rows' => (int) env('SURAT_REPORT_MAX_EXPORT_ROWS', 5000),
    ],
];
