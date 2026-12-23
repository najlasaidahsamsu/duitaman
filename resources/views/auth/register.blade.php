@extends('layouts.app')
@section('judul', 'Register')

@section('isi')
    <section class="kartu login">
        <form method="POST" action="{{ route('register.proses') }}" class="tumpuk">
            @csrf

            <h1>Daftar Akun</h1>

            <div class="redup">
                Bergabung dengan DuitAman dan mulai atur keuanganmu.
            </div>

            <label>Nama lengkap
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap"
                    maxlength="100" required autofocus>
            </label>

            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>
            </label>

            <label>Kata sandi
                <input type="password" name="password" placeholder="Minimal 8 karakter" minlength="8" required>
            </label>

            <label>Konfirmasi kata sandi
                <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
            </label>

            <button type="submit" class="tombol">
                Daftar Sekarang
            </button>

            <div class="redup" style="text-align:center">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="color:#087F5B;font-weight:700">
                    Login di sini
                </a>
            </div>
        </form>
    </section>
@endsection
