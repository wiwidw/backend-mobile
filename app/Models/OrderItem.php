<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'food_listing_id',
        'listing_name',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'quantity'   => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal'   => 'decimal:2',
    ];

    // ──────────────────────────────────────────
    // Relasi
    // ──────────────────────────────────────────

    /**
     * Item ini masuk ke satu pesanan.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Item ini merujuk ke satu food listing.
     * Catatan: listing_name dan unit_price adalah snapshot saat transaksi,
     * sehingga data historis tidak rusak jika listing diubah atau dihapus.
     */
    public function foodListing(): BelongsTo
    {
        return $this->belongsTo(FoodListing::class, 'food_listing_id');
    }
}
