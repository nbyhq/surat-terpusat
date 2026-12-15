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

    /** Store phone numbers in E.164-like Indonesian format: +62 followed by NSN. */
    public function setPhoneAttribute(?string $value): void
    {
        if ($value === null || trim($value) === '') {
            $this->attributes['phone'] = null;
            return;
        }

        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        $this->attributes['phone'] = $digits !== '' ? '+62' . $digits : null;
    }

    /** National number portion without +62, including compatibility with legacy rows. */
    public function getPhoneNationalAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) ($this->attributes['phone'] ?? '')) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return $digits !== '' ? $digits : null;
    }

    /** Human-readable international format for the UI. */
    public function getPhoneInternationalAttribute(): ?string
    {
        return $this->phone_national ? '+62 ' . $this->phone_national : null;
    }

    public function pickupRecords(): HasMany
    {
        return $this->hasMany(PickupRecord::class);
    }
}
