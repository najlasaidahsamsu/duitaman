@extends('layouts.app')
@section('judul', 'Laporan Keuangan')
@section('isi')
<div class="kepala">
    <div><h1>Laporan keuangan</h1><div class="redup">{{ $bulan->locale('id')->translatedFormat('F Y') }}</div></div>
    <div class="aksi">@include('partials.bulan')<button type="button" class="tombol tanpa-cetak" onclick="window.print()">Cetak / PDF</button>@include('partials.kembali')</div>
</div>
<section class="baris">
    <div class="kartu"><div class="redup">Total pemasukan</div><div class="besar hijau">@rp($masuk)</div></div>
    <div class="kartu"><div class="redup">Total pengeluaran</div><div class="besar merah">@rp($keluar)</div></div>
    <div class="kartu"><div class="redup">Selisih</div><div class="besar">@rp($masuk - $keluar)</div></div>
</section>
<section class="kartu tumpuk">
    <h2>Pengeluaran per kategori</h2>
    @forelse ($perKategori as $nama => $total)
        <div><div class="pager"><span>{{ $nama }}</span><strong>@rp($total)</strong></div>
            <div class="jalur"><div class="isi" style="width:{{ round($total / $keluar * 100) }}%;background:#0B6B53"></div></div></div>
    @empty
        <div class="redup">Belum ada pengeluaran.</div>
    @endforelse
</section>
<section class="kartu tumpuk">
    <h2>Rekap per pengguna</h2>
    <div class="gulir"><table>
        <thead><tr><th>Pengguna</th><th>Transaksi</th><th class="kanan">Pemasukan</th><th class="kanan">Pengeluaran</th><th class="kanan">Selisih</th></tr></thead>
        <tbody>
        @forelse ($perPengguna as $p)
            <tr><td>{{ $p->nama }}</td><td>{{ $p->jumlah }}</td><td class="kanan">@rp($p->masuk)</td><td class="kanan">@rp($p->keluar)</td><td class="kanan">@rp($p->masuk - $p->keluar)</td></tr>
        @empty
            <tr><td colspan="5" class="redup">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
@endsection
