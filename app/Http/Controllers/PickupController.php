<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\HandoverBatch;
use App\Models\IncomingItem;
use App\Models\OfficeBoy;
use App\Models\PickupRecord;
use App\Services\MailNotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PickupController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route(
            'operator.incoming-items.index',
            $request->query()
        );
    }

    /**
     * Terima pilihan beberapa kiriman dari checkbox tabel.
     */
    public function prepareBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'incoming_item_ids' => ['required', 'array', 'min:2', 'max:100'],
            'incoming_item_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('incoming_items', 'id')->whereNull('deleted_at'),
            ],
        ]);

        $ids = array_map('intval', $validated['incoming_item_ids']);

        $items = IncomingItem::query()
            ->whereIn('id', $ids)
            ->where('status', 'pending')
            ->get();

        if ($items->count() !== count($ids)) {
            throw ValidationException::withMessages([
                'incoming_item_ids' => 'Sebagian kiriman sudah tidak tersedia atau sudah diserahkan.',
            ]);
        }

        return redirect()->route(
            'operator.handovers.bulk.create',
            ['incoming_item_ids' => $ids]
        );
    }

    /**
     * Tampilkan halaman konfirmasi serah terima massal.
     */
    public function createBulk(Request $request)
    {
        $validated = $request->validate([
            'incoming_item_ids' => ['required', 'array', 'min:2', 'max:100'],
            'incoming_item_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('incoming_items', 'id')->whereNull('deleted_at'),
            ],
        ]);

        $ids = array_map('intval', $validated['incoming_item_ids']);

        $items = IncomingItem::query()
            ->whereIn('id', $ids)
            ->where('status', 'pending')
            ->orderByDesc('arrived_at')
            ->get();

        if ($items->count() !== count($ids)) {
            throw ValidationException::withMessages([
                'incoming_item_ids' => 'Sebagian kiriman sudah diserahkan atau tidak tersedia.',
            ]);
        }

        $officeBoys = OfficeBoy::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Penerima Sendiri hanya dapat dipilih jika seluruh
        // kiriman memiliki identitas penerima yang sama.
        $sameRecipient = $items->every(
            fn (IncomingItem $item) => filled($item->recipient_name_snapshot)
        ) && $items->map(
            fn (IncomingItem $item) => $this->recipientIdentityKey($item)
        )->unique()->count() === 1;

        return view('handovers.bulk', compact(
            'items',
            'officeBoys',
            'sameRecipient'
        ));
    }

    /**
     * Proses beberapa kiriman menggunakan satu OB dan satu foto.
     */
    public function storeBulk(
        Request $request,
        MailNotificationService $mailNotificationService
    ): RedirectResponse {
        $validated = $request->validate([
            'incoming_item_ids' => ['required', 'array', 'min:2', 'max:100'],
            'incoming_item_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('incoming_items', 'id')->whereNull('deleted_at'),
            ],

            'actual_picker_type' => [
                'required',
                Rule::in(['recipient', 'office_boy', 'other']),
            ],

            'office_boy_id' => [
                'exclude_unless:actual_picker_type,office_boy',
                'required',
                'integer',
                Rule::exists('office_boys', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'other_picker_name' => [
                'exclude_unless:actual_picker_type,other',
                'required',
                'string',
                'max:150',
            ],

            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $ids = array_map('intval', $validated['incoming_item_ids']);
        $pickerType = $validated['actual_picker_type'];

        $officeBoy = null;

        if ($pickerType === 'office_boy') {
            $officeBoy = OfficeBoy::query()
                ->where('is_active', true)
                ->findOrFail($validated['office_boy_id']);
        }

        $otherPickerName = $pickerType === 'other'
            ? trim($validated['other_picker_name'])
            : null;

        // Foto hanya disimpan sekali pada transaksi batch.
        $photoPath = Storage::disk('local')->putFile(
            'pickup-proofs/batches',
            $request->file('photo')
        );

        if (! is_string($photoPath) || $photoPath === '') {
            return back()
                ->withErrors([
                    'photo' => 'Foto bukti serah terima gagal disimpan. Silakan ambil foto kembali.',
                ])
                ->withInput();
        }

        $pickedUpAt = now();
        $notes = $validated['notes'] ?? null;

        try {
            [$processedItems, $recordsByItemId, $actualPickerName] = DB::transaction(function () use (
                $ids,
                $pickerType,
                $officeBoy,
                $otherPickerName,
                $request,
                $photoPath,
                $pickedUpAt,
                $notes
            ) {
                $lockedItems = IncomingItem::query()
                    ->whereIn('id', $ids)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($lockedItems->count() !== count($ids)) {
                    throw ValidationException::withMessages([
                        'incoming_item_ids' => 'Daftar kiriman berubah. Silakan pilih ulang.',
                    ]);
                }

                foreach ($lockedItems as $item) {
                    if (
                        $item->status !== 'pending'
                        || $item->pickupRecord()->exists()
                    ) {
                        throw ValidationException::withMessages([
                            'incoming_item_ids' => 'Salah satu kiriman sudah diserahkan. Silakan pilih ulang.',
                        ]);
                    }
                }

                // Tentukan satu identitas pengambil untuk seluruh batch.
                if ($pickerType === 'recipient') {
                    $recipientKeys = $lockedItems
                        ->map(fn (IncomingItem $item) => $this->recipientIdentityKey($item))
                        ->unique();

                    $actualPickerName = trim(
                        (string) $lockedItems->first()->recipient_name_snapshot
                    );

                    if (
                        $recipientKeys->count() !== 1
                        || $actualPickerName === ''
                    ) {
                        throw ValidationException::withMessages([
                            'actual_picker_type' =>
                                'Penerima Sendiri hanya dapat dipilih jika seluruh kiriman ditujukan kepada penerima yang sama.',
                        ]);
                    }
                } elseif ($pickerType === 'office_boy') {
                    $actualPickerName = $officeBoy->name;
                } else {
                    $actualPickerName = $otherPickerName;
                }

                $batch = HandoverBatch::create([
                    'office_boy_id' => $officeBoy?->id,
                    'actual_picker_type' => $pickerType,
                    'actual_picker_name' => $actualPickerName,
                    'processed_by_user_id' => $request->user()->id,
                    'photo_path' => $photoPath,
                    'picked_up_at' => $pickedUpAt,
                    'notes' => $notes,
                ]);

                $recordsByItemId = [];

                foreach ($lockedItems as $item) {
                    $pickupRecord = PickupRecord::create([
                        'incoming_item_id' => $item->id,
                        'handover_batch_id' => $batch->id,
                        'actual_picker_name' => $actualPickerName,
                        'actual_picker_type' => $pickerType,
                        'office_boy_id' => $officeBoy?->id,
                        'processed_by_user_id' => $request->user()->id,

                        // Foto batch tidak digandakan pada setiap record.
                        'photo_path' => null,

                        'picked_up_at' => $pickedUpAt,
                        'notes' => $notes,
                        'is_legacy_record' => false,
                    ]);

                    $item->update([
                        'status' => 'picked_up',
                    ]);

                    ActivityLog::create([
                        'user_id' => $request->user()->id,
                        'action' => 'pickup.completed',
                        'subject_type' => IncomingItem::class,
                        'subject_id' => $item->id,
                        'details' => [
                            'reference_no' => $item->reference_no,
                            'recipient_name' => $item->recipient_name_snapshot,
                            'actual_picker_name' => $actualPickerName,
                            'actual_picker_type' => $pickerType,
                            'office_boy_id' => $officeBoy?->id,
                            'pickup_record_id' => $pickupRecord->id,
                            'handover_batch_id' => $batch->id,
                            'batch_item_count' => $lockedItems->count(),
                        ],
                        'ip_address' => $request->ip(),
                    ]);

                    $recordsByItemId[$item->id] = $pickupRecord;
                }

                return [$lockedItems, $recordsByItemId, $actualPickerName];
            }, 3);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($photoPath);
            throw $exception;
        }

        // Batasi pengiriman email massal agar tidak melewati rate limit Mailtrap.
        $mailWarnings = [];
        $mailIndex = 0;

        foreach ($processedItems as $item) {
            // Mailtrap Free membatasi 1 email per 10 detik.
            if ($mailIndex > 0) {
                sleep(11);
            }

            $mailIndex++;
            $item->refresh();

            try {
                $mailResult = $mailNotificationService->sendPickupCompleted(
                    $item,
                    $recordsByItemId[$item->id]
                );

                $warning = $mailNotificationService->warningFor(
                    $mailResult,
                    'serah terima',
                    $item
                );

                if (is_string($warning) && $warning !== '') {
                    $mailWarnings[] = $warning;
                }
            } catch (Throwable $exception) {
                report($exception);

                $mailWarnings[] = 'Notifikasi email untuk referensi '
                    . ($item->reference_no ?: $item->id)
                    . ' tidak berhasil dikirim.';
            }
        }

        $response = redirect()
            ->route('operator.incoming-items.index', ['status' => 'picked_up'])
            ->with(
                'success',
                count($processedItems)
                    . ' kiriman berhasil diserahkan kepada '
                    . $actualPickerName
                    . '. Satu foto bukti tersimpan untuk seluruh kiriman.'
            );

        if ($mailWarnings !== []) {
            $response->with(
                'mail_warning',
                implode(' ', array_unique($mailWarnings))
            );
        }

        return $response;
    }

    private function recipientIdentityKey(IncomingItem $item): string
    {
        if ($item->recipient_type === 'employee' && filled($item->employee_nipeg)) {
            return 'employee:' . $item->employee_nipeg;
        }

        if ($item->recipient_type === 'tenant' && $item->tenant_id !== null) {
            return 'tenant:' . $item->tenant_id;
        }

        return 'snapshot:'
            . $item->recipient_type
            . ':'
            . mb_strtolower(trim((string) $item->recipient_name_snapshot));
    }

    public function show(IncomingItem $incomingItem)
    {
        $incomingItem->load([
            'employee',
            'tenant',
            'pickupRecord.officeBoy',
            'pickupRecord.processedBy',
            'pickupRecord.handoverBatch',
        ]);

        $officeBoys = OfficeBoy::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('handovers.show', compact(
            'incomingItem',
            'officeBoys'
        ));
    }

    public function store(Request $request, IncomingItem $incomingItem, MailNotificationService $mailNotificationService): RedirectResponse
    {
        $validated = $request->validate([
            'actual_picker_type' => [
                'required',
                Rule::in(['recipient', 'office_boy', 'other']),
            ],

            'office_boy_id' => [
                'exclude_unless:actual_picker_type,office_boy',
                'required',
                'integer',
                Rule::exists('office_boys', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'other_picker_name' => [
                'exclude_unless:actual_picker_type,other',
                'required',
                'string',
                'max:150',
            ],

            'photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($incomingItem->status !== 'pending') {
            throw ValidationException::withMessages([
                'incoming_item' => 'Surat atau paket ini sudah diserahkan sebelumnya.',
            ]);
        }

        $officeBoy = null;

        if ($validated['actual_picker_type'] === 'recipient') {
            $actualPickerName = trim(
                (string) $incomingItem->recipient_name_snapshot
            );

            if ($actualPickerName === '') {
                throw ValidationException::withMessages([
                    'actual_picker_type' => 'Nama penerima tidak tersedia pada transaksi ini.',
                ]);
            }
        } elseif ($validated['actual_picker_type'] === 'office_boy') {
            $officeBoy = OfficeBoy::query()
                ->where('is_active', true)
                ->findOrFail($validated['office_boy_id']);

            $actualPickerName = $officeBoy->name;
        } else {
            $actualPickerName = trim($validated['other_picker_name']);
        }

        // Simpan bukti foto pada disk private, bukan folder public.
        $photoPath = Storage::disk('local')->putFile(
            'pickup-proofs',
            $request->file('photo')
        );

        if (! is_string($photoPath) || $photoPath === '') {
            return back()
                ->withErrors([
                    'photo' => 'Foto bukti serah terima gagal disimpan. Silakan ambil foto kembali.',
                ])
                ->withInput();
        }

        try {
            $pickupRecord = DB::transaction(function () use (
                $incomingItem,
                $validated,
                $officeBoy,
                $actualPickerName,
                $photoPath,
                $request
            ) {
                // Mengunci transaksi agar tidak diproses dua kali secara bersamaan.
                $lockedItem = IncomingItem::query()
                    ->lockForUpdate()
                    ->findOrFail($incomingItem->id);

                if (
                    $lockedItem->status !== 'pending'
                    || $lockedItem->pickupRecord()->exists()
                ) {
                    throw ValidationException::withMessages([
                        'incoming_item' => 'Transaksi ini sudah memiliki catatan serah terima.',
                    ]);
                }

                $pickupRecord = PickupRecord::create([
                    'incoming_item_id' => $lockedItem->id,
                    'actual_picker_name' => $actualPickerName,
                    'actual_picker_type' => $validated['actual_picker_type'],
                    'office_boy_id' => $officeBoy?->id,
                    'processed_by_user_id' => $request->user()->id,
                    'photo_path' => $photoPath,
                    'picked_up_at' => now(),
                    'notes' => $validated['notes'] ?? null,
                    'is_legacy_record' => false,
                ]);

                $lockedItem->update([
                    'status' => 'picked_up',
                ]);

                ActivityLog::create([
                    'user_id' => $request->user()->id,
                    'action' => 'pickup.completed',
                    'subject_type' => IncomingItem::class,
                    'subject_id' => $lockedItem->id,
                    'details' => [
                        'reference_no' => $lockedItem->reference_no,
                        'recipient_name' => $lockedItem->recipient_name_snapshot,
                        'actual_picker_name' => $actualPickerName,
                        'actual_picker_type' => $validated['actual_picker_type'],
                        'office_boy_id' => $officeBoy?->id,
                        'pickup_record_id' => $pickupRecord->id,
                    ],
                    'ip_address' => $request->ip(),
                ]);

                return $pickupRecord;
            });
        } catch (Throwable $exception) {
            // Hapus foto jika transaksi database gagal.
            Storage::disk('local')->delete($photoPath);

            throw $exception;
        }

        // Kirim pemberitahuan setelah status dan catatan serah terima tersimpan.
        $incomingItem->refresh();

        $mailResult = $mailNotificationService->sendPickupCompleted(
            $incomingItem,
            $pickupRecord
        );

        return redirect()
            ->route('operator.incoming-items.index', ['status' => 'picked_up'])
            ->with('success', 'Serah terima berhasil dikonfirmasi dan bukti foto tersimpan.')
            ->with('mail_warning', $mailNotificationService->warningFor($mailResult, 'serah terima', $incomingItem));
    }

    public function photo(PickupRecord $pickupRecord): StreamedResponse
    {
        $pickupRecord->loadMissing('handoverBatch');

        // Foto bisa berasal dari catatan satuan atau dari batch massal.
        $photoPath = $pickupRecord->photo_path
            ?: $pickupRecord->handoverBatch?->photo_path;

        abort_unless(
            is_string($photoPath)
            && str_starts_with($photoPath, 'pickup-proofs/'),
            404
        );

        abort_unless(
            Storage::disk('local')->exists($photoPath),
            404
        );

        return Storage::disk('local')->response(
            $photoPath,
            basename($photoPath),
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
