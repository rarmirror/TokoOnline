<?php
// File: database/migrations/2024_01_01_000001_create_users_table.php
// Jalankan dengan: php artisan migrate

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel users
     * Kolom:
     *  - id          : primary key auto increment
     *  - nama        : nama lengkap user
     *  - email       : email unik untuk login
     *  - hp          : nomor handphone
     *  - role        : hak akses (superadmin/admin/user)
     *  - status      : status akun (aktif/nonaktif)
     *  - password    : password terenkripsi (bcrypt)
     *  - foto        : nama file foto (disimpan di public/image/user/)
     *  - remember_token : untuk fitur "ingat saya"
     *  - created_at  : waktu dibuat
     *  - updated_at  : waktu diperbarui
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('email')->unique();
            $table->string('hp', 20)->nullable();
            $table->enum('role', ['superadmin', 'admin', 'user'])->default('user');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('foto')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};