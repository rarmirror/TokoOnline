<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Helpers\ImageHelper;

class UserController extends Controller
{
    public function index()
    {
        $user = User::orderBy('id', 'asc')->get();
        return view('backend.v_user.index', [
            'judul' => 'Data User',
            'index' => $user,
        ]);
    }

    public function create()
    {
        return view('backend.v_user.create', [
            'judul' => 'Tambah User',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|max:255',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required',
            'hp'       => 'required|min:10|max:13',
            'password' => 'required|min:6|confirmed',
            'foto'     => 'nullable|image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ]);

        $data            = $request->all();
        $data['status']  = 1;
        $data['password'] = bcrypt($request->password);

        if ($request->file('foto')) {
            $file      = $request->file('foto');
            $ext       = $file->getClientOriginalExtension();
            $fileName  = date('YmdHis') . '_' . uniqid() . '.' . $ext;
            ImageHelper::uploadAndResize($file, 'storage/img-user/', $fileName, 385, 400);
            $data['foto'] = $fileName;
        }

        unset($data['password_confirmation']);
        User::create($data);

        return redirect()->route('user.index')
            ->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id) {}

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('backend.v_user.edit', [
            'judul' => 'Ubah User',
            'edit'  => $user,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama'   => 'required|max:255',
            'email'  => 'required|email|unique:users,email,' . $id,
            'role'   => 'required',
            'status' => 'required',
            'hp'     => 'required|min:10|max:13',
            'foto'   => 'nullable|image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ]);

        $data = $request->only(['nama', 'email', 'role', 'status', 'hp']);

        if ($request->file('foto')) {
            if ($user->foto) {
                $old = public_path('storage/img-user/') . $user->foto;
                if (file_exists($old)) unlink($old);
            }
            $file      = $request->file('foto');
            $ext       = $file->getClientOriginalExtension();
            $fileName  = date('YmdHis') . '_' . uniqid() . '.' . $ext;
            ImageHelper::uploadAndResize($file, 'storage/img-user/', $fileName, 385, 400);
            $data['foto'] = $fileName;
        }

        $user->update($data);

        return redirect()->route('user.index')
            ->with('success', 'Data berhasil diperbaharui');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        if ($user->foto) {
            $path = public_path('storage/img-user/') . $user->foto;
            if (file_exists($path)) unlink($path);
        }
        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'Data berhasil dihapus');
    }

    // ── LAPORAN (Minggu Ke-12) ────────────────────────────────

    public function formUser()
    {
        return view('backend.v_user.form', [
            'judul' => 'Laporan Data User',
        ]);
    }

    public function cetakUser(Request $request)
    {
        $request->validate([
            'tanggal_awal'  => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        $tanggalAwal  = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $user = User::whereBetween('created_at', [
            $tanggalAwal . ' 00:00:00',
            $tanggalAkhir . ' 23:59:59',
        ])->orderBy('id', 'asc')->get();

        return view('backend.v_user.cetak', [
            'judul'        => 'Laporan User',
            'tanggalAwal'  => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'cetak'        => $user,
        ]);
    }
}
