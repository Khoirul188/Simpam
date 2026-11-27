<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategoris')->restrictOnDelete();
            $table->string('kode_mesin', 30)->unique();
            $table->string('nama_mesin', 100);
            $table->string('merk', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->string('lokasi', 100)->nullable();
            $table->date('tanggal_operasional')->nullable();
            $table->string('kondisi', 20)->default('baik'); // baik, rusak, perawatan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesins');
    }
};