<?php

namespace App\Services;

use App\Mail\IncomingItemReceivedMail;
use App\Mail\PickupCompletedMail;
use App\Models\ActivityLog;
use App\Models\IncomingItem;
use App\Models\PickupRecord;
use Closure;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MailNotificationService
{
    public const SENT = 'sent';

    public const MISSING_RECIPIENT = 'missing_recipient';

    public const FAILED = 'failed';

    /**
     * Kirim pemberitahuan ketika surat/paket berhasil dicatat.
     *
     * Hasil: sent, missing_recipient, atau failed.
     */
    public function sendIncomingItemReceived(IncomingItem $incomingItem): string
    {
        return $this->deliver(
            $incomingItem,
            'kedatangan',
            fn (string $to) => Mail::to($to)->send(
                new IncomingItemReceivedMail($incomingItem)
            )
        );
    }

    /**
     * Kirim pemberitahuan setelah serah terima berhasil.
     *
     * Hasil: sent, missing_recipient, atau failed.
     */
    public function sendPickupCompleted(
        IncomingItem $incomingItem,
        PickupRecord $pickupRecord
    ): string {
        return $this->deliver(
            $incomingItem,
            'serah terima',
            fn (string $to) => Mail::to($to)->send(
                new PickupCompletedMail($incomingItem, $pickupRecord)
            ),
            ['pickup_record_id' => $pickupRecord->id]
        );
    }

    /**
     * Pesan peringatan untuk operator, atau null bila email berhasil dikirim.
     */
    public function warningFor(string $result, string $event, IncomingItem $incomingItem): ?string
    {
        // Tenant tanpa email: operator perlu menghubungi PIC lewat WhatsApp.
        $contact = $incomingItem->recipient_type === 'tenant' && $incomingItem->tenant?->pic_whatsapp
            ? " WhatsApp PIC: {$incomingItem->tenant->pic_whatsapp}."
            : '';

        return match ($result) {
            self::MISSING_RECIPIENT => "Data tersimpan, tetapi email pemberitahuan {$event} tidak dikirim "
                ."karena penerima belum memiliki alamat email yang valid. Hubungi penerima secara manual.{$contact}",

            self::FAILED => "Data tersimpan, tetapi email pemberitahuan {$event} gagal dikirim. "
                ."Hubungi penerima secara manual dan laporkan ke administrator bila terus berulang.{$contact}",

            default => null,
        };
    }

    private function deliver(
        IncomingItem $incomingItem,
        string $event,
        Closure $send,
        array $context = []
    ): string {
        $context += [
            'incoming_item_id' => $incomingItem->id,
            'event' => $event,
        ];

        $recipientEmail = $this->getRecipientEmail($incomingItem);

        if ($recipientEmail === null) {
            Log::notice('Email pemberitahuan tidak dikirim karena alamat penerima tidak tersedia.', $context);

            $this->recordIssue($incomingItem, $event, self::MISSING_RECIPIENT);

            return self::MISSING_RECIPIENT;
        }

        try {
            $send($recipientEmail);

            return self::SENT;
        } catch (Throwable $exception) {
            Log::error('Gagal mengirim email pemberitahuan.', $context + [
                'exception' => $exception,
            ]);

            $this->recordIssue($incomingItem, $event, self::FAILED);

            return self::FAILED;
        }
    }

    /** Catat email yang tidak terkirim agar bisa ditelusuri di Activity Log. */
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
