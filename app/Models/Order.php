<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'shipped', 'delivered', 'cancelled'];

    public const PAYMENT_METHODS = [
        'card' => 'Credit / debit card',
        'paypal' => 'PayPal',
        'cod' => 'Cash on delivery',
    ];

    protected $fillable = [
        'user_id',
        'total',
        'status',
        'payment_method',
        'payment_status',
        'payment_reference',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? ucfirst((string) $this->payment_method);
    }

    /** Bootstrap colour name for the payment status badge. */
    public function paymentStatusColor(): string
    {
        return match ($this->payment_status) {
            'paid' => 'success',
            'failed' => 'danger',
            default => 'warning',
        };
    }

    /** Bootstrap colour name for the order status badge. */
    public function statusColor(): string
    {
        return match ($this->status) {
            'shipped' => 'info',
            'delivered' => 'success',
            'cancelled' => 'secondary',
            default => 'warning',
        };
    }
}
