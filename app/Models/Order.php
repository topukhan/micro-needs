<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'transaction_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'order_status',
        'payment_status',
        'payment_method',
        'currency',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'order_status' => OrderStatus::class,
        'payment_status' => PaymentStatus::class,
    ];

    public function orderItems(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\OrderItem::class);
    }

    public function getOrderStatusLabelAttribute(): string
    {
        return $this->order_status?->getLabel() ?? 'N/A';
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return $this->payment_status?->getLabel() ?? 'N/A';
    }

    public function getOrderStatusColorAttribute(): string
    {
        return $this->order_status?->getColor() ?? 'secondary';
    }

    public function getPaymentStatusColorAttribute(): string
    {
        return $this->payment_status?->getColor() ?? 'secondary';
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD';
        $timestamp = now()->format('Ymd');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

        return "{$prefix}{$timestamp}{$random}";
    }

    public function updateStatuses(OrderStatus $orderStatus, PaymentStatus $paymentStatus): void
    {
        $this->update([
            'order_status' => $orderStatus,
            'payment_status' => $paymentStatus,
        ]);
    }
}
