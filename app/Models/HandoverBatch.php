<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HandoverBatch extends Model
{
    protected $fillable = [
        'office_boy_id',
        'actual_picker_type',
        'actual_picker_name',
        'processed_by_user_id',
        'photo_path',
        'picked_up_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'picked_up_at' => 'datetime',
        ];
    }

    public function officeBoy(): BelongsTo
    {
        return $this->belongsTo(OfficeBoy::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by_user_id');
    }

    public function pickupRecords(): HasMany
    {
        return $this->hasMany(PickupRecord::class);
    }
}
