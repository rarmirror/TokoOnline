<?php
// File: app/Http/Controllers/Backend/KategoriController.php
//
// Sesuai modul Minggu Ke-9 hal.115-124
// Dibuat dengan: php artisan make:controller KategoriController --resource

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Tampilkan daftar semua kategori
     * Route : GET /backend/kategori
     * View  : backend/v_kategori/index.blade.php
     *
     * Sesuai modul hal.117:
     * - Ambil semua kategori diurutkan berdasarkan nama_kategori ascending
     * - Kirim variabel 'judul' dan 'index' ke view
     */
    public function index()
    {
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('backend.kategori.index', [
            'judul' => 'Kategori',
            'index' => $kategori,
        ]);
    }

    /**
     * Tampilkan form tambah kategori
     * Route : GET /backend/kategori/create
     * View  : backend/v_kategori/create.blade.php
     *
     * Sesuai modul hal.119
     */
    public function create()
    {
        return view('backend.kategori.create', [
            'judul' => 'Kategori',
        ]);
    }

    /**
     * Simpan kategori baru ke database
     * Route : POST /backend/kategori
     *
     * Sesuai modul hal.119:
     * - Validasi nama_kategori: wajib, max 255, unik di tabel kategori
     * - unique:kategori → tidak boleh duplikat di tabel kategori
     * - Jika berhasil → redirect ke index dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Validasi input sesuai modul
        // 'unique:kategori' → nama_kategori harus unik dalam tabel kategori
        $validatedData = $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max'      => 'Nama kategori maksimal 255 karakter.',
            'nama_kategori.unique'   => 'Nama kategori sudah ada, gunakan nama lain.',
        ]);

        // Simpan ke database menggunakan Kategori::create()
        // Bisa karena $guarded = ['id'] di Model
        Kategori::create($validatedData);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Data berhasil tersimpan');
    }

    /**
     * (Tidak digunakan di modul)
     * Route: GET /backend/kategori/{id}
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Tampilkan form edit kategori
     * Route : GET /backend/kategori/{id}/edit
     * View  : backend/v_kategori/edit.blade.php
     *
     * Sesuai modul hal.121-122:
     * - Cari kategori berdasarkan ID
     * - Kirim variabel 'judul' dan 'edit' ke view
     */
    public function edit(string $id)
    {
        $kategori = Kategori::find($id);

        return view('backend.kategori.edit', [
            'judul' => 'Kategori',
            'edit'  => $kategori,
        ]);
    }

    /**
     * Update data kategori di database
     * Route : PUT /backend/kategori/{id}
     *
     * Sesuai modul hal.121-122:
     * - Validasi: unique dikecualikan untuk ID saat ini
     *   'unique:kategori,nama_kategori,' . $id
     *   → boleh sama dengan nama sendiri, tapi tidak boleh sama dengan record lain
     * - Update menggunakan Kategori::where('id', $id)->update()
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            // unique:TABEL,KOLOM,KECUALI_ID
            // Artinya: unik di tabel kategori kolom nama_kategori, KECUALI baris dengan id=$id
            'nama_kategori' => 'required|max:255|unique:kategori,nama_kategori,' . $id,
        ];

        $validatedData = $request->validate($rules, [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah ada, gunakan nama lain.',
        ]);

        // Update data di database
        Kategori::where('id', $id)->update($validatedData);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Data berhasil diperbaharui');
    }

    /**
     * Hapus kategori dari database
     * Route : DELETE /backend/kategori/{id}
     *
     * Sesuai modul hal.121:
     * - findOrFail → jika tidak ada otomatis 404
     * - delete() → hapus dari database
     */
    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Data berhasil dihapus');
    }
}