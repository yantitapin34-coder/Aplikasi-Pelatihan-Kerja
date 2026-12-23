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
            // Data perusahaan diisi langsung pada penempatan (tidak ada menu mitra terpisah)
            $table->string('nama_perusahaan')->nullable();
            $table->text('alamat_perusahaan')->nullable();
            $table->string('kontak_perusahaan')->nullable();
            $table->text('lowongan')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('lokasi_kerja')->nullable();
            $table->date('tanggal_penempatan')->nullable();
            $table->date('tanggal_akhir_kontrak')->nullable();
            $table->enum('skema', ['Kontrak', 'Tetap', 'Magang Berbayar', 'Outsourcing'])->nullable();
            // Setiap alumni otomatis punya satu catatan, mulai dari Belum Bekerja
            $table->enum('status', ['Belum Bekerja', 'Diproses', 'Ditempatkan', 'Bekerja', 'Selesai Kontrak'])->default('Belum Bekerja');
            $table->enum('sumber_informasi', ['Rujukan Dinas', 'Konfirmasi Perusahaan', 'Laporan Alumni'])->nullable();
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
