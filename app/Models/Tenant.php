<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'legacy_id',
        'name',
        'location',
        'pic_name',
        'pic_whatsapp',
        'pic_email',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function incomingItems(): HasMany
    {
        return $this->hasMany(IncomingItem::class);
    }
}
