<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Membaca data pegawai dari database ERP (read-only) dan memetakannya
 * ke nama kolom lokal sesuai config/erp.php.
 */
class ErpEmployeeReader
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function fetch(): Collection
    {
        $select = [];

        foreach (config('erp.columns') as $local => $remote) {
            $select[] = "{$remote} as {$local}";
        }

        return DB::connection(config('erp.connection'))
            ->table(config('erp.table'))
            ->select($select)
            ->get()
            ->map(fn ($row) => (array) $row);
    }
}
