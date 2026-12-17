<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Device extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id',
        'device_type',
        'brand',
        'model',
        'serial_number',
        'accessories',
        'initial_condition',
        'notes',
    ];

    /**
     * Perangkat dimiliki oleh satu customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Satu perangkat dapat memiliki banyak riwayat layanan perbaikan.
     */
    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    /**
     * Menampilkan nama perangkat secara ringkas.
     */
    public function displayName(): string
    {
        return trim(
            collect([
                $this->device_type,
                $this->brand,
                $this->model,
            ])->filter()->implode(' ')
        );
    }
}