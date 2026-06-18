<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// File: database/migrations/2024_01_01_000003_create_kategori_table.php
// Sesuai modul Minggu Ke-9 hal.114
// PENTING: timestamps = false di Model Kategori, tapi kolom id tetap ada

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            // TIDAK ada timestamps() karena Model Kategori punya $timestamps = false
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};
