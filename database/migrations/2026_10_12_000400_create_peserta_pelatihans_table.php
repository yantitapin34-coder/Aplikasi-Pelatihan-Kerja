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
            $table->foreignId('hasil_test_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('pelatihan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('peserta_id')->constrained()->cascadeOnDelete();
            $table->string('rombel')->nullable();
            $table->date('tanggal_masuk');
            $table->decimal('kehadiran', 5, 2)->default(0);
            $table->enum('status', ['Aktif', 'Selesai', 'Keluar'])->default('Aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta_pelatihans');
    }
};
