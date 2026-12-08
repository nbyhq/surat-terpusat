<?php

namespace App\Models\Builders;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Builder;
use LogicException;

/**
 * Query builder khusus Employee yang menolak semua operasi tulis
 * (insert, update, delete, upsert, dll.) kecuali saat diizinkan.
 *
 * Semua penulisan lewat Eloquent (create, save, update, delete, updateOrCreate,
 * dan query massal) berujung ke builder ini, sehingga satu pengaman cukup.
 */
class EmployeeBuilder extends Builder
{
    /** Method penulis yang diteruskan Eloquent ke query builder dasar lewat __call. */
    private const FORWARDED_WRITES = [
        'insert',
        'insertGetId',
        'insertOrIgnore',
        'insertUsing',
        'insertOrIgnoreUsing',
        'updateOrInsert',
        'truncate',
    ];

    public function update(array $values)
    {
        $this->guardWrite();

        return parent::update($values);
    }

    public function upsert(array $values, $uniqueBy, $update = null)
    {
        $this->guardWrite();

        return parent::upsert($values, $uniqueBy, $update);
    }

    public function increment($column, $amount = 1, array $extra = [])
    {
        $this->guardWrite();

        return parent::increment($column, $amount, $extra);
    }

    public function decrement($column, $amount = 1, array $extra = [])
    {
        $this->guardWrite();

        return parent::decrement($column, $amount, $extra);
    }

    public function delete()
    {
        $this->guardWrite();

        return parent::delete();
    }

    public function forceDelete()
    {
        $this->guardWrite();

        return parent::forceDelete();
    }

    public function __call($method, $parameters)
    {
        if (in_array($method, self::FORWARDED_WRITES, true)) {
            $this->guardWrite();
        }

        return parent::__call($method, $parameters);
    }

    private function guardWrite(): void
    {
        if (! Employee::writesAllowed()) {
            throw new LogicException(
                'Data pegawai bersifat read-only: sumbernya adalah ERP dan hanya diubah oleh `php artisan employees:sync`.'
            );
        }
    }
}
