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

    /** Store WhatsApp numbers in canonical Indonesia format (+62...). */
    public function setPicWhatsappAttribute($value): void
    {
        if ($value === null || trim((string) $value) === '') {
            $this->attributes['pic_whatsapp'] = null;
            return;
        }

        $digits = preg_replace('/\\D+/', '', (string) $value) ?? '';

        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        $this->attributes['pic_whatsapp'] = $digits === '' ? null : '+62' . $digits;
    }

    /** Display legacy and canonical values consistently with a visible country code. */
    public function getPicWhatsappAttribute($value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $digits = preg_replace('/\\D+/', '', (string) $value) ?? '';

        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return $digits === '' ? null : '+62 ' . $digits;
    }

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
