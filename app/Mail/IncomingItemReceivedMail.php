<?php

namespace App\Mail;

use App\Models\IncomingItem;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class IncomingItemReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public IncomingItem $incomingItem
    ) {}

    public function envelope(): Envelope
    {
        $itemLabel = $this->incomingItem->item_type === 'letter'
            ? 'Surat'
            : 'Paket';

        return new Envelope(
            subject: "{$itemLabel} Telah Tiba - {$this->incomingItem->reference_no}"
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.incoming-item-received'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
