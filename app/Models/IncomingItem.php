<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class IncomingItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'legacy_id',
        'reference_no',
        'arrived_at',
        'sender_name',
        'recipient_type',
        'employee_nipeg',
        'tenant_id',
        'recipient_name_snapshot',
        'recipient_email_snapshot',
        'unit_name',
        'item_type',
        'category',
        'title',
        'tracking_number',
        'status',
        'created_by_user_id',
        'legacy_created_by_name',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'arrived_at' => 'datetime',
            'recorded_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(
            Employee::class,
            'employee_nipeg',
            'nipeg'
        );
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function pickupRecord(): HasOne
    {
        return $this->hasOne(PickupRecord::class);
    }
}
