<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Tanggal acuan reset antrean harian (1 - 100)
            $table->date('queue_date')->nullable()->after('booking_date');
            // Nomor antrean harian 1..100 per tanggal
            $table->unsignedTinyInteger('queue_number')->nullable()->after('queue_date');

            $table->unique(['queue_date', 'queue_number'], 'bookings_queue_date_number_unique');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique('bookings_queue_date_number_unique');
            $table->dropColumn(['queue_date', 'queue_number']);
        });
    }
};