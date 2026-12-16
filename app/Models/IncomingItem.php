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
        'notes',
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

    /**
     * Ringkasan jumlah surat/paket dalam satu query
     * (menggantikan 3-8 query COUNT terpisah di dashboard dan halaman daftar).
     *
     * @return array{total:int, pending:int, picked_up:int, today:int, letters:int, packages:int, official:int, non_official:int}
     */
    public static function overviewStats(): array
    {
        $row = static::query()
            ->toBase() // tetap menerapkan soft delete
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("COALESCE(SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END), 0) as pending")
            ->selectRaw("COALESCE(SUM(CASE WHEN status = 'picked_up' THEN 1 ELSE 0 END), 0) as picked_up")
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN arrived_at >= ? AND arrived_at < ? THEN 1 ELSE 0 END), 0) as today',
                [today()->toDateTimeString(), today()->addDay()->toDateTimeString()]
            )
            ->selectRaw("COALESCE(SUM(CASE WHEN item_type = 'letter' THEN 1 ELSE 0 END), 0) as letters")
            ->selectRaw("COALESCE(SUM(CASE WHEN item_type = 'package' THEN 1 ELSE 0 END), 0) as packages")
            ->selectRaw("COALESCE(SUM(CASE WHEN category = 'official' THEN 1 ELSE 0 END), 0) as official")
            ->selectRaw("COALESCE(SUM(CASE WHEN category = 'non_official' THEN 1 ELSE 0 END), 0) as non_official")
            ->first();

        return array_map('intval', (array) $row);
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
