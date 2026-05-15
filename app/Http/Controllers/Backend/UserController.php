<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Helpers\ImageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan daftar semua user
     * Route: GET /backend/user
     * View : backend/user/index.blade.php
     */
    public function index()
    {
        $data = [
            'title' => 'Data User',
            'users' => User::orderBy('id', 'asc')->get(),
        ];

        return view('backend.user.index', $data);
    }

    /**
     * Tampilkan form tambah user
     * Route: GET /backend/user/create
     * View : backend/user/create.blade.php
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah User',
        ];

        return view('backend.user.create', $data);
    }

    /**
     * Simpan user baru ke database
     * Route: POST /backend/user
     *
     * Alur:
     * 1. Validasi semua input
     * 2. Jika ada foto → upload via ImageHelper
     * 3. Simpan ke DB (password di-hash otomatis oleh Model)
     * 4. Redirect ke daftar user dengan pesan sukses
     */
    public function store(Request $request)
    {
        // Langkah 1: Validasi
        $request->validate([
            'nama'                  => 'required|string|max:100',
            'email'                 => 'required|email|unique:users,email',
            'hp'                    => 'required|string|max:20',
            'role'                  => 'required|in:superadmin,admin,user',
            'password'              => 'required|string|min:6|confirmed',
            'foto'                  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'nama.required'         => 'Nama wajib diisi.',
            'nama.max'              => 'Nama maksimal 100 karakter.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah digunakan oleh user lain.',
            'hp.required'           => 'Nomor HP wajib diisi.',
            'role.required'         => 'Hak akses wajib dipilih.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
            'foto.image'            => 'File harus berupa gambar.',
            'foto.mimes'            => 'Format gambar harus jpg, jpeg, png, atau gif.',
            'foto.max'              => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Langkah 2: Upload foto jika ada
        $fotoName = null;
        if ($request->hasFile('foto')) {
            $fotoName = ImageHelper::upload($request->file('foto'), 'user');
        }

        // Langkah 3: Simpan ke database
        // CATATAN: password akan otomatis di-hash karena $casts = ['password' => 'hashed'] di Model
        User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'hp'       => $request->hp,
            'role'     => $request->role,
            'status'   => 'aktif',
            'password' => $request->password, // otomatis hash oleh Model
            'foto'     => $fotoName,
        ]);

        // Langkah 4: Redirect dengan pesan sukses
        return redirect()->route('user.index')
            ->with('success', 'Data user <strong>' . $request->nama . '</strong> berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit user
     * Route: GET /backend/user/{id}/edit
     * View : backend/user/edit.blade.php
     */
    public function edit(string $id)
    {
        // findOrFail: jika id tidak ditemukan → otomatis 404
        $user = User::findOrFail($id);

        $data = [
            'title' => 'Ubah User',
            'user'  => $user,
        ];

        return view('backend.user.edit', $data);
    }

    /**
     * Update data user di database
     * Route: PUT /backend/user/{id}
     *
     * Alur:
     * 1. Cari user berdasarkan ID
     * 2. Validasi input
     * 3. Jika ada foto baru → hapus foto lama → upload foto baru
     * 4. Update data di DB
     * 5. Redirect dengan pesan sukses
     */
    public function update(Request $request, string $id)
    {
        // Langkah 1: Cari user
        $user = User::findOrFail($id);

        // Langkah 2: Validasi
        // email unique dikecualikan untuk ID user ini (unique:users,email,{id})
        $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email|unique:users,email,' . $id,
            'hp'     => 'required|string|max:20',
            'role'   => 'required|in:superadmin,admin,user',
            'status' => 'required|in:aktif,nonaktif',
            'foto'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'nama.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique'   => 'Email sudah digunakan oleh user lain.',
            'hp.required'    => 'Nomor HP wajib diisi.',
            'role.required'  => 'Hak akses wajib dipilih.',
            'status.required'=> 'Status wajib dipilih.',
        ]);

        // Langkah 3: Kelola foto
        $fotoName = $user->foto; // default: tetap pakai foto lama

        if ($request->hasFile('foto')) {
            // Hapus foto lama dari server
            if ($user->foto) {
                ImageHelper::delete($user->foto, 'user');
            }
            // Upload foto baru
            $fotoName = ImageHelper::upload($request->file('foto'), 'user');
        }

        // Langkah 4: Update data
        $user->update([
            'nama'   => $request->nama,
            'email'  => $request->email,
            'hp'     => $request->hp,
            'role'   => $request->role,
            'status' => $request->status,
            'foto'   => $fotoName,
        ]);

        // Langkah 5: Redirect
        return redirect()->route('user.index')
            ->with('success', 'Data user <strong>' . $request->nama . '</strong> berhasil diperbarui.');
    }

    /**
     * Hapus user dari database
     * Route: DELETE /backend/user/{id}
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Hapus foto dari server jika ada
        if ($user->foto) {
            ImageHelper::delete($user->foto, 'user');
        }

        $namaUser = $user->nama;
        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'Data user <strong>' . $namaUser . '</strong> berhasil dihapus.');
    }
}