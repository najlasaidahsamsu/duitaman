@extends('layouts.app')
@section('judul', 'Login')
@section('isi')

    <section class="kartu login">
        <form method="POST" action="{{ route('login.proses') }}" class="tumpuk">
            @csrf
            <h1>Masuk</h1>
            <div class="redup">Catat uangmu, ketahui ke mana perginya.</div>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </label>
            <label>Kata sandi
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <label class="cek"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button type="submit" class="tombol">Login</button>
            <div class="redup" style="text-align:center">
                Belum punya akun?

                <a href="{{ route('register') }}" style="color:#087F5B;font-weight:700">
                    Daftar sekarang
                </a>
            </div>
        </form>
    </section>
@endsection
