<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function home()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // Pilih Role
        return redirect()->route(
            Auth::user()->role === 'admin' ? 'admin.dashboard' : 'beranda'
        );
    }

    public function form()
    {
        return view('auth.login');
    }

    // Validasi Login
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $kunci = Str::lower($data['email']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($kunci) . ' detik.',
            ]);
        }

        if (! Auth::attempt($data + ['is_active' => true], $request->boolean('remember'))) {
            RateLimiter::hit($kunci);

            // Tampilkan Pesan Kesalahan -> kembali ke Login
            return back()->withErrors(['email' => 'Email atau kata sandi salah, atau akun tidak aktif.'])->onlyInput('email');
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    // Menampilkan halaman Register
    public function registerForm()
    {
        return view('auth.register');
    }

    // Proses pendaftaran akun
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'pengguna',
            'is_active' => true,
        ]);

        return redirect()
            ->route('login')
            ->with('sukses', 'Pendaftaran berhasil! Silakan login menggunakan akun Anda.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Anda sudah keluar dari sistem.');
    }
}
