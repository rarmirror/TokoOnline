<!DOCTYPE html>
{{-- File: resources/views/backend/layouts/app.blade.php --}}
{{-- Layout utama yang digunakan semua halaman backend --}}
{{-- Cara pakai: @extends('backend.layouts.app') di setiap view --}}
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} - Projek Toko Online</title>

    {{-- CSS Libraries --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.28/sweetalert2.min.css">

    <style>
        /* =============================================
           VARIABEL CSS
        ============================================= */
        :root {
            --sidebar-w: 235px;
            --sidebar-bg: #2c3e50;
            --topbar-h: 56px;
            --accent: #3498db;
        }

        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* =============================================
           SIDEBAR
        ============================================= */
        #sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            transition: width 0.3s ease;
        }

        /* Saat sidebar diciutkan */
        #sidebar.collapsed { width: 60px; }
        #sidebar.collapsed .sidebar-label,
        #sidebar.collapsed .sidebar-brand-text,
        #sidebar.collapsed .sidebar-arrow { display: none !important; }

        /* Brand / Logo di sidebar */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-decoration: none !important;
            color: #ecf0f1;
            font-size: 14.5px;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .sidebar-brand:hover { color: #ecf0f1; }

        .sidebar-logo {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: var(--accent);
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 13px; color: white;
            flex-shrink: 0;
        }

        .sidebar-brand-text span { color: var(--accent); }

        /* Nav items sidebar */
        .sidebar-nav { padding: 8px 0; flex: 1; }

        .nav-item-s { margin-bottom: 2px; }

        .nav-link-s {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 18px;
            color: #bdc3c7;
            font-size: 13.5px;
            text-decoration: none !important;
            transition: background 0.2s, color 0.2s;
            white-space: nowrap;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
        }

        .nav-link-s:hover { background: rgba(255,255,255,0.08); color: #ffffff; }
        .nav-link-s.active { background: var(--accent); color: #ffffff !important; }
        .nav-link-s i { width: 18px; text-align: center; font-size: 15px; flex-shrink: 0; }
        .sidebar-arrow { margin-left: auto; font-size: 10px; transition: transform 0.2s; }
        .nav-link-s[aria-expanded="true"] .sidebar-arrow { transform: rotate(180deg); }

        /* Submenu */
        .sidebar-submenu { background: rgba(0,0,0,0.15); }
        .sidebar-submenu .nav-link-s { padding-left: 48px; font-size: 13px; }

        /* =============================================
           MAIN CONTENT AREA
        ============================================= */
        #main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        #main-content.expanded { margin-left: 60px; }

        /* =============================================
           TOPBAR
        ============================================= */
        #topbar {
            position: sticky;
            top: 0;
            z-index: 999;
            height: var(--topbar-h);
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
        }

        .btn-toggle { background: none; border: none; font-size: 18px; color: #6c757d; cursor: pointer; padding: 4px 8px; border-radius: 4px; }
        .btn-toggle:hover { background: #f0f2f5; }

        /* Avatar di topbar */
        .topbar-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--accent);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 13px; font-weight: 600;
            overflow: hidden; flex-shrink: 0;
        }
        .topbar-avatar img { width: 100%; height: 100%; object-fit: cover; }

        /* Dropdown topbar */
        .topbar-user { position: relative; }
        .topbar-user-btn {
            display: flex; align-items: center; gap: 8px;
            background: none; border: none; cursor: pointer;
            padding: 5px 8px; border-radius: 6px;
        }
        .topbar-user-btn:hover { background: #f8f9fa; }

        .topbar-dropdown {
            position: absolute; top: calc(100% + 8px); right: 0;
            background: white; border: 1px solid #dee2e6;
            border-radius: 8px; min-width: 180px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            z-index: 1050; display: none;
        }
        .topbar-dropdown.show { display: block; }
        .topbar-dropdown a {
            display: flex; align-items: center; gap: 8px;
            padding: 9px 16px; font-size: 13px; color: #495057;
            text-decoration: none;
        }
        .topbar-dropdown a:hover { background: #f8f9fa; }
        .topbar-dropdown .dropdown-divider { margin: 4px 0; }

        /* =============================================
           PAGE CONTENT
        ============================================= */
        .page-content { padding: 22px 24px; flex: 1; }

        /* =============================================
           CARD STYLE BSI
        ============================================= */
        .card-bsi {
            background: #ffffff;
            border-radius: 10px;
            border: none;
            box-shadow: 0 1px 6px rgba(0,0,0,0.07);
        }

        .card-bsi > .card-header {
            background: #ffffff;
            border-bottom: 1px solid #f0f2f5;
            border-radius: 10px 10px 0 0 !important;
            padding: 14px 20px;
            font-weight: 600;
            font-size: 15px;
            color: #2c3e50;
        }

        .card-bsi > .card-body { padding: 20px; }

        /* =============================================
           BADGES STATUS & ROLE
        ============================================= */
        .badge-superadmin {
            background: #8e44ad; color: #fff;
            padding: 4px 11px; border-radius: 20px; font-size: 11px; font-weight: 600;
            display: inline-block;
        }
        .badge-admin {
            background: #3498db; color: #fff;
            padding: 4px 11px; border-radius: 20px; font-size: 11px; font-weight: 600;
            display: inline-block;
        }
        .badge-user {
            background: #6c757d; color: #fff;
            padding: 4px 11px; border-radius: 20px; font-size: 11px; font-weight: 600;
            display: inline-block;
        }
        .badge-aktif {
            background: #27ae60; color: #fff;
            padding: 4px 11px; border-radius: 20px; font-size: 11px; font-weight: 600;
            display: inline-block;
        }
        .badge-nonaktif {
            background: #e74c3c; color: #fff;
            padding: 4px 11px; border-radius: 20px; font-size: 11px; font-weight: 600;
            display: inline-block;
        }

        /* =============================================
           FOTO DI TABEL
        ============================================= */
        .tbl-foto {
            width: 38px; height: 38px;
            border-radius: 50%; object-fit: cover;
        }

        .tbl-inisial {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: var(--accent);
            color: white;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 600;
        }

        /* =============================================
           PREVIEW FOTO FORM
        ============================================= */
        .foto-preview-box {
            width: 115px; height: 115px;
            border-radius: 8px;
            border: 2px dashed #ced4da;
            background: #f8f9fa;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; cursor: pointer;
            margin-bottom: 10px;
            transition: border-color 0.2s;
        }
        .foto-preview-box:hover { border-color: var(--accent); }
        .foto-preview-box img { width: 100%; height: 100%; object-fit: cover; }
        .foto-preview-box i { font-size: 34px; color: #ced4da; }

        /* =============================================
           BREADCRUMB
        ============================================= */
        .breadcrumb {
            background: none; padding: 0;
            margin-bottom: 14px; font-size: 13px;
        }
        .breadcrumb-item a { color: var(--accent); }
        .breadcrumb-item.active { color: #6c757d; }

        /* =============================================
           FORM CONTROLS
        ============================================= */
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.2);
        }

        label { font-size: 13px; font-weight: 600; color: #495057; }

        /* =============================================
           WELCOME CARD (BERANDA)
        ============================================= */
        .welcome-card {
            background: linear-gradient(135deg, #1a252f 0%, #2c3e50 40%, #3498db 100%);
            color: white;
            border-radius: 12px;
            padding: 26px 28px;
            margin-bottom: 22px;
        }

        /* =============================================
           FOOTER
        ============================================= */
        .admin-footer {
            background: #ffffff;
            text-align: center;
            padding: 13px;
            font-size: 12px;
            color: #adb5bd;
            border-top: 1px solid #f0f2f5;
        }
    </style>

    {{-- Tambahan CSS dari halaman child (via @push('styles')) --}}
    @stack('styles')
</head>
<body>

{{-- ======================== SIDEBAR ======================== --}}
<nav id="sidebar">

    {{-- Logo / Brand --}}
    <a href="{{ route('beranda') }}" class="sidebar-brand">
        <div class="sidebar-logo">TO</div>
        <div class="sidebar-brand-text">Projek <span>Toko Online</span></div>
    </a>

    {{-- Menu Navigasi --}}
    <div class="sidebar-nav">

        {{-- Menu: Beranda --}}
        <div class="nav-item-s">
            <a href="{{ route('beranda') }}"
               class="nav-link-s {{ request()->routeIs('beranda') ? 'active' : '' }}">
                <i class="fa-solid fa-table-cells-large"></i>
                <span class="sidebar-label">Beranda</span>
            </a>
        </div>

        {{-- Menu: User --}}
        <div class="nav-item-s">
            <a href="{{ route('user.index') }}"
               class="nav-link-s {{ request()->routeIs('user.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                <span class="sidebar-label">User</span>
            </a>
        </div>

        {{-- Menu: Data Produk (dengan submenu) --}}
        <div class="nav-item-s">
            <button class="nav-link-s {{ request()->routeIs('produk.*') || request()->routeIs('kategori.*') ? 'active' : '' }}"
                    data-toggle="collapse"
                    data-target="#submenuProduk"
                    aria-expanded="{{ request()->routeIs('produk.*') || request()->routeIs('kategori.*') ? 'true' : 'false' }}">
                <i class="fa-solid fa-box"></i>
                <span class="sidebar-label">Data Produk</span>
                <i class="fa-solid fa-chevron-down sidebar-arrow"></i>
            </button>

            {{-- Submenu: Kategori & Produk --}}
            <div id="submenuProduk"
                 class="collapse sidebar-submenu {{ request()->routeIs('produk.*') || request()->routeIs('kategori.*') ? 'show' : '' }}">

                {{-- Submenu: Kategori (Minggu Ke-9) --}}
                <a href="{{ route('kategori.index') }}"
                   class="nav-link-s {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-list-ul"></i>
                    <span class="sidebar-label">Kategori</span>
                </a>

                {{-- Submenu: Produk --}}
                <a href="{{ route('produk.index') }}"
                   class="nav-link-s {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-box-open"></i>
                    <span class="sidebar-label">Produk</span>
                </a>

            </div>
        </div>

        {{-- Menu: Keluar --}}
        <div class="nav-item-s" style="margin-top: 10px;">
            <button class="nav-link-s" onclick="konfirmasiLogout()" style="color: #e74c3c;">
                <i class="fa-solid fa-power-off"></i>
                <span class="sidebar-label">Keluar</span>
            </button>
            {{-- Form logout tersembunyi --}}
            <form id="form-logout" action="{{ route('logout') }}" method="GET" style="display:none;"></form>
        </div>

    </div>
</nav>

{{-- ======================== MAIN CONTENT ======================== --}}
<div id="main-content">

    {{-- TOPBAR --}}
    <div id="topbar">
        <div class="d-flex align-items-center" style="gap:12px;">
            {{-- Tombol toggle sidebar --}}
            <button class="btn-toggle" id="btn-toggle-sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
            <small class="text-muted d-none d-md-inline" style="font-size:13px;">
                {{ $title ?? 'Dashboard' }}
            </small>
        </div>

        {{-- User Info + Dropdown --}}
        <div class="topbar-user">
            <button class="topbar-user-btn" id="btn-user-dropdown">
                {{-- Avatar --}}
                <div class="topbar-avatar">
                    @if(Auth::user()->foto && file_exists(public_path('image/user/'.Auth::user()->foto)))
                        <img src="{{ asset('image/user/'.Auth::user()->foto) }}" alt="foto">
                    @else
                        {{ Auth::user()->inisials }}
                    @endif
                </div>
                <small class="d-none d-md-inline text-muted" style="font-size:12.5px;">
                    {{ strtolower(explode(' ', Auth::user()->nama)[0]) }}
                </small>
                <i class="fa-solid fa-chevron-down" style="font-size:9px; color:#6c757d;"></i>
            </button>

            {{-- Dropdown Menu --}}
            <div class="topbar-dropdown" id="topbar-dropdown">
                <a href="#"><i class="fa-solid fa-user" style="width:16px;"></i> Profil Saya</a>
                <div class="dropdown-divider"></div>
                <a href="#" onclick="konfirmasiLogout(); return false;" style="color:#e74c3c;">
                    <i class="fa-solid fa-power-off" style="width:16px;"></i> Keluar
                </a>
            </div>
        </div>
    </div>

    {{-- PAGE CONTENT --}}
    <div class="page-content">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"
                 style="border-radius:8px; font-size:13px;" role="alert">
                <i class="fa-solid fa-circle-check"></i>
                {!! session('success') !!}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show"
                 style="border-radius:8px; font-size:13px;" role="alert">
                <i class="fa-solid fa-triangle-exclamation"></i>
                {!! session('error') !!}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        {{-- Konten halaman child diisi di sini --}}
        @yield('content')

    </div>

    {{-- Footer --}}
    <footer class="admin-footer">
        Web Programming. Studi Kasus Toko Online <strong>Kuliah.? BSI Aja !!!</strong>
    </footer>

</div>{{-- end #main-content --}}

{{-- ======================== SCRIPTS ======================== --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.7.28/sweetalert2.min.js"></script>

<script>
    // ===== Toggle Sidebar =====
    $('#btn-toggle-sidebar').on('click', function () {
        $('#sidebar').toggleClass('collapsed');
        $('#main-content').toggleClass('expanded');
    });

    // ===== Toggle Dropdown User =====
    $('#btn-user-dropdown').on('click', function (e) {
        e.stopPropagation();
        $('#topbar-dropdown').toggleClass('show');
    });

    // Tutup dropdown jika klik di luar
    $(document).on('click', function () {
        $('#topbar-dropdown').removeClass('show');
    });

    // ===== Konfirmasi Logout dengan SweetAlert =====
    function konfirmasiLogout() {
        Swal.fire({
            title: 'Keluar?',
            text: 'Apakah anda yakin ingin keluar dari aplikasi?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa-solid fa-power-off"></i> Ya, Keluar!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                document.getElementById('form-logout').submit();
            }
        });
    }

    // ===== Auto hide alert setelah 5 detik =====
    setTimeout(function () {
        $('.alert').fadeOut('slow');
    }, 5000);
</script>

{{-- Script tambahan dari halaman child (via @push('scripts')) --}}
@stack('scripts')

</body>
</html>