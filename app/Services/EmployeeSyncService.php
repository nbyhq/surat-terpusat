<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Employee;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class EmployeeSyncService
{
    public function __construct(private ErpEmployeeReader $reader)
    {
    }

    /**
     * Jalankan sinkronisasi dan catat hasilnya ke activity log.
     *
     * @return array{erp_rows:int, skipped:int, created:int, reactivated:int, deactivated:int}
     */
    public function run(bool $force = false): array
    {
        try {
            $stats = Employee::allowSyncWrites(fn () => $this->sync($force));
        } catch (Throwable $e) {
            rescue(fn () => ActivityLog::create([
                'user_id' => null,
                'action' => 'employee.sync_failed',
                'subject_type' => Employee::class,
                'details' => ['message' => mb_substr($e->getMessage(), 0, 500)],
            ]), report: false);

            throw $e;
        }

        ActivityLog::create([
            'user_id' => null,
            'action' => 'employee.synced',
            'subject_type' => Employee::class,
            'details' => $stats,
        ]);

        return $stats;
    }

    private function sync(bool $force): array
    {
        $fetched = $this->reader->fetch();
        $rows = $this->normalize($fetched);

        // Pengaman 1: ERP kosong hampir pasti masalah koneksi atau view, bukan "semua pegawai resign".
        if ($rows->isEmpty()) {
            throw new RuntimeException(
                'ERP tidak mengembalikan data pegawai yang valid. '
                .'Sinkronisasi dibatalkan agar data lokal tidak ikut dinonaktifkan.'
            );
        }

        $erpIds = $rows->pluck('nipeg')->all();
        $erpLookup = array_flip($erpIds);

        $local = Employee::query()->pluck('is_active', 'nipeg')->all();
        $localActive = Employee::active()->pluck('nipeg')->all();

        // Pegawai aktif lokal yang tidak ada lagi di ERP.
        $missing = array_values(array_filter(
            $localActive,
            fn ($nipeg) => ! isset($erpLookup[$nipeg])
        ));

        // Pengaman 2: penonaktifan massal yang tidak wajar.
        $this->guardMassDeactivation(count($missing), count($localActive), $force);

        $created = 0;
        $reactivated = 0;

        foreach ($erpIds as $nipeg) {
            if (! isset($local[$nipeg])) {
                $created++;
            } elseif (! $local[$nipeg]) {
                $reactivated++;
            }
        }

        $now = now();

        DB::transaction(function () use ($rows, $missing, $now) {
            foreach ($rows->chunk(500) as $chunk) {
                Employee::upsert(
                    $chunk
                        ->map(fn (array $row) => $row + [
                            'is_active' => true,
                            'synced_at' => $now,
                        ])
                        ->values()
                        ->all(),
                    ['nipeg'],
                    [
                        'name',
                        'email',
                        'directorate',
                        'division',
                        'section',
                        'job_title',
                        'is_active',
                        'synced_at',
                    ]
                );
            }

            foreach (array_chunk($missing, 500) as $chunk) {
                Employee::whereIn('nipeg', $chunk)->update(['is_active' => false]);
            }
        });

        return [
            'erp_rows' => $fetched->count(),
            'skipped' => $fetched->count() - $rows->count(),
            'created' => $created,
            'reactivated' => $reactivated,
            'deactivated' => count($missing),
        ];
    }

    private function guardMassDeactivation(int $toDeactivate, int $activeCount, bool $force): void
    {
        if ($force || $activeCount < (int) config('erp.sync.min_active_for_check')) {
            return;
        }

        $percent = (int) config('erp.sync.max_deactivate_percent');

        if ($toDeactivate > $activeCount * $percent / 100) {
            throw new RuntimeException(sprintf(
                'Sinkronisasi dibatalkan: %d dari %d pegawai aktif akan dinonaktifkan (batas %d%%). '
                .'Periksa data ERP, atau jalankan dengan --force bila memang benar.',
                $toDeactivate,
                $activeCount,
                $percent
            ));
        }
    }

    /**
     * Rapikan data ERP: trim, kosong jadi null, buang baris tanpa NIPEG valid, hapus duplikat.
     *
     * @param  Collection<int, array<string, mixed>>  $rows
     * @return Collection<int, array<string, ?string>>
     */
    private function normalize(Collection $rows): Collection
    {
        return $rows
            ->map(function (array $row) {
                $email = $this->clean($row['email'] ?? null, 255);

                return [
                    'nipeg' => $this->nipeg($row['nipeg'] ?? null),
                    'name' => $this->clean($row['name'] ?? null, 150),
                    'email' => $email !== null ? mb_strtolower($email) : null,
                    'directorate' => $this->clean($row['directorate'] ?? null, 150),
                    'division' => $this->clean($row['division'] ?? null, 150),
                    'section' => $this->clean($row['section'] ?? null, 150),
                    'job_title' => $this->clean($row['job_title'] ?? null, 150),
                ];
            })
            ->filter(fn (array $row) => $row['nipeg'] !== null)
            ->keyBy('nipeg') // duplikat NIPEG: baris terakhir dipakai
            ->values();
    }

    // NIPEG adalah kunci: lebih panjang dari kolom berarti data tidak valid, bukan dipotong.
    private function nipeg(mixed $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '' || mb_strlen($value) > 20) {
            return null;
        }

        return $value;
    }

    private function clean(mixed $value, int $max): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : mb_substr($value, 0, $max);
    }
}
