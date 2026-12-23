<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jadwal pertemuan tiap pelatihan, misalnya sebulan sekali seminggu = 4 pertemuan.
        Schema::create('pertemuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelatihan_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('nomor');
            $table->date('tanggal');
            $table->timestamps();
            $table->unique(['pelatihan_id', 'nomor']);
        });

        // Kehadiran peserta dicatat per pertemuan.
        Schema::create('kehadirans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pertemuan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('peserta_pelatihan_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['Hadir', 'Tidak Hadir'])->default('Hadir');
            $table->timestamps();
            $table->unique(['pertemuan_id', 'peserta_pelatihan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadirans');
        Schema::dropIfExists('pertemuans');
    }
};
