<?php

namespace App\Models;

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
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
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
