<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsumsi_obat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')->constrained('obat')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('waktu_minum')->nullable();
            $table->boolean('sudah_diminum')->default(false);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['obat_id', 'tanggal']); // satu obat satu record per hari
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsumsi_obat');
    }
};
