<?php

namespace App\Services;

use App\Models\IncomingItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DocumentReportService
{
    public const HEADINGS = [
        'No', 'No. Referensi', 'Tanggal Datang', 'Jenis', 'Kategori', 'Judul', 'No. Resi', 'Pengirim',
        'Tipe Penerima', 'Penerima', 'Unit', 'Status', 'Tanggal Diambil', 'Diambil Oleh',
        'Diinput Oleh', 'Diserahkan Oleh', 'Catatan',
    ];

    public function maxExportRows(): int
    {
        return max(1, (int) config('surat.report.max_export_rows', 5000));
    }

    public function query(Carbon $from, Carbon $to): Builder
    {
        return IncomingItem::query()
            ->with(['createdBy', 'pickupRecord.processedBy', 'pickupRecord.officeBoy'])
            ->whereBetween('arrived_at', [$from, $to])
            ->orderBy('arrived_at')
            ->orderBy('id');
    }

    public function row(IncomingItem $item, int $number): array
    {
        $pickup = $item->pickupRecord;

        return [
            $number,
            $item->reference_no,
            $item->arrived_at->format('Y-m-d H:i'),
            $item->item_type === 'letter' ? 'Surat' : 'Paket',
            $item->category === 'official' ? 'Dinas' : 'Non Dinas',
            $item->title,
            $item->tracking_number,
            $item->sender_name,
            match ($item->recipient_type) {
                'employee' => 'Pegawai',
                'tenant' => 'Tenant',
                default => 'Belum teridentifikasi',
            },
            $item->recipient_name_snapshot,
            $item->unit_name,
            $item->status === 'picked_up' ? 'Sudah diambil' : 'Belum diambil',
            $pickup?->picked_up_at?->format('Y-m-d H:i'),
            $pickup?->actual_picker_name ?: $pickup?->officeBoy?->name,
            $item->createdBy?->name ?? $item->legacy_created_by_name,
            $pickup?->processedBy?->name,
            Str::squish((string) $pickup?->notes),
        ];
    }
}
