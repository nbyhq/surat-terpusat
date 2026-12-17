<?php

return [
    // Nama koneksi di config/database.php
    'connection' => 'erp',

    // Nama tabel atau view pegawai di database ERP
    'table' => env('ERP_EMPLOYEE_TABLE') ?: 'pegawai',

    // Pemetaan: kolom lokal (employees) => kolom di ERP
    'columns' => [
        'nipeg'       => 'nip',
        'name'        => 'nama',
        'email'       => 'email',
        'directorate' => 'direktorat',
        'division'    => 'divisi',
        'section'     => 'bagian',
        'job_title'   => 'jabatan',
    ],

    // Environment yang boleh menulis ke tabel employees secara langsung
    // (seeder demo dan test). Di luar daftar ini data pegawai read-only
    // dan hanya diubah oleh employees:sync. Hapus 'local' bila seeder demo
    // sudah tidak dipakai.
    'employee_writable_environments' => ['local', 'testing'],

    'sync' => [
        // Sinkronisasi dibatalkan bila lebih dari persen ini pegawai aktif
        // akan dinonaktifkan sekaligus (kecuali dijalankan dengan --force).
        'max_deactivate_percent' => 20,

        // Pengecekan persentase hanya berlaku bila pegawai aktif minimal sejumlah ini,
        // agar data kecil (misalnya data demo) tidak selalu terblokir.
        'min_active_for_check' => 10,
    ],
];
