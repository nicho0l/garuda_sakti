<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('workshop_name')->default('Garuda Sakti Motor');
            $table->text('address')->nullable();
            $table->string('operational_hours')->default('Senin - Minggu: 08.00 - 17.00 WIB');
            $table->string('phone')->default('085716851004');
            $table->string('email')->default('garudasaktimotor@gmail.com');
            $table->string('instagram')->default('@garudasaktimotor');
            $table->timestamps();
        });

        // Isi data awal default agar langsung siap dipakai
        DB::table('settings')->insert([
            'workshop_name'     => 'Garuda Sakti Motor',
            'address'           => 'Perum Harapan Kita, Jl. Pawon Raya No.14-16, Bencongan, Kec. Karawaci, Kabupaten Tangerang, Banten 15810',
            'operational_hours' => 'Senin - Minggu: 08.00 - 17.00 WIB',
            'phone'             => '085716851004',
            'email'             => 'garudasaktimotor@gmail.com',
            'instagram'         => '@garudasaktimotor',
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};