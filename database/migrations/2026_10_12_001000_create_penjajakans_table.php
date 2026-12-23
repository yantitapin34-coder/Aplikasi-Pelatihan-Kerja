<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjajakans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan');
            $table->string('bidang_usaha')->nullable();
            $table->string('alamat')->nullable();
            $table->string('nama_kontak')->nullable();
            $table->string('no_hp')->nullable();
            $table->date('tanggal_penjajakan');
            $table->enum('cara_tahu', ['Survei Lapangan', 'Surat atau Undangan', 'Rujukan Alumni', 'Rapat Penempatan', 'Datang Langsung', 'Lainnya'])->default('Survei Lapangan');
            $table->text('lowongan')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjajakans');
    }
};
