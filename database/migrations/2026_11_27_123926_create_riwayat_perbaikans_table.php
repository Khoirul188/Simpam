<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_perbaikans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_kerusakan_id')->unique()->constrained('laporan_kerusakans')->restrictOnDelete();
            $table->date('tanggal_perbaikan');
            $table->text('tindakan_perbaikan');
            $table->string('hasil_perbaikan', 20); // berhasil, belum_berhasil
            $table->decimal('biaya_perbaikan', 12, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_perbaikans');
    }
};