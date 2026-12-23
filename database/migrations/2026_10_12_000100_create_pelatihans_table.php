<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelatihans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pelatihan')->unique();
            $table->string('nama_pelatihan');
            $table->string('kejuruan', 20)->nullable();
            $table->string('bidang');
            $table->foreignId('pelatih_id')->nullable()->constrained('pelatihs')->nullOnDelete();
            $table->unsignedInteger('jam_pelatihan')->default(40);
            $table->unsignedInteger('kuota')->default(20);
            $table->unsignedTinyInteger('jumlah_pertemuan')->default(4);
            $table->unsignedTinyInteger('minimal_hadir')->default(3);
            // Satu lembar hasil dari pelatih (rekap kehadiran dan nilai praktik), diunggah petugas.
            $table->string('rekap_pelatih')->nullable();
            $table->timestamp('rekap_diunggah_pada')->nullable();
            $table->foreignId('rekap_diunggah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['Rencana', 'Pelaksanaan', 'Selesai'])->default('Rencana');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelatihans');
    }
};
