<?php

namespace App\Models;

use App\Enums\CancelledBy;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $table = 'orders';

    /**
     * Order tidak pakai timestamps() bawaan Laravel.
     * Kita kelola sendiri: ordered_at, updated_at, dst.
     */
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'merchant_id',
        'pickup_code',
        'status',
        'total_amount',
        'payment_method',
        'ordered_at',
        'expires_at',
        'confirmed_at',
        'completed_at',
        'rejected_at',
        'expired_at',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
        'updated_at',
    ];

    protected $casts = [
        'status'         => OrderStatus::class,
        'payment_method' => PaymentMethod::class,
        'cancelled_by'   => CancelledBy::class,
        'total_amount'   => 'decimal:2',
        'ordered_at'     => 'datetime',
        'expires_at'     => 'datetime',
        'confirmed_at'   => 'datetime',
        'completed_at'   => 'datetime',
        'rejected_at'    => 'datetime',
        'expired_at'     => 'datetime',
        'cancelled_at'   => 'datetime',
        'updated_at'     => 'datetime',
    ];

    // ──────────────────────────────────────────
    // Helper: cek status pesanan
    // ──────────────────────────────────────────

    public function isPending(): bool
    {
        return $this->status === OrderStatus::PENDING;
    }

    public function isConfirmed(): bool
    {
        return $this->status === OrderStatus::CONFIRMED;
    }

    public function isReady(): bool
    {
        return $this->status === OrderStatus::READY;
    }

    public function isCompleted(): bool
    {
        return $this->status === OrderStatus::COMPLETED;
    }

    public function isRejected(): bool
    {
        return $this->status === OrderStatus::REJECTED;
    }

    public function isExpired(): bool
    {
        return $this->status === OrderStatus::EXPIRED;
    }

    public function isCancellable(): bool
    {
        return $this->status === OrderStatus::PENDING
            || $this->status === OrderStatus::CONFIRMED;
    }

    // ──────────────────────────────────────────
    // Relasi
    // ──────────────────────────────────────────

    /**
     * Pesanan dibuat oleh satu user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Pesanan ditujukan ke satu merchant.
     */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(MerchantProfile::class, 'merchant_id');
    }

    /**
     * Satu pesanan memiliki banyak item makanan.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    /**
     * Satu pesanan memiliki satu atau lebih record pembayaran (untuk retry).
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'order_id');
    }

    /**
     * Ambil record pembayaran yang paling terakhir.
     */
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class, 'order_id')
                    ->latestOfMany('created_at');
    }
}
