<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Backend\BerandaController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\ProdukController;
use App\Http\Controllers\Backend\KategoriController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Struktur Route:
| GET  /              → redirect ke /login
| GET  /login         → halaman form login
| POST /login         → proses login
| GET  /logout        → proses logout
|
| GET  /backend/beranda           → halaman beranda (butuh login)
| GET  /backend/user              → daftar user
| GET  /backend/user/create       → form tambah user
| POST /backend/user              → simpan user baru
| GET  /backend/user/{id}/edit    → form edit user
| PUT  /backend/user/{id}         → update user
| DELETE /backend/user/{id}       → hapus user
|
| GET  /backend/produk            → daftar produk
| GET  /backend/produk/create     → form tambah produk
| POST /backend/produk            → simpan produk baru
| GET  /backend/produk/{id}/edit  → form edit produk
| PUT  /backend/produk/{id}       → update produk
| DELETE /backend/produk/{id}     → hapus produk
|
| --- MINGGU KE-9: Manajemen Data Master ---
| GET  /backend/kategori              → daftar kategori
| GET  /backend/kategori/create       → form tambah kategori
| POST /backend/kategori              → simpan kategori baru
| GET  /backend/kategori/{id}/edit    → form edit kategori
| PUT  /backend/kategori/{id}         → update kategori
| DELETE /backend/kategori/{id}       → hapus kategori
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// ==================== AUTH ROUTES ====================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== BACKEND ROUTES (wajib login) ====================
Route::prefix('backend')->middleware(['auth'])->group(function () {

    // Beranda / Dashboard
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

    // Manajemen User (CRUD)
    Route::resource('user', UserController::class);

    // Manajemen Produk (CRUD)
    Route::resource('produk', ProdukController::class);

    // --- MINGGU KE-11: Foto Tambahan Produk ---
    // Route untuk menyimpan foto tambahan produk
    // Sesuai modul hal.156: Route::post('foto-produk/store', ...)
    Route::post('foto-produk/store', [ProdukController::class, 'storeFoto'])
        ->name('foto_produk.store');

    // Route untuk menghapus foto tambahan produk
    // Sesuai modul hal.156: Route::delete('foto-produk/{id}', ...)
    Route::delete('foto-produk/{id}', [ProdukController::class, 'destroyFoto'])
        ->name('foto_produk.destroy');

    // --- MINGGU KE-9: Manajemen Data Master ---
    // Manajemen Kategori (CRUD)
    // Route::resource otomatis menghasilkan 7 route:
    // index, create, store, show, edit, update, destroy
    Route::resource('kategori', KategoriController::class);

        // ── LAPORAN (Minggu Ke-12) ────────────────────────────────

    // Laporan Data User
    // GET  → tampilkan form filter (formUser)
    // POST → cetak laporan (cetakUser) — target="_blank" buka tab baru
    Route::get('laporan/formuser',   [UserController::class, 'formUser'])
         ->name('laporan.formuser');
    Route::post('laporan/cetakuser', [UserController::class, 'cetakUser'])
         ->name('laporan.cetakuser');

    // Laporan Data Produk
    // GET  → tampilkan form filter (formProduk)
    // POST → cetak laporan (cetakProduk) — target="_blank" buka tab baru
    Route::get('laporan/formproduk',   [ProdukController::class, 'formProduk'])
         ->name('laporan.formproduk');
    Route::post('laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])
         ->name('laporan.cetakproduk');

});
