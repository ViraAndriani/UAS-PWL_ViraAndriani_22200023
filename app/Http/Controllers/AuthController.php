<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 1. Menampilkan Halaman Form Register
    public function registerView()
    {
        return view('auth.register');
    }

    // 2. Memproses Data Pendaftaran Akun Baru
    public function register(Request $request)
    {
        // Validasi inputan data dari form
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Menyimpan user baru ke dalam database SQLite
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Otomatis buat user berstatus "Login" setelah mendaftar
        Auth::login($user);

        // Alihkan halaman secara otomatis ke Halaman Utama (Welcome) yang berisi 4 Kolom!
        return redirect('/');
    }

    // 3. Menampilkan Halaman Form Login
    public function loginView()
    {
        return view('auth.login');
    }

    // 4. Memproses Aksi Masuk Akun
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Jika berhasil login, alihkan ke Halaman Utama (Welcome)
            return redirect('/');
        }

        // Jika salah password/email, kembali dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ]);
    }
}