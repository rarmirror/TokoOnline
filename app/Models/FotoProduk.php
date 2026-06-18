<?php
// File: app/Models/FotoProduk.php
// Sesuai modul Minggu Ke-11 hal.149-150

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoProduk extends Model
{
    use HasFactory;

    // Aktifkan timestamps (created_at & updated_at)
    public $timestamps = true;

    // Nama tabel
    protected $table = 'foto_produk';

    // Semua field bisa diisi kecuali id
    protected $guarded = ['id'];

    /**
     * Relasi ke Produk
     * belongsTo = satu foto dimiliki SATU produk
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    /**
     * URL foto tambahan
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('storage/img-produk/' . $this->foto))) {
            return asset('storage/img-produk/' . $this->foto);
        }
        return asset('backend/images/no-image.png');
    }
}
