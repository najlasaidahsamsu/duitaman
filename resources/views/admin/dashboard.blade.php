@extends('layouts.app')
@section('judul', 'Dashboard Admin')
@section('isi')
<div><h1>Dashboard Admin</h1><div class="redup">Data bulan {{ now()->locale('id')->translatedFormat('F Y') }}</div></div>
<section class="grid">
    <div class="kartu"><div class="redup">Pengguna</div><div class="besar">{{ $jumlahPengguna }}</div></div>
    <div class="kartu"><div class="redup">Kategori</div><div class="besar">{{ $jumlahKategori }}</div></div>
    <div class="kartu"><div class="redup">Transaksi bulan ini</div><div class="besar">{{ $jumlahTransaksi }}</div></div>
    <div class="kartu"><div class="redup">Total pemasukan</div><div class="besar hijau">@rp($masuk)</div></div>
    <div class="kartu"><div class="redup">Total pengeluaran</div><div class="besar merah">@rp($keluar)</div></div>
</section>
<section class="kartu tumpuk">
    <h2>Menu</h2>
    <div class="aksi">
        <a class="tombol" href="{{ route('admin.pengguna.index') }}">Kelola data pengguna</a>
        <a class="tombol" href="{{ route('admin.kategori.index') }}">Kelola kategori transaksi</a>
        <a class="tombol garis" href="{{ route('admin.transaksi') }}">Monitor transaksi</a>
        <a class="tombol garis" href="{{ route('admin.anggaran') }}">Monitor anggaran</a>
        <a class="tombol garis" href="{{ route('admin.laporan') }}">Laporan keuangan</a>
        <a class="tombol garis" href="{{ route('admin.pengaturan') }}">Pengaturan sistem</a>
    </div>
</section>
<section class="kartu tumpuk">
    <h2>Transaksi terbaru</h2>
    <div class="gulir"><table>
        <thead><tr><th>Tanggal</th><th>Pengguna</th><th>Kategori</th><th class="kanan">Jumlah</th></tr></thead>
        <tbody>
        @forelse ($terbaru as $t)
            <tr><td>{{ $t->date->format('d/m/Y') }}</td><td>{{ $t->user->name }}</td><td>{{ $t->category->name }}</td><td class="kanan">{{ $t->type === 'masuk' ? '+' : '-' }}@rp($t->amount)</td></tr>
        @empty
            <tr><td colspan="4" class="redup">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
