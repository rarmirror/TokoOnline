<?php
// File: database/migrations/2024_01_01_000003_create_kategori_table.php
//
// Sesuai modul Minggu Ke-9 hal.114
// Jalankan: php artisan migrate
//
// Blueprint tabel kategori (Tabel IX.1):
// ┌───────────────┬──────────────┬─────────────┐
// │ Field         │ Tipe Data    │ Keterangan  │
// ├───────────────┼──────────────┼─────────────┤
// │ id            │ Bigint       │ Primary Key │
// │ nama_kategori │ Varchar(255) │             │
// └───────────────┴──────────────┴─────────────┘
//
// CATATAN: timestamps TIDAK dipakai (sesuai model: public $timestamps = false)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori');
            // Tidak ada timestamps() sesuai modul ($timestamps = false di Model)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};