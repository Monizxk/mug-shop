<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'total_amount',
        'status',
        'payment_status',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    // Статуси замовлення
    public static $statuses = [
        'pending' => 'В очікуванні',
        'processing' => 'В обробці',
        'shipped' => 'Відправлено',
        'delivered' => 'Доставлено',
        'cancelled' => 'Скасовано',
    ];

    // Статуси оплати
    public static $paymentStatuses = [
        'pending' => 'Очікує оплати',
        'paid' => 'Оплачено',
        'failed' => 'Помилка оплати',
        'refunded' => 'Повернуто',
    ];

    // Методи оплати
    public static $paymentMethods = [
        'cash' => 'Готівка при отриманні',
        'card' => 'Картка',
        'online' => 'Онлайн оплата',
    ];

    /**
     * Generate unique order number
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (!$order->order_number) {
                $order->order_number = 'ORD-' . strtoupper(uniqid());
            }
        });
    }

    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get status name in Ukrainian
     */
    public function getStatusNameAttribute()
    {
        return self::$statuses[$this->status] ?? $this->status;
    }

    /**
     * Get payment status name in Ukrainian
     */
    public function getPaymentStatusNameAttribute()
    {
        return self::$paymentStatuses[$this->payment_status] ?? $this->payment_status;
    }

    /**
     * Get payment method name in Ukrainian
     */
    public function getPaymentMethodNameAttribute()
    {
        return self::$paymentMethods[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Scope for filtering by status
     */
    public function scopeStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Scope for filtering by payment status
     */
    public function scopePaymentStatus($query, $paymentStatus)
    {
        if ($paymentStatus) {
            return $query->where('payment_status', $paymentStatus);
        }
        return $query;
    }


}
