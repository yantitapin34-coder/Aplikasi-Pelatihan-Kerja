<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('nomor_ujian')->nullable()->unique();
            $table->date('tanggal_ujian');
            $table->enum('penilaian', ['Cukup', 'Baik', 'Sangat Baik'])->default('Cukup');
            $table->enum('status', ['Lulus', 'Tidak Lulus'])->default('Tidak Lulus');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_tests');
    }
};