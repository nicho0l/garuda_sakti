<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('badge');        // Contoh: DISKON 20% atau GRATIS
            $table->string('title');        // Contoh: Servis Berkala Oktober
            $table->string('description');  // Contoh: Berlaku hingga 31 Oktober 2026
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};