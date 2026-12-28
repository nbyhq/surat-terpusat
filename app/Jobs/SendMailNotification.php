<?php

namespace App\Jobs;

use App\Mail\IncomingItemReceivedMail;
use App\Mail\PickupCompletedMail;
use App\Models\ActivityLog;
use App\Models\IncomingItem;
use App\Models\PickupRecord;
use DateTimeInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\RateLimited;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use LogicException;
use Throwable;

class SendMailNotification implements ShouldQueue
{
    use Queueable;

    // Hanya dihitung gagal bila terjadi error sungguhan (bukan saat ditahan RateLimited).
    public int $maxExceptions = 3;

    // Jeda retry jika SMTP melempar exception (detik).
    public array $backoff = [15, 30];

    // Aman di bawah retry_after database queue (90 detik di config/queue.php).
    public int $timeout = 30;

    public function __construct(
        public IncomingItem $incomingItem,
        public string $recipientEmail,
        public string $event,
        public ?PickupRecord $pickupRecord = null,
        public ?int $actorUserId = null,
        public ?string $ipAddress = null,
    ) {}

    // Batas waktu menunggu giliran di queue (mencakup max:100 kiriman x 11 detik ≈ 18,3 menit).
    // Karena retryUntil() ada, Laravel mengabaikan $tries sehingga pelepasan dari RateLimited tidak memutus job di percobaan ke-4.
    public function retryUntil(): DateTimeInterface
    {
        return now()->addMinutes(30);
    }

    /**
     * @return array<int, object>
     */
    public function middleware(): array
    {
        return [new RateLimited('mailtrap')];
    }

    public function handle(): void
    {
        $mailable = match ($this->event) {
            'kedatangan' => new IncomingItemReceivedMail($this->incomingItem),
            'serah terima' => new PickupCompletedMail(
                $this->incomingItem,
                $this->pickupRecord ?? throw new LogicException('PickupRecord wajib ada untuk email serah terima.')
            ),
            default => throw new InvalidArgumentException("Event email tidak dikenali: {$this->event}"),
        };

        Mail::to($this->recipientEmail)->send($mailable);
    }

    public function failed(?Throwable $exception = null): void
    {
        Log::error('Gagal mengirim email pemberitahuan dari queue.', [
            'incoming_item_id' => $this->incomingItem->id,
            'pickup_record_id' => $this->pickupRecord?->id,
            'event' => $this->event,
            'recipient' => $this->recipientEmail,
            'exception' => $exception,
        ]);

        rescue(fn () => ActivityLog::create([
            'user_id' => $this->actorUserId,
            'action' => 'mail.failed',
            'subject_type' => IncomingItem::class,
            'subject_id' => $this->incomingItem->id,
            'details' => [
                'reference_no' => $this->incomingItem->reference_no,
                'event' => $this->event,
                'error' => $exception?->getMessage(),
            ],
            'ip_address' => $this->ipAddress,
        ]));
    }
}
