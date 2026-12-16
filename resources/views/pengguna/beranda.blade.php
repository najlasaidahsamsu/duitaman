@extends('layouts.app')
@section('judul', 'Beranda')
@section('isi')
<section class="hero">
    <div class="tumpuk" style="flex:1 1 360px;min-width:0">
        <h1>Uangmu habis <span style="color:#C6F36B">ke mana?</span></h1>
        <div style="font-size:19px;color:#DCEFE6;max-width:30em">{{ $namaAplikasi }} mencatat pemasukan dan pengeluaranmu, menunjukkan kategori paling boros, lalu mengingatkan sebelum anggaran jebol.</div>
        <div class="aksi">
            <a class="tombol utama" href="{{ route('ringkasan') }}">Lihat ringkasan</a>
            <a class="tombol kedua" href="{{ route('transaksi.index') }}">Catat pengeluaran</a>
        </div>
    </div>
    <div style="flex:1 1 300px;max-width:480px;min-width:0;margin:0 auto">@include('partials.svg-hero')</div>
</section>

<section class="tumpuk">
    <h2>Pernah mengalami ini?</h2>
    <div class="baris masalah" style="align-items:stretch">
        <div class="kartu" style="background:#FFE8DC">@include('partials.svg-jajan')<h2>Jajan terasa sepele</h2><div>Kopi, camilan, dan langganan kecil diam-diam menumpuk.</div></div>
        <div class="kartu" style="background:#FFF0BF">@include('partials.svg-catat')<h2>Tidak pernah dicatat</h2><div>Akhir bulan bingung uangnya dipakai untuk apa saja.</div></div>
        <div class="kartu" style="background:#FBE0EA">@include('partials.svg-habis')<h2>Habis sebelum gajian</h2><div>Tidak ada batas, jadi tidak tahu kapan harus berhenti.</div></div>
    </div>
</section>

<section class="baris" style="align-items:center">
    <div><h2>Sedikit-sedikit, lama-lama jadi besar</h2><div class="redup">Pengeluaranmu bulan ini dari tiga kategori yang sering dianggap sepele.</div></div>
    <div class="kartu tumpuk struk">
        <h2>Struk "cuma sedikit kok"</h2>
        @foreach ($struk as $s)
            <div class="pager" style="border-bottom:2px dashed #C9D6D2;padding-bottom:8px"><span>{{ $s->nama }}</span><strong>@rp($s->terpakai)</strong></div>
        @endforeach
        <div class="pager merah besar" style="font-size:22px"><span>Total</span><span>@rp($struk->sum('terpakai'))</span></div>
    </div>
</section>

<section class="kartu gelap tumpuk">
    <h2>Cukup tiga langkah</h2>
    <div class="baris">
        <div><h2>1. Catat</h2>Isi jumlah dan kategori setiap ada uang masuk atau keluar.</div>
        <div><h2>2. Lihat</h2>Grafik menunjukkan ke mana uangmu paling banyak pergi.</div>
        <div><h2>3. Jaga</h2>Atur batas, lalu dapat peringatan saat hampir terlewati.</div>
    </div>
</section>
@endsection
