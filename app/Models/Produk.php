<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'produks';

    /**
     * Field yang boleh diisi
     */
    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'deskripsi',
        'foto',
    ];

    /**
     * URL foto produk
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('image/produk/' . $this->foto))) {
            return asset('image/produk/' . $this->foto);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama_produk) . '&background=27ae60&color=fff&size=80';
    }

    /**
     * Format harga ke Rupiah
     * Contoh: 8500000 → Rp 8.500.000
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}