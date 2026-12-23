<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rapat penempatan kerja, dilaksanakan minimal dua kali dalam setahun.
        Schema::create('rapats', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('tempat');
            $table->string('agenda');
            $table->text('perusahaan_hadir')->nullable();
            $table->text('hasil')->nullable();
            $table->timestamps();
        });

        Schema::create('rapat_alumni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rapat_id')->constrained()->cascadeOnDelete();
            $table->foreignId('alumni_id')->constrained()->cascadeOnDelete();
            $table->unique(['rapat_id', 'alumni_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapat_alumni');
        Schema::dropIfExists('rapats');
    }
};
