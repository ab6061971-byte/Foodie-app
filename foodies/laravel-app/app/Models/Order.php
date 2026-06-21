<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'delivery_address',
        'payment_method',
        'order_type',
        'total_amount',
        'status',
        'rider_id',
        'order_items',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'order_items' => 'array',
    ];

    public function rider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rider_id');
    }

    public function feedback()
    {
        return $this->hasOne(Feedback::class);
    }
}
