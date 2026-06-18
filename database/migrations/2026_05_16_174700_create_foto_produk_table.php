<?php
// File: database/migrations/2024_01_01_000005_create_foto_produk_table.php
// Sesuai modul Minggu Ke-11 hal.149
//
// Tabel foto_produk (Tabel XI.1):
// ┌────────────┬──────────────┬─────────────┐
// │ Field      │ Tipe Data    │ Keterangan  │
// ├────────────┼──────────────┼─────────────┤
// │ id         │ Bigint       │ Primary Key │
// │ produk_id  │ Bigint       │ FK produk   │
// │ foto       │ Varchar(255) │             │
// │ created_at │ Timestamp    │             │
// │ updated_at │ Timestamp    │             │
// └────────────┴──────────────┴─────────────┘

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_produk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id');
            $table->string('foto');
            $table->timestamps();

            // Foreign key: produk_id → id di tabel produk
            // onDelete('cascade') → jika produk dihapus, foto ikut terhapus
            $table->foreign('produk_id')
                  ->references('id')
                  ->on('produk')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_produk');
    }
};
