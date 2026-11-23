<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penempatans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_penempatan')->unique();
            $table->foreignId('alumni_id')->constrained()->cascadeOnDelete();
            $table->foreignId('peserta_id')->constrained()->cascadeOnDelete();
            $table->string('nama_perusahaan');
            $table->string('jabatan');
            $table->string('lokasi_kerja')->nullable();
            $table->date('tanggal_penempatan');
            $table->date('tanggal_akhir_kontrak')->nullable();
            $table->enum('skema', ['Kontrak', 'Tetap', 'Magang Berbayar', 'Outsourcing'])->default('Kontrak');
            $table->enum('status', ['Diproses', 'Ditempatkan', 'Bekerja', 'Selesai Kontrak'])->default('Diproses');
            $table->string('penanggung_jawab')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penempatans');
    }
};
