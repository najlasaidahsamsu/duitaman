@extends('layouts.app')
@section('judul', 'Pengaturan Sistem')
@section('isi')
<div class="kepala"><h1>Pengaturan sistem</h1>@include('partials.kembali')</div>
<section class="kartu">
    <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="tumpuk" style="max-width:520px">
        @csrf @method('PUT')
        <label>Nama aplikasi<input name="app_name" value="{{ old('app_name', $app_name) }}" required maxlength="50"></label>
        <label>Ambang peringatan anggaran (%)<input type="number" name="warning_percent" min="50" max="100" value="{{ old('warning_percent', $warning_percent) }}" required></label>
        <label>Batas "pengeluaran kecil" (Rp)<input name="small_expense" inputmode="numeric" value="{{ old('small_expense', $small_expense) }}" required></label>
        <label>Pengumuman untuk pengguna<input name="announcement" maxlength="200" value="{{ old('announcement', $announcement) }}"></label>
        <button type="submit" class="tombol">Simpan</button>
    </form>
</section>
@endsection
