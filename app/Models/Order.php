<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'Pending',
        'Confirmed',
        'Preparing',
        'Ready for Pickup',
        'Completed',
        'Cancelled',
    ];

    protected $fillable = [
        'user_id',
        'total_amount',
        'order_type',
        'pickup_date',
        'pickup_time',
        'order_status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
