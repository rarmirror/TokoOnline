<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel di database
     */
    protected $table = 'users';

    /**
     * Field yang boleh diisi (mass assignment)
     * PENTING: Semua field yang akan di-insert/update wajib ada di sini
     */
    protected $fillable = [
        'nama',
        'email',
        'hp',
        'role',
        'status',
        'password',
        'foto',
    ];

    /**
     * Field yang disembunyikan saat serialisasi (misal: toArray, toJson)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast tipe data field
     * PENTING: 'password' => 'hashed' → Laravel 10 otomatis hash password saat set
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ============================================================
    // ACCESSOR (getter otomatis dengan format get{Nama}Attribute)
    // Dipanggil: $user->foto_url, $user->role_label, dst
    // ============================================================

    /**
     * URL foto user
     * Jika ada foto → tampilkan dari public/image/user/
     * Jika tidak ada → tampilkan gambar default
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && file_exists(public_path('image/user/' . $this->foto))) {
            return asset('image/user/' . $this->foto);
        }
        // Gambar default (silhouette)
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama) . '&background=3498db&color=fff&size=80';
    }

    /**
     * Label role dalam bahasa Indonesia
     */
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'superadmin' => 'Super Admin',
            'admin'      => 'Admin',
            default      => 'User',
        };
    }

    /**
     * CSS class badge untuk role
     */
    public function getRoleBadgeAttribute(): string
    {
        return match ($this->role) {
            'superadmin' => 'badge-superadmin',
            'admin'      => 'badge-admin',
            default      => 'badge-user',
        };
    }

    /**
     * Label status dalam bahasa Indonesia
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'aktif' ? 'Aktif' : 'Non Aktif';
    }

    /**
     * CSS class badge untuk status
     */
    public function getStatusBadgeAttribute(): string
    {
        return $this->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif';
    }

    /**
     * Inisial nama (misal: "Sopian Aji" → "SA")
     * Digunakan untuk avatar jika tidak ada foto
     */
    public function getInisialsAttribute(): string
    {
        $kata = explode(' ', trim($this->nama));
        $inisial = '';
        foreach (array_slice($kata, 0, 2) as $k) {
            $inisial .= strtoupper(substr($k, 0, 1));
        }
        return $inisial;
    }
}