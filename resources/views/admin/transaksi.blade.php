@extends('layouts.app')
@section('judul', 'Monitor Transaksi')
@section('isi')
<div class="kepala"><h1>Monitor data transaksi</h1>@include('partials.kembali')</div>
<section class="kartu tumpuk">
    <form method="GET" class="aksi">
        <input type="month" name="bulan" aria-label="Pilih bulan" value="{{ $bulan->format('Y-m') }}" max="{{ now()->format('Y-m') }}">
        <select name="user" aria-label="Pilih pengguna">
            <option value="">Semua pengguna</option>
            @foreach ($users as $u)
                <option value="{{ $u->id }}" @selected($userId == $u->id)>{{ $u->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="tombol garis">Tampilkan</button>
    </form>
    <div class="gulir"><table>
        <thead><tr><th>Tanggal</th><th>Pengguna</th><th>Catatan</th><th>Kategori</th><th class="kanan">Jumlah</th></tr></thead>
        <tbody>
        @forelse ($transaksi as $t)
            <tr>
    <td>{{ $t->date->format('d/m/Y') }}</td>
    <td>{{ $t->user?->name ?? 'Pengguna tidak ditemukan' }}</td>
    <td>{{ $t->note ?? '-' }}</td>
    <td>{{ $t->category?->name ?? 'Kategori tidak ditemukan' }}</td>
    <td class="kanan {{ $t->type === 'masuk' ? 'hijau' : '' }}">
        {{ $t->type === 'masuk' ? '+' : '-' }}@rp($t->amount)
    </td>
</tr>
        @empty
            <tr><td colspan="5" class="redup">Tidak ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.pager', ['data' => $transaksi])
</section>
@endsection
