<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Daftar semua produk
     * Route: GET /backend/produk
     */
    public function index()
    {
        $data = [
            'title'   => 'Data Produk',
            'produks' => Produk::orderBy('id', 'asc')->get(),
        ];
        return view('backend.produk.index', $data);
    }

    /**
     * Form tambah produk
     * Route: GET /backend/produk/create
     */
    public function create()
    {
        // Daftar kategori produk
        $kategoriList = ['Elektronik', 'Fashion', 'Makanan & Minuman', 'Peralatan Rumah', 'Olahraga', 'Lainnya'];

        $data = [
            'title'        => 'Tambah Produk',
            'kategoriList' => $kategoriList,
        ];
        return view('backend.produk.create', $data);
    }

    /**
     * Simpan produk baru
     * Route: POST /backend/produk
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:150',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required'    => 'Kategori wajib dipilih.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.integer'         => 'Stok harus berupa angka bulat.',
        ]);

        $fotoName = null;
        if ($request->hasFile('foto')) {
            $fotoName = ImageHelper::upload($request->file('foto'), 'produk');
        }

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'deskripsi'   => $request->deskripsi,
            'foto'        => $fotoName,
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Produk <strong>' . $request->nama_produk . '</strong> berhasil ditambahkan.');
    }

    /**
     * Form edit produk
     * Route: GET /backend/produk/{id}/edit
     */
    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);
        $kategoriList = ['Elektronik', 'Fashion', 'Makanan & Minuman', 'Peralatan Rumah', 'Olahraga', 'Lainnya'];

        $data = [
            'title'        => 'Ubah Produk',
            'produk'       => $produk,
            'kategoriList' => $kategoriList,
        ];
        return view('backend.produk.edit', $data);
    }

    /**
     * Update produk
     * Route: PUT /backend/produk/{id}
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:150',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'foto'        => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $fotoName = $produk->foto;
        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                ImageHelper::delete($produk->foto, 'produk');
            }
            $fotoName = ImageHelper::upload($request->file('foto'), 'produk');
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'deskripsi'   => $request->deskripsi,
            'foto'        => $fotoName,
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Produk <strong>' . $request->nama_produk . '</strong> berhasil diperbarui.');
    }

    /**
     * Hapus produk
     * Route: DELETE /backend/produk/{id}
     */
    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->foto) {
            ImageHelper::delete($produk->foto, 'produk');
        }

        $namaProduk = $produk->nama_produk;
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk <strong>' . $namaProduk . '</strong> berhasil dihapus.');
    }
}