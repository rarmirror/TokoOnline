<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman form login
     * Route: GET /login
     */
    public function showLoginForm()
    {
        // Jika sudah login, langsung ke beranda
        if (Auth::check()) {
            return redirect()->route('beranda');
        }

        return view('auth.login');
    }

    /**
     * Proses login
     * Route: POST /login
     *
     * Cara kerja:
     * 1. Validasi input email & password
     * 2. Cari user di database berdasarkan email
     * 3. Cek password dengan Hash::check() via Auth::attempt()
     * 4. Jika berhasil → simpan session → redirect beranda
     * 5. Jika gagal → kembali ke login dengan pesan error
     */
    public function login(Request $request)
    {
        // Langkah 1: Validasi input
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:1',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Langkah 2 & 3: Coba autentikasi dengan email & password
        // Auth::attempt() otomatis mengecek Hash::check(password_input, password_hash_di_db)
        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->has('remember'))) {
            // Langkah 4: Login berhasil
            // Regenerate session untuk keamanan (cegah session fixation)
            $request->session()->regenerate();

            return redirect()->route('beranda')
                ->with('success', 'Selamat datang, ' . Auth::user()->nama . '!');
        }

        // Langkah 5: Login gagal
        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Email atau password yang anda masukkan salah.',
            ]);
    }

    /**
     * Proses logout
     * Route: GET /logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus session dan buat token CSRF baru
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}
