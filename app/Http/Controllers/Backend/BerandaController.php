<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Produk;
use App\Models\Kategori;

class BerandaController extends Controller
{
    public function index()
    {
        return view('backend.beranda.index', [
            'title'         => 'Beranda',
            'totalUser'     => User::count(),
            'totalProduk'   => Produk::count(),
            'totalKategori' => Kategori::count(),
        ]);
    }
}
