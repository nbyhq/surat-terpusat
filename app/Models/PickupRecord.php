<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PickupRecord extends Model
{
    protected $fillable = [
        'incoming_item_id',
        'handover_batch_id',
        'actual_picker_name',
        'actual_picker_type',
        'office_boy_id',
        'processed_by_user_id',
        'photo_path',
        'picked_up_at',
        'notes',
        'is_legacy_record',
    ];

    protected function casts(): array
    {
        return [
            'picked_up_at' => 'datetime',
            'is_legacy_record' => 'boolean',
        ];
    }

    public function incomingItem(): BelongsTo
    {
        return $this->belongsTo(IncomingItem::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by_user_id');
    }

    public function handoverBatch(): BelongsTo
    {
        return $this->belongsTo(HandoverBatch::class);
    }

    public function officeBoy(): BelongsTo
    {
        return $this->belongsTo(OfficeBoy::class);
    }
}
