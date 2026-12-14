<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficeBoy extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'unit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function pickupRecords(): HasMany
    {
        return $this->hasMany(PickupRecord::class);
    }
}
