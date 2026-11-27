<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kerusakans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mesin_id')->constrained('mesins')->restrictOnDelete();
            $table->foreignId('pelapor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('teknisi_id')->nullable()->constrained('teknisis')->restrictOnDelete();
            $table->date('tanggal_kerusakan');
            $table->string('tingkat_kerusakan', 20); // ringan, sedang, berat
            $table->text('deskripsi_kerusakan');
            $table->string('status', 20)->default('dilaporkan'); // dilaporkan, diproses, selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakans');
    }
};