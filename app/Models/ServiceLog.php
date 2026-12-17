<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceLog extends Model
{
    protected $fillable = [
        'service_order_id',
        'user_id',
        'actor_type',
        'old_status',
        'new_status',
        'title',
        'description',
        'is_customer_visible',
    ];

    protected function casts(): array
    {
        return [
            'is_customer_visible' => 'boolean',
        ];
    }

    /**
     * Log dimiliki oleh satu service order.
     */
    public function serviceOrder(): BelongsTo
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    /**
     * User internal yang membuat log.
     * Bisa null jika log dibuat oleh customer atau system.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}