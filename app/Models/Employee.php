<?php

namespace App\Models;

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
    ];

    public function incomingItems(): HasMany
    {
        return $this->hasMany(
            IncomingItem::class,
            'employee_nipeg',
            'nipeg'
        );
    }
}
