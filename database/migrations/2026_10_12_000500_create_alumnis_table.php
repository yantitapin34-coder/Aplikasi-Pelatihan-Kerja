<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_pelatihan_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('peserta_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pelatihan_id')->constrained()->cascadeOnDelete();
            $table->string('nomor_sertifikat')->unique();
            $table->string('nomor_ijazah')->nullable()->unique();
            $table->date('tanggal_lulus');
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->enum('predikat', ['Sangat Memuaskan', 'Memuaskan', 'Cukup'])->default('Cukup');
            $table->unsignedSmallInteger('tahun_lulus');
            $table->enum('status_alumni', ['Belum Bekerja', 'Proses Penempatan', 'Terpenempatan', 'Bekerja Mandiri'])->default('Belum Bekerja');
            $table->string('no_hp_aktif', 20)->nullable();
            $table->string('email_aktif')->nullable();
            $table->text('alamat_domisili')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
