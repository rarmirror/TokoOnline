<?php
// File: app/Models/Kategori.php
//
// Sesuai modul Minggu Ke-9 hal.115
// Dibuat dengan: php artisan make:model Kategori

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     * Sesuai modul: protected $table = "kategori"
     */
    protected $table = "kategori";

    /**
     * Nonaktifkan timestamps (created_at & updated_at)
     * Sesuai modul: public $timestamps = false
     * Karena tabel kategori tidak punya kolom created_at/updated_at
     */
    public $timestamps = false;

    /**
     * Menggunakan $guarded sesuai modul
     * $guarded = ['id'] artinya semua field BOLEH diisi KECUALI 'id'
     * Kebalikan dari $fillable
     *
     * Sesuai modul: protected $guarded = ['id']
     */
    protected $guarded = ['id'];
}