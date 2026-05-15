<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    public function index()
    {
        $data = [
            'title'          => 'Beranda',
            'totalUser'      => User::count(),
            'totalProduk'    => Produk::count(),
            'totalKategori'  => Kategori::count(),
            'userLogin'      => Auth::user(),
        ];

        return view('backend.beranda.index', $data);
    }
}