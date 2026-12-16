<?php

namespace App\Console\Commands;

use App\Services\EmployeeSyncService;
use Illuminate\Console\Command;
use Throwable;

class SyncEmployees extends Command
{
    protected $signature = 'employees:sync {--force : Lewati pengaman penonaktifan massal}';

    protected $description = 'Sinkronisasi data pegawai dari database ERP (read-only) ke tabel employees';

    public function handle(EmployeeSyncService $sync): int
    {
        try {
            $stats = $sync->run((bool) $this->option('force'));
        } catch (Throwable $e) {
            $this->error('Sinkronisasi gagal: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info('Sinkronisasi pegawai selesai.');

        $this->table(['Keterangan', 'Jumlah'], [
            ['Baris dibaca dari ERP', $stats['erp_rows']],
            ['Dilewati (NIPEG kosong/tidak valid/duplikat)', $stats['skipped']],
            ['Pegawai baru', $stats['created']],
            ['Diaktifkan kembali', $stats['reactivated']],
            ['Dinonaktifkan', $stats['deactivated']],
        ]);

        return self::SUCCESS;
    }
}
