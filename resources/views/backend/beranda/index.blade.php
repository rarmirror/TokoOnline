{{-- File: resources/views/backend/beranda/index.blade.php --}}
@extends('backend.layouts.app')

@section('content')

{{-- Welcome Card --}}
<div class="welcome-card">
    <h5 style="font-weight:700; margin-bottom:6px;">
        Selamat Datang, {{ Auth::user()->nama }}
    </h5>
    <p style="font-size:13.5px; opacity:0.88; margin:0;">
        Aplikasi Toko Online dengan hak akses yang anda miliki sebagai
        <strong>{{ Auth::user()->role_label }}</strong>
        ini adalah halaman utama dari aplikasi Web Programming. Studi Kasus Toko Online.
    </p>
</div>

{{-- Stat Cards --}}
<div class="row mb-4">
    <div class="col-6 col-md-3 mb-3">
        <div class="card-bsi text-center p-3">
            <div style="width:44px;height:44px;border-radius:10px;background:#e8f4fd;
                        display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                <i class="fa-solid fa-users" style="color:#3498db;font-size:18px;"></i>
            </div>
            <div style="font-size:24px;font-weight:700;color:#2c3e50;">{{ $totalUser }}</div>
            <div style="font-size:12px;color:#6c757d;">Total User</div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card-bsi text-center p-3">
            <div style="width:44px;height:44px;border-radius:10px;background:#eafaf1;
                        display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                <i class="fa-solid fa-box" style="color:#27ae60;font-size:18px;"></i>
            </div>
            <div style="font-size:24px;font-weight:700;color:#2c3e50;">{{ $totalProduk }}</div>
            <div style="font-size:12px;color:#6c757d;">Total Produk</div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card-bsi text-center p-3">
            <div style="width:44px;height:44px;border-radius:10px;background:#fef9e7;
                        display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                <i class="fa-solid fa-tag" style="color:#f39c12;font-size:18px;"></i>
            </div>
            <div style="font-size:24px;font-weight:700;color:#2c3e50;">{{ $totalKategori }}</div>
            <div style="font-size:12px;color:#6c757d;">Kategori</div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card-bsi text-center p-3">
            <div style="width:44px;height:44px;border-radius:10px;background:#fdedec;
                        display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                <i class="fa-solid fa-chart-line" style="color:#e74c3c;font-size:18px;"></i>
            </div>
            <div style="font-size:24px;font-weight:700;color:#2c3e50;">Rp 0</div>
            <div style="font-size:12px;color:#6c757d;">Total Order</div>
        </div>
    </div>
</div>

{{-- Info Card --}}
<div class="card-bsi">
    <div class="card-header">Halaman Beranda</div>
    <div class="card-body">
        <p style="font-size:13.5px; color:#495057;">
            <strong>Selamat Datang, {{ Auth::user()->nama }}</strong><br>
            Aplikasi Toko Online dengan hak akses yang anda miliki sebagai
            <strong>{{ Auth::user()->role_label }}</strong>
            ini adalah halaman utama dari aplikasi Web Programming. Studi Kasus Toko Online.
        </p>
        <p style="font-size:13px;color:#6c757d;margin-bottom:0;">Kuliah.? BSI Aja !!!</p>
    </div>
</div>

@endsection
