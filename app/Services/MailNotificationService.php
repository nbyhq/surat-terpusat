<?php

namespace App\Services;

use App\Jobs\SendMailNotification;
use App\Models\ActivityLog;
use App\Models\IncomingItem;
use App\Models\PickupRecord;
use Illuminate\Support\Facades\Log;
use Throwable;

class MailNotificationService
{
    public const SENT = 'sent';

    public const QUEUED = 'queued';

    public const MISSING_RECIPIENT = 'missing_recipient';

    public const FAILED = 'failed';

    /**
     * Masukkan pemberitahuan kedatangan surat/paket ke queue.
     *
     * Hasil: queued, missing_recipient, atau failed.
     */
    public function sendIncomingItemReceived(IncomingItem $incomingItem): string
    {
        return $this->deliver($incomingItem, 'kedatangan');
    }

    /**
     * Masukkan pemberitahuan serah terima ke queue.
     *
     * Hasil: queued, missing_recipient, atau failed.
     */
    public function sendPickupCompleted(
        IncomingItem $incomingItem,
        PickupRecord $pickupRecord
    ): string {
        return $this->deliver($incomingItem, 'serah terima', $pickupRecord);
    }

    /**
     * Pesan peringatan untuk operator, atau null bila email berhasil dijadwalkan.
     */
    public function warningFor(string $result, string $event, IncomingItem $incomingItem): ?string
    {
        $isTenant = $incomingItem->recipient_type === 'tenant';
        $tenant = $isTenant ? $incomingItem->tenant : null;

        $itemLabel = $incomingItem->item_type === 'letter'
            ? 'Surat'
            : 'Paket';

        $tenantContact = filled($tenant?->pic_whatsapp)
            ? " WhatsApp PIC: {$tenant->pic_whatsapp}."
            : " Nomor WhatsApp PIC belum tersedia.";

        if ($result === self::MISSING_RECIPIENT && $isTenant) {
            $message = $event === 'kedatangan'
                ? "{$itemLabel} berhasil dicatat, tetapi email pemberitahuan tidak dikirim karena tenant belum memiliki email PIC."
                : "Serah terima {$itemLabel} berhasil dicatat, tetapi email konfirmasi tidak dikirim karena tenant belum memiliki email PIC.";

            return $message
                . " Silakan hubungi PIC secara manual."
                . $tenantContact;
        }

        return match ($result) {
            self::MISSING_RECIPIENT =>
                "Data tersimpan, tetapi email pemberitahuan {$event} tidak dikirim karena alamat email penerima belum tersedia atau tidak valid. Hubungi penerima secara manual.",

            self::FAILED =>
                "Data tersimpan, tetapi email pemberitahuan {$event} gagal dijadwalkan ke antrean. Hubungi penerima secara manual dan laporkan ke administrator bila terus berulang."
                . ($isTenant ? $tenantContact : ''),

            default => null,
        };
    }

    private function deliver(
        IncomingItem $incomingItem,
        string $event,
        ?PickupRecord $pickupRecord = null
    ): string {
        $context = [
            'incoming_item_id' => $incomingItem->id,
            'pickup_record_id' => $pickupRecord?->id,
            'event' => $event,
        ];

        $recipientEmail = $this->getRecipientEmail($incomingItem);

        if ($recipientEmail === null) {
            Log::notice('Email pemberitahuan tidak dikirim karena alamat penerima tidak tersedia.', $context);

            $this->recordIssue($incomingItem, $event, self::MISSING_RECIPIENT);

            return self::MISSING_RECIPIENT;
        }

        try {
            SendMailNotification::dispatch(
                incomingItem: $incomingItem,
                recipientEmail: $recipientEmail,
                event: $event,
                pickupRecord: $pickupRecord,
                actorUserId: auth()->id(),
                ipAddress: request()->ip(),
            );

            return self::QUEUED;
        } catch (Throwable $exception) {
            Log::error('Gagal menjadwalkan email pemberitahuan ke queue.', $context + [
                'exception' => $exception,
            ]);

            $this->recordIssue($incomingItem, $event, self::FAILED);

            return self::FAILED;
        }
    }

    /** Catat email yang tidak terkirim/gagal diantrekan agar bisa ditelusuri di Activity Log. */
    private function recordIssue(IncomingItem $incomingItem, string $event, string $result): void
    {
        rescue(fn () => ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'mail.'.$result,
            'subject_type' => IncomingItem::class,
            'subject_id' => $incomingItem->id,
            'details' => [
                'reference_no' => $incomingItem->reference_no,
                'event' => $event,
            ],
            'ip_address' => request()->ip(),
        ]));
    }

    private function getRecipientEmail(IncomingItem $incomingItem): ?string
    {
        $email = trim((string) $incomingItem->recipient_email_snapshot);

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return null;
        }

        return $email;
    }
}
