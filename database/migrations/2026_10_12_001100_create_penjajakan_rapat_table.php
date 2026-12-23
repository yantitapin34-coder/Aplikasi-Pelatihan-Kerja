<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjajakan_rapat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rapat_id')->constrained('rapats')->cascadeOnDelete();
            $table->foreignId('penjajakan_id')->constrained('penjajakans')->cascadeOnDelete();
            $table->unique(['rapat_id', 'penjajakan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjajakan_rapat');
    }
};
