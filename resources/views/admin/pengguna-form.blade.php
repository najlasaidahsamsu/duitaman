@extends('layouts.app')
@section('judul', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('isi')
<section class="kartu login">
    <form method="POST" action="{{ $user->exists ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}" class="tumpuk">
        @csrf
        @if ($user->exists) @method('PUT') @endif
        <h2>{{ $user->exists ? 'Ubah pengguna' : 'Tambah pengguna' }}</h2>
        <label>Nama<input name="name" value="{{ old('name', $user->name) }}" required maxlength="100"></label>
        <label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
        <label>Kata sandi {{ $user->exists ? '(kosongkan jika tidak diganti)' : '(minimal 8 karakter)' }}
            <input type="password" name="password" autocomplete="new-password" @required(! $user->exists)></label>
        <label>Role
            <select name="role">
                <option value="pengguna" @selected(old('role', $user->role) === 'pengguna')>Pengguna</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select></label>
        <label class="cek"><input type="checkbox" name="is_active" value="1" @checked(old('_token') ? old('is_active') : $user->is_active)> Akun aktif</label>
        <div class="aksi"><button type="submit" class="tombol">Simpan</button><a class="tombol garis" href="{{ route('admin.pengguna.index') }}">Batal</a></div>
    </form>
</section>
@endsection
