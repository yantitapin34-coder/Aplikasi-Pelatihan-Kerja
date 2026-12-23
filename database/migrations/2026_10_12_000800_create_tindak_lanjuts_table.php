<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Riwayat petugas menghubungi alumni (dua kali setahun) untuk memantau status kerjanya.
        Schema::create('tindak_lanjuts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('cara', ['WhatsApp', 'Email']);
            $table->enum('status_kerja', ['Belum Bekerja', 'Proses Penempatan', 'Terpenempatan', 'Bekerja Mandiri']);
            $table->text('catatan')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tindak_lanjuts');
    }
};
