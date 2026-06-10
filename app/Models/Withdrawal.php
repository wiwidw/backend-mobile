<?php

namespace App\Models;

use App\Enums\WithdrawalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Withdrawal extends Model
{
    protected $table = 'withdrawals';

    /**
     * Withdrawals tidak pakai timestamps() bawaan Laravel.
     * Sesuai migrasi: kita kelola sendiri requested_at, processed_at, completed_at.
     */
    public $timestamps = false;

    protected $fillable = [
        'merchant_id',
        'amount',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'status',
        'admin_id',
        'admin_notes',
        'transfer_proof_url',
        'requested_at',
        'processed_at',
        'completed_at',
    ];

    protected $casts = [
        'status'       => WithdrawalStatus::class,
        'amount'       => 'decimal:2',
        'requested_at' => 'datetime',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // ──────────────────────────────────────────
    // Helper: cek status penarikan dana
    // ──────────────────────────────────────────

    public function isPending(): bool
    {
        return $this->status === WithdrawalStatus::PENDING;
    }

    public function isProcessing(): bool
    {
        return $this->status === WithdrawalStatus::PROCESSING;
    }

    public function isCompleted(): bool
    {
        return $this->status === WithdrawalStatus::COMPLETED;
    }

    public function isRejected(): bool
    {
        return $this->status === WithdrawalStatus::REJECTED;
    }

    // ──────────────────────────────────────────
    // Relasi
    // ──────────────────────────────────────────

    /**
     * Penarikan dana diajukan oleh satu merchant.
     */
    public function merchantProfile(): BelongsTo
    {
        return $this->belongsTo(MerchantProfile::class, 'merchant_id');
    }

    /**
     * Penarikan dana diproses oleh satu admin.
     * Nullable karena admin belum tentu sudah menangani.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
