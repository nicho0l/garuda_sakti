<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Metode pembayaran (Tunai, Transfer Bank, E-Wallet / QRIS)
            $table->string('payment_method', 50)->nullable()->after('payment_status');
            // Snapshot rincian jasa & sparepart dari Mode Kasir (JSON)
            $table->json('invoice_items')->nullable()->after('payment_method');
            // Waktu transaksi dikunci lunas
            $table->timestamp('paid_at')->nullable()->after('invoice_items');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'invoice_items', 'paid_at']);
        });
    }
};