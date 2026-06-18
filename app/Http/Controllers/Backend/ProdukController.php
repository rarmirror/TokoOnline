<?php
// File: app/Http/Controllers/Backend/ProdukController.php
// Sesuai modul Minggu Ke-11 hal.150-167 (script lengkap dari modul)

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\FotoProduk;
use App\Helpers\ImageHelper;

class ProdukController extends Controller
{
    /**
     * Daftar semua produk
     * Route: GET /backend/produk
     */
    public function index()
    {
        $produk = Produk::orderBy('updated_at', 'desc')->get();
        return view('backend.v_produk.index', [
            'judul' => 'Data Produk',
            'index' => $produk,
        ]);
    }

    /**
     * Form tambah produk
     * Route: GET /backend/produk/create
     */
    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();
        return view('backend.v_produk.create', [
            'judul'    => 'Tambah Produk',
            'kategori' => $kategori,
        ]);
    }

    /**
     * Simpan produk baru
     * Route: POST /backend/produk
     * Sesuai modul hal.163
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kategori_id' => 'required',
            'nama_produk' => 'required|max:255|unique:produk',
            'detail'      => 'required',
            'harga'       => 'required',
            'berat'       => 'required',
            'stok'        => 'required',
            'foto'        => 'required|image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ], [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max'   => 'Ukuran file gambar Maksimal adalah 1024 KB.',
        ]);

        $validatedData['user_id'] = auth()->id();
        $validatedData['status']  = 1; // default: Blok

        if ($request->file('foto')) {
            $file             = $request->file('foto');
            $extension        = $file->getClientOriginalExtension();
            $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $directory        = 'storage/img-produk/';

            // Gambar asli
            ImageHelper::uploadAndResize($file, $directory, $originalFileName);

            // Thumbnail lg (800px lebar)
            ImageHelper::uploadAndResize($file, $directory, 'thumb_lg_' . $originalFileName, 800, null);

            // Thumbnail md (500x519)
            ImageHelper::uploadAndResize($file, $directory, 'thumb_md_' . $originalFileName, 500, 519);

            // Thumbnail sm (100x110)
            ImageHelper::uploadAndResize($file, $directory, 'thumb_sm_' . $originalFileName, 100, 110);

            $validatedData['foto'] = $originalFileName;
        }

        Produk::create($validatedData);

        return redirect()->route('produk.index')
            ->with('success', 'Data berhasil tersimpan');
    }

    /**
     * Halaman detail produk + foto tambahan
     * Route: GET /backend/produk/{id}
     * Sesuai modul hal.151-154: load fotoProduk, tampilkan foto utama + foto tambahan
     */
    public function show(string $id)
    {
        // Eager load fotoProduk agar tidak N+1 query
        $produk   = Produk::with('fotoProduk')->findOrFail($id);
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('backend.v_produk.show', [
            'judul'    => 'Detail Produk',
            'show'     => $produk,
            'kategori' => $kategori,
        ]);
    }

    /**
     * Form edit produk
     * Route: GET /backend/produk/{id}/edit
     * Sesuai modul hal.157
     */
    public function edit(string $id)
    {
        $produk   = Produk::findOrFail($id);
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('backend.v_produk.edit', [
            'judul'    => 'Ubah Produk',
            'edit'     => $produk,
            'kategori' => $kategori,
        ]);
    }

    /**
     * Update produk
     * Route: PUT /backend/produk/{id}
     * Sesuai modul hal.157-160
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        $rules = [
            'nama_produk' => 'required|max:255|unique:produk,nama_produk,' . $id,
            'kategori_id' => 'required',
            'status'      => 'required',
            'detail'      => 'required',
            'harga'       => 'required',
            'berat'       => 'required',
            'stok'        => 'required',
            'foto'        => 'nullable|image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ];

        $messages = [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max'   => 'Ukuran file gambar Maksimal adalah 1024 KB.',
        ];

        $validatedData            = $request->validate($rules, $messages);
        $validatedData['user_id'] = auth()->id();

        if ($request->file('foto')) {
            // Hapus gambar lama + semua thumbnailnya
            if ($produk->foto) {
                $dir = public_path('storage/img-produk/');
                foreach (['', 'thumb_lg_', 'thumb_md_', 'thumb_sm_'] as $prefix) {
                    $path = $dir . $prefix . $produk->foto;
                    if (file_exists($path)) unlink($path);
                }
            }

            $file             = $request->file('foto');
            $extension        = $file->getClientOriginalExtension();
            $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $directory        = 'storage/img-produk/';

            ImageHelper::uploadAndResize($file, $directory, $originalFileName);
            ImageHelper::uploadAndResize($file, $directory, 'thumb_lg_' . $originalFileName, 800, null);
            ImageHelper::uploadAndResize($file, $directory, 'thumb_md_' . $originalFileName, 500, 519);
            ImageHelper::uploadAndResize($file, $directory, 'thumb_sm_' . $originalFileName, 100, 110);

            $validatedData['foto'] = $originalFileName;
        }

        $produk->update($validatedData);

        return redirect()->route('produk.index')
            ->with('success', 'Data berhasil diperbaharui');
    }

    /**
     * Hapus produk + semua foto & thumbnail
     * Route: DELETE /backend/produk/{id}
     * Sesuai modul hal.162-166
     */
    public function destroy($id)
    {
        $produk    = Produk::findOrFail($id);
        $directory = public_path('storage/img-produk/');

        // Hapus foto utama + semua thumbnail
        if ($produk->foto) {
            foreach (['', 'thumb_lg_', 'thumb_md_', 'thumb_sm_'] as $prefix) {
                $path = $directory . $prefix . $produk->foto;
                if (file_exists($path)) unlink($path);
            }
        }

        // Hapus semua foto tambahan dari tabel foto_produk + file fisiknya
        $fotoProduks = FotoProduk::where('produk_id', $id)->get();
        foreach ($fotoProduks as $fotoProduk) {
            $fotoPath = $directory . $fotoProduk->foto;
            if (file_exists($fotoPath)) unlink($fotoPath);
            $fotoProduk->delete();
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Data berhasil dihapus');
    }

    /**
     * Simpan foto tambahan produk
     * Route: POST /foto-produk/store
     * Sesuai modul hal.155-156
     */
    public function storeFoto(Request $request)
    {
        $request->validate([
            'produk_id'      => 'required|exists:produk,id',
            'foto_produk.*'  => 'image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ]);

        if ($request->hasFile('foto_produk')) {
            foreach ($request->file('foto_produk') as $file) {
                $extension = $file->getClientOriginalExtension();
                $filename  = date('YmdHis') . '_' . uniqid() . '.' . $extension;
                $directory = 'storage/img-produk/';

                // Upload & resize (lg saja untuk foto tambahan)
                ImageHelper::uploadAndResize($file, $directory, $filename, 800, null);

                // Simpan ke DB
                FotoProduk::create([
                    'produk_id' => $request->produk_id,
                    'foto'      => $filename,
                ]);
            }
        }

        return redirect()->route('produk.show', $request->produk_id)
            ->with('success', 'Foto berhasil ditambahkan.');
    }

    /**
     * Hapus foto tambahan
     * Route: DELETE /foto-produk/{id}
     * Sesuai modul hal.156
     */
    public function destroyFoto($id)
    {
        $foto     = FotoProduk::findOrFail($id);
        $produkId = $foto->produk_id;

        $imagePath = public_path('storage/img-produk/') . $foto->foto;
        if (file_exists($imagePath)) unlink($imagePath);

        $foto->delete();

        return redirect()->route('produk.show', $produkId)
            ->with('success', 'Foto berhasil dihapus.');
    }
    public function formProduk()
    {
        return view('backend.v_produk.form', [
            'judul' => 'Laporan Data Produk',
        ]);
    }

    public function cetakProduk(Request $request)
    {
        $request->validate([
            'tanggal_awal'  => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ], [
            'tanggal_awal.required'        => 'Tanggal Awal harus diisi.',
            'tanggal_akhir.required'       => 'Tanggal Akhir harus diisi.',
            'tanggal_akhir.after_or_equal' => 'Tanggal Akhir harus lebih besar atau sama dengan Tanggal Awal.',
        ]);

        $tanggalAwal  = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        /*
        |----------------------------------------------------------
        | PERBAIKAN BUG:
        |
        | BUG 1 - Kolom filter:
        |   Sebelumnya: whereBetween('updated_at', ...)
        |   → Salah, karena updated_at berubah setiap produk diedit
        |   → Diperbaiki ke: created_at
        |
        | BUG 2 - Format tanggal:
        |   Sebelumnya: [$tanggalAwal, $tanggalAkhir]
        |   → '2024-08-13' dibandingkan dgn datetime → data hari itu tidak masuk
        |   → Diperbaiki: tambah '00:00:00' dan '23:59:59'
        |     agar seluruh hari terhitung
        |----------------------------------------------------------
        */
        $produk = Produk::whereBetween('created_at', [
                            $tanggalAwal  . ' 00:00:00',
                            $tanggalAkhir . ' 23:59:59',
                        ])
                        ->orderBy('id', 'asc')
                        ->get();

        return view('backend.v_produk.cetak', [
            'judul'        => 'Laporan Produk',
            'tanggalAwal'  => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'cetak'        => $produk,
        ]);
    }
}
