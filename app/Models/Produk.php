<?php
// File: app/Models/Produk.php
// Update Minggu Ke-11: tambah relasi hasMany(FotoProduk)
// Sesuai modul hal.150

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $table   = "produk";
    protected $guarded = ['id'];

    // ── Relasi ──────────────────────────────────────────────

    /** Satu produk punya SATU kategori */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    /** Satu produk dibuat oleh SATU user */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Satu produk punya BANYAK foto tambahan
     * Sesuai modul hal.150: hasMany(FotoProduk::class)
     * Cara pakai: $produk->fotoProduk  → koleksi FotoProduk
     */
    public function fotoProduk()
    {
        return $this->hasMany(FotoProduk::class);
    }

    // ── Accessor ─────────────────────────────────────────────

    /** Rp. 28.000 */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp. ' . number_format($this->harga, 0, ',', '.');
    }

    /** URL foto utama */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('storage/img-produk/' . $this->foto))) {
            return asset('storage/img-produk/' . $this->foto);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama_produk ?? 'P') . '&background=27ae60&color=fff&size=80';
    }

    /** URL thumbnail kecil */
    public function getThumbSmUrlAttribute(): string
    {
        $thumb = 'thumb_sm_' . $this->foto;
        if ($this->foto && file_exists(public_path('storage/img-produk/' . $thumb))) {
            return asset('storage/img-produk/' . $thumb);
        }
        return $this->foto_url;
    }

    /** Label status */
    public function getStatusLabelAttribute(): string
    {
        return $this->status == 1 ? 'Publis' : 'Blok';
    }

    /** CSS class badge status */
    public function getStatusBadgeAttribute(): string
    {
        return $this->status == 1 ? 'badge-aktif' : 'badge-nonaktif';
    }
}
