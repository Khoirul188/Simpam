<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_perawatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mesin_id')->constrained('mesins')->restrictOnDelete();
            $table->foreignId('teknisi_id')->constrained('teknisis')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete(); // pembuat jadwal
            $table->date('tanggal_perawatan');
            $table->string('jenis_perawatan', 100);
            $table->text('deskripsi')->nullable();
            $table->string('status', 20)->default('dijadwalkan'); // dijadwalkan, proses, selesai, dibatalkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_perawatans');
    }
};