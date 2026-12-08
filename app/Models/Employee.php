<?php

namespace App\Models;

use App\Models\Builders\EmployeeBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $primaryKey = 'nipeg';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'nipeg',
        'name',
        'email',
        'directorate',
        'division',
        'section',
        'job_title',
        'is_active',
        'synced_at',
    ];

    /** Bernilai true hanya selama employees:sync menulis data. */
    private static bool $syncWritesAllowed = false;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'synced_at' => 'datetime',
        ];
    }

    public function newEloquentBuilder($query): EmployeeBuilder
    {
        return new EmployeeBuilder($query);
    }

    /**
     * Jalankan $callback dengan izin menulis. Hanya dipakai oleh proses sinkronisasi ERP.
     */
    public static function allowSyncWrites(callable $callback): mixed
    {
        $previous = self::$syncWritesAllowed;
        self::$syncWritesAllowed = true;

        try {
            return $callback();
        } finally {
            self::$syncWritesAllowed = $previous;
        }
    }

    /**
     * Penulisan diizinkan saat sinkronisasi berjalan, atau di environment yang
     * terdaftar di config('erp.employee_writable_environments') (data demo/test).
     */
    public static function writesAllowed(): bool
    {
        return self::$syncWritesAllowed
            || app()->environment(config('erp.employee_writable_environments', []));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function incomingItems(): HasMany
    {
        return $this->hasMany(
            IncomingItem::class,
            'employee_nipeg',
            'nipeg'
        );
    }
}
