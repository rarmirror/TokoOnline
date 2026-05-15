<?php
// File: database/migrations/2024_01_01_000002_create_produks_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel produks
     * Kolom:
     *  - id          : primary key
     *  - nama_produk : nama produk
     *  - kategori    : kategori produk
     *  - harga       : harga desimal (maksimal 15 digit, 2 desimal)
     *  - stok        : jumlah stok
     *  - deskripsi   : deskripsi produk (text panjang)
     *  - foto        : nama file foto produk
     *  - created_at  : waktu dibuat
     *  - updated_at  : waktu diperbarui
     */
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk', 150);
            $table->string('kategori', 100);
            $table->decimal('harga', 15, 2)->default(0);
            $table->integer('stok')->default(0);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};