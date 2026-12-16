@extends('layouts.app')
@section('judul', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('isi')
<section class="kartu login">
    <form method="POST" action="{{ $category->exists ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}" class="tumpuk">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <h2>{{ $category->exists ? 'Ubah kategori' : 'Tambah kategori' }}</h2>
        <label>Nama<input name="name" value="{{ old('name', $category->name) }}" required maxlength="50"></label>
        <label>Jenis
            <select name="type">
                <option value="keluar" @selected(old('type', $category->type) === 'keluar')>Pengeluaran</option>
                <option value="masuk" @selected(old('type', $category->type) === 'masuk')>Pemasukan</option>
            </select></label>
        <label>Warna<input type="color" name="color" value="{{ old('color', $category->color) }}"></label>
        <label>Batas anggaran bawaan (Rp)<input name="default_limit" inputmode="numeric" value="{{ old('default_limit', $category->default_limit) }}"></label>
        <label>Saran hemat<input name="tip" maxlength="150" value="{{ old('tip', $category->tip) }}"></label>
        <label class="cek"><input type="checkbox" name="is_fixed" value="1" @checked(old('_token') ? old('is_fixed') : $category->is_fixed)> Tagihan rutin (tidak dihitung di belanja harian)</label>
        <label class="cek"><input type="checkbox" name="is_active" value="1" @checked(old('_token') ? old('is_active') : $category->is_active)> Kategori aktif</label>
        <div class="aksi"><button type="submit" class="tombol">Simpan</button><a class="tombol garis" href="{{ route('admin.kategori.index') }}">Batal</a></div>
    </form>
</section>
@endsection
