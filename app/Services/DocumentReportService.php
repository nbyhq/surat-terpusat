<?php

namespace App\Services;

use App\Models\IncomingItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DocumentReportService
{
    public const HEADINGS = [
        'No', 'No. Referensi', 'Tanggal Datang', 'Jenis', 'Kategori', 'Judul', 'No. Resi', 'Pengirim',
        'Tipe Penerima', 'Penerima', 'Unit', 'Status', 'Tanggal Diambil', 'Diambil Oleh',
        'Diinput Oleh', 'Diserahkan Oleh', 'Catatan',
    ];

    public function get(array $input): array
    {
        $from = Carbon::parse($input['from'] ?? now()->startOfMonth())->startOfDay();
        $to = Carbon::parse($input['to'] ?? now())->endOfDay();

        $rows = IncomingItem::query()
            ->with(['createdBy', 'pickupRecord.processedBy', 'pickupRecord.officeBoy'])
            ->whereBetween('arrived_at', [$from, $to])
            ->orderBy('arrived_at')->orderBy('id')
            ->get()
            ->values()
            ->map(function (IncomingItem $item, int $i) {
                $pickup = $item->pickupRecord;

                return [
                    $i + 1,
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
            });

        return ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'rows' => $rows];
    }
}
