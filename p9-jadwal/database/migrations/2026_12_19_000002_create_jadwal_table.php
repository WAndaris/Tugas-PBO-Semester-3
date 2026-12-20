<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            // ruang tidak boleh dihapus kalau masih dipakai jadwal
            $table->foreignId('ruang_id')->constrained('ruang')->restrictOnDelete();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('kategori')->default('teori');
            $table->string('dosen')->nullable();
            $table->string('waktu');
            $table->unsignedInteger('jumlah')->default(1);
            $table->string('kondisi')->default('diajukan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
