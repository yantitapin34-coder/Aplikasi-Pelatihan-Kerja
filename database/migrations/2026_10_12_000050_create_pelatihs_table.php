<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data pelatih (instruktur) supaya jelas siapa yang melatih pada setiap pelatihan.
        Schema::create('pelatihs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('bidang_keahlian');
            $table->string('no_hp', 20)->nullable();
            $table->enum('asal', ['Instruktur Dinas', 'Lembaga atau Perusahaan', 'Tenaga Ahli'])->default('Instruktur Dinas');
            $table->string('nama_lembaga')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelatihs');
    }
};
