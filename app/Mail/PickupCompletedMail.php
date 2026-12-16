<?php

namespace App\Mail;

use App\Models\IncomingItem;
use App\Models\PickupRecord;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PickupCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public IncomingItem $incomingItem,
        public PickupRecord $pickupRecord
    ) {}

    public function envelope(): Envelope
    {
        $itemLabel = $this->incomingItem->item_type === 'letter'
            ? 'Surat'
            : 'Paket';

        return new Envelope(
            subject: "{$itemLabel} Telah Diserahkan - {$this->incomingItem->reference_no}"
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pickup-completed'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
