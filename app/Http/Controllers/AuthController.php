<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman form login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses data login saat tombol Masuk diklik
    public function login(Request $request)
    {
        // Validasi format email dan password tidak boleh kosong
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cocokkan email & password dengan database
        if (Auth::attempt($credentials)) {
            // Buat ulang session ID demi keamanan
            $request->session()->regenerate();

            // Arahkan admin ke dashboard admin, penumpang ke daftar jadwal
            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('schedules.index');
        }

        // Jika gagal login, kembalikan ke form dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman form daftar akun baru
    public function showRegister()
    {
        return view('auth.register');
    }

    // Memproses pendaftaran penumpang baru
    public function register(Request $request)
    {
        // Validasi input registrasi
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        // Simpan user baru dengan role otomatis 'penumpang'
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'],
            'password' => Hash::make($validated['password']),
            'role' => 'penumpang',
        ]);

        // Langsung login setelah berhasil daftar
        Auth::login($user);

        return redirect()->route('schedules.index')->with('success', 'Akun berhasil dibuat.');
    }

    // Memproses keluar akun (logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}