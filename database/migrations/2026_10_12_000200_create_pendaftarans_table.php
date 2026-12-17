<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pendaftaran')->unique();
            $table->foreignId('peserta_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pelatihan_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal_daftar');
            // Petugas yang menerima peserta di kantor
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            // Tanpa status penunda: pendaftaran hanya bisa dibuat bersama seluruh berkas wajib.
            $table->enum('status', ['Disetujui', 'Ditolak'])->default('Disetujui');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->unique(['peserta_id', 'pelatihan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
