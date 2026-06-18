<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// File: app/Models/Kategori.php
// Sesuai modul Minggu Ke-9 hal.115

class Kategori extends Model
{
    use HasFactory;

    protected $table = "kategori";

    // WAJIB false karena tabel kategori TIDAK punya kolom created_at/updated_at
    // Jika ini true, Laravel akan error saat insert karena kolom tidak ada
    public $timestamps = false;

    // $guarded = ['id'] → semua field bisa diisi kecuali id
    protected $guarded = ['id'];
}
