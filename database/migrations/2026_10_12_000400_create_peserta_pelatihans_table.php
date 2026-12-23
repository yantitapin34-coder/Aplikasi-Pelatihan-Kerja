<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta_pelatihans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_induk')->unique();
            $table->foreignId('pendaftaran_id')->unique()->constrained('pendaftarans')->cascadeOnDelete();
            $table->foreignId('pelatihan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('peserta_id')->constrained()->cascadeOnDelete();
            $table->string('rombel')->nullable();
            $table->date('tanggal_masuk');
            $table->enum('status', ['Aktif', 'Selesai', 'Tidak Lulus', 'Keluar'])->default('Aktif');
            $table->enum('praktik_akhir', ['Kompeten', 'Belum Kompeten'])->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_pelatihans');
    }
};
