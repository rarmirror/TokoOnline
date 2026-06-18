<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Kategori;

// File: database/seeders/DatabaseSeeder.php
// Sesuai modul Minggu Ke-10 hal.128-129

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Nonaktifkan foreign key check sementara
        // agar tidak error saat truncate tabel yang punya relasi
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Kosongkan tabel dulu agar tidak duplikat saat re-seed
        DB::table('produk')->truncate();
        DB::table('kategori')->truncate();
        DB::table('users')->truncate();

        // Aktifkan kembali foreign key check
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ── Seed Users ──────────────────────────────────────────
        // Sesuai modul hal.128
        // Login: admin@gmail.com / P@55word
        User::create([
            'nama'     => 'Administrator',
            'email'    => 'admin@gmail.com',
            'role'     => '1',
            'status'   => 1,
            'hp'       => '0812345678901',
            'password' => bcrypt('P@55word'),
        ]);

        User::create([
            'nama'     => 'Sopian Aji',
            'email'    => 'sopian4ji@gmail.com',
            'role'     => '0',
            'status'   => 1,
            'hp'       => '081234567892',
            'password' => bcrypt('P@55word'),
        ]);

        // ── Seed Kategori ───────────────────────────────────────
        // Sesuai modul hal.128-129
        Kategori::create(['nama_kategori' => 'Brownies']);
        Kategori::create(['nama_kategori' => 'Combro']);
        Kategori::create(['nama_kategori' => 'Dawet']);
        Kategori::create(['nama_kategori' => 'Mochi']);
        Kategori::create(['nama_kategori' => 'Wingko']);
    }
}
