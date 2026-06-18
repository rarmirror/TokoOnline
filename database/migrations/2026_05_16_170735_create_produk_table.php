<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// File: database/migrations/2024_01_01_000004_create_produk_table.php
// Sesuai modul Minggu Ke-10 hal.130
//
// PERBAIKAN dari versi sebelumnya:
// 1. Hapus Schema::dropIfExists() di dalam up() - tidak perlu karena migrate:fresh sudah drop semua
// 2. onDelete('cascade') ditambahkan agar tidak error saat hapus parent

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel kategori
            // WAJIB unsignedBigInteger agar cocok dengan id kategori
            $table->unsignedBigInteger('kategori_id');

            // Foreign key ke tabel users
            // WAJIB unsignedBigInteger agar cocok dengan id users
            $table->unsignedBigInteger('user_id');

            $table->boolean('status')->default(0);
            $table->string('nama_produk');
            $table->text('detail');
            $table->double('harga');
            $table->integer('stok');
            $table->float('berat');
            $table->string('foto');
            $table->timestamps();

            // Definisi foreign key
            // Tabel kategori dibuat duluan (000003) → sudah ada saat ini dijalankan
            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategori')
                  ->onDelete('cascade');

            // Tabel users dibuat duluan (000001) → sudah ada saat ini dijalankan
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // Harus drop foreign key dulu sebelum drop tabel
        Schema::table('produk', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('produk');
    }
};
