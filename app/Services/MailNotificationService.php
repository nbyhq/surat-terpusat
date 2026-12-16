<?php

namespace App\Services;

use App\Mail\IncomingItemReceivedMail;
use App\Mail\PickupCompletedMail;
use App\Models\IncomingItem;
use App\Models\PickupRecord;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MailNotificationService
{
    /**
     * Kirim pemberitahuan ketika surat/paket berhasil dicatat.
     *
     * Hasil: sent, missing_recipient, atau failed.
     */
    public function sendIncomingItemReceived(IncomingItem $incomingItem): string
    {
        $recipientEmail = $this->getRecipientEmail($incomingItem);

        if ($recipientEmail === null) {
            Log::notice('Email kedatangan tidak dikirim karena alamat penerima tidak tersedia.', [
                'incoming_item_id' => $incomingItem->id,
            ]);

            return 'missing_recipient';
        }

        try {
            Mail::to($recipientEmail)->send(
                new IncomingItemReceivedMail($incomingItem)
            );

            return 'sent';
        } catch (Throwable $exception) {
            Log::error('Gagal mengirim email pemberitahuan kedatangan.', [
                'incoming_item_id' => $incomingItem->id,
                'exception' => $exception,
            ]);

            return 'failed';
        }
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
        $recipientEmail = $this->getRecipientEmail($incomingItem);

        if ($recipientEmail === null) {
            Log::notice('Email serah terima tidak dikirim karena alamat penerima tidak tersedia.', [
                'incoming_item_id' => $incomingItem->id,
                'pickup_record_id' => $pickupRecord->id,
            ]);

            return 'missing_recipient';
        }

        try {
            Mail::to($recipientEmail)->send(
                new PickupCompletedMail($incomingItem, $pickupRecord)
            );

            return 'sent';
        } catch (Throwable $exception) {
            Log::error('Gagal mengirim email pemberitahuan serah terima.', [
                'incoming_item_id' => $incomingItem->id,
                'pickup_record_id' => $pickupRecord->id,
                'exception' => $exception,
            ]);

            return 'failed';
        }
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
