<?php
// File: database/seeders/DatabaseSeeder.php
// Jalankan dengan: php artisan db:seed
// Atau sekaligus migrate + seed: php artisan migrate:fresh --seed

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Produk;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi data awal ke database
     *
     * AKUN LOGIN:
     * ┌─────────────────────────────────────┬──────────────┬─────────────┐
     * │ Email                               │ Password     │ Role        │
     * ├─────────────────────────────────────┼──────────────┼─────────────┤
     * │ admin@gmail.com                     │ password     │ Super Admin │
     * │ sopian4ji@gmail.com                 │ password     │ Admin       │
     * └─────────────────────────────────────┴──────────────┴─────────────┘
     *
     * CATATAN PENTING:
     * Hash::make('password') → menghasilkan bcrypt hash
     * Saat login, Auth::attempt() akan membandingkan input dengan hash ini
     */
    public function run(): void
    {
        // ==================== SEED USERS ====================
        User::truncate(); // Kosongkan tabel dulu agar tidak duplikat saat re-seed

        User::insert([
            [
                'nama'       => 'Administrator',
                'email'      => 'admin@gmail.com',
                'hp'         => '081234567890',
                'role'       => 'superadmin',
                'status'     => 'aktif',
                'password'   => Hash::make('password'), // ← HASH PASSWORD
                'foto'       => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama'       => 'Sopian Aji',
                'email'      => 'sopian4ji@gmail.com',
                'hp'         => '082345678901',
                'role'       => 'admin',
                'status'     => 'aktif',
                'password'   => Hash::make('password'), // ← HASH PASSWORD
                'foto'       => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ==================== SEED PRODUK ====================
        Produk::truncate();

        $produks = [
            [
                'nama_produk' => 'Laptop ASUS VivoBook 14',
                'kategori'    => 'Elektronik',
                'harga'       => 8500000,
                'stok'        => 10,
                'deskripsi'   => 'Laptop ASUS VivoBook 14 inch, Intel Core i5-1235U, RAM 8GB, SSD 512GB',
                'foto'        => null,
            ],
            [
                'nama_produk' => 'Samsung Galaxy A54 5G',
                'kategori'    => 'Elektronik',
                'harga'       => 4200000,
                'stok'        => 25,
                'deskripsi'   => 'Smartphone Samsung Galaxy A54 5G, RAM 8GB, Storage 256GB',
                'foto'        => null,
            ],
            [
                'nama_produk' => 'Kaos Polos Cotton Combed',
                'kategori'    => 'Fashion',
                'harga'       => 75000,
                'stok'        => 100,
                'deskripsi'   => 'Kaos polos bahan cotton combed 30s, berbagai pilihan warna',
                'foto'        => null,
            ],
            [
                'nama_produk' => 'Celana Jogger Pria',
                'kategori'    => 'Fashion',
                'harga'       => 150000,
                'stok'        => 60,
                'deskripsi'   => 'Celana jogger casual pria bahan fleece, nyaman dipakai sehari-hari',
                'foto'        => null,
            ],
            [
                'nama_produk' => 'Kopi Arabika Gayo 250gr',
                'kategori'    => 'Makanan & Minuman',
                'harga'       => 45000,
                'stok'        => 200,
                'deskripsi'   => 'Kopi arabika single origin Aceh Gayo, roasted fresh',
                'foto'        => null,
            ],
            [
                'nama_produk' => 'Mie Goreng Pedas',
                'kategori'    => 'Makanan & Minuman',
                'harga'       => 3500,
                'stok'        => 500,
                'deskripsi'   => 'Mie instant goreng rasa pedas level 3',
                'foto'        => null,
            ],
        ];

        foreach ($produks as $p) {
            Produk::create(array_merge($p, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        $this->command->info('✅ Seeder berhasil!');
        $this->command->info('📧 Login: admin@gmail.com | 🔑 Password: password');

        // ==================== SEED KATEGORI (Minggu Ke-9) ====================
        Kategori::truncate();

        $kategoriList = [
            ['nama_kategori' => 'Elektronik'],
            ['nama_kategori' => 'Fashion'],
            ['nama_kategori' => 'Makanan & Minuman'],
            ['nama_kategori' => 'Peralatan Rumah'],
            ['nama_kategori' => 'Olahraga'],
        ];

        foreach ($kategoriList as $k) {
            Kategori::create($k);
        }

        $this->command->info('✅ Kategori berhasil di-seed!');
    }
}