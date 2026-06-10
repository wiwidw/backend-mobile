<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $table = 'payments';

    /**
     * Payment tidak pakai timestamps() bawaan Laravel.
     * Kita kelola sendiri: hanya ada created_at dan paid_at.
     */
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'payment_gateway',
        'transaction_id',
        'amount',
        'status',
        'payment_proof_url',
        'paid_at',
        'expired_at',
        'created_at',
    ];

    protected $casts = [
        'status'     => PaymentStatus::class,
        'amount'     => 'decimal:2',
        'paid_at'    => 'datetime',
        'expired_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    // ──────────────────────────────────────────
    // Helper: cek status pembayaran
    // ──────────────────────────────────────────

    public function isPaid(): bool
    {
        return $this->status === PaymentStatus::PAID;
    }

    public function isPending(): bool
    {
        return $this->status === PaymentStatus::PENDING;
    }

    public function isFailed(): bool
    {
        return $this->status === PaymentStatus::FAILED;
    }

    public function isExpired(): bool
    {
        return $this->status === PaymentStatus::EXPIRED;
    }

    // ──────────────────────────────────────────
    // Relasi
    // ──────────────────────────────────────────

    /**
     * Record pembayaran ini terkait dengan satu pesanan.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
