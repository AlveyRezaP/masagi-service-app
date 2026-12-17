<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_type',
        'name',
        'phone',
        'email',
        'address',
        'institution_name',
        'institution_contact_person',
        'institution_phone',
        'notes',
    ];

    /**
     * Customer dapat memiliki banyak perangkat.
     */
    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    /**
     * Customer dapat memiliki banyak layanan perbaikan.
     */
    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    /**
     * Mengecek apakah customer termasuk instansi.
     */
    public function isInstitution(): bool
    {
        return $this->customer_type === 'instansi';
    }
}