<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration ini memperbaiki tabel payments yang sebelumnya hanya berisi id dan timestamps.
 * Kolom ditambahkan sesuai data-dictionary.md:
 * - order_id          : FK ke orders
 * - payment_gateway   : nama gateway (manual, midtrans, xendit)
 * - transaction_id    : ID dari gateway (nullable untuk manual)
 * - amount            : nominal yang dibayarkan
 * - status            : status pembayaran
 * - payment_proof_url : URL bukti transfer untuk pembayaran manual
 * - paid_at           : waktu pembayaran dikonfirmasi
 * - expired_at        : batas waktu dari gateway
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id')->after('id');
            $table->string('payment_gateway', 50)->after('order_id');
            $table->string('transaction_id', 255)->nullable()->after('payment_gateway');
            $table->decimal('amount', 10, 2)->after('transaction_id');
            $table->enum('status', ['pending', 'paid', 'failed', 'refunded', 'expired'])
                  ->default('pending')
                  ->after('amount');
            $table->string('payment_proof_url', 500)->nullable()->after('status');
            $table->timestamp('paid_at')->nullable()->after('payment_proof_url');
            $table->timestamp('expired_at')->nullable()->after('paid_at');

            $table->foreign('order_id')
                  ->references('id')
                  ->on('orders')
                  ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropColumn([
                'order_id',
                'payment_gateway',
                'transaction_id',
                'amount',
                'status',
                'payment_proof_url',
                'paid_at',
                'expired_at',
            ]);
        });
    }
};
