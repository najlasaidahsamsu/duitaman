@extends('layouts.app')
@section('judul', 'Ringkasan')
@section('isi')
<div class="kepala">
    <div><h1>Ringkasan keuangan</h1><div class="redup">{{ $bulan->locale('id')->translatedFormat('F Y') }}</div></div>
    <div class="aksi">@include('partials.bulan')<a class="tombol" href="{{ route('transaksi.index') }}">+ Catat transaksi</a></div>
</div>

@php $mood = $lewat ? 2 : ($hampir ? 1 : 0); @endphp
<section class="kartu aksi {{ ['aman', 'hampir', 'lewat'][$mood] }}" style="gap:14px">
    <div style="width:110px">@include('partials.svg-celengan')</div>
    <div>
        <h2>{{ ['Kondisi aman', 'Hati-hati, ada anggaran hampir habis', 'Waspada, ada anggaran yang jebol'][$mood] }}</h2>
        <div>{{ $lewat }} kategori lewat batas dan {{ $hampir }} kategori hampir habis.</div>
    </div>
</section>

<section class="kartu aksi" style="gap:24px">
    <div class="cincin" role="img" aria-label="Skor dompet {{ $skor }} dari 100" style="background:conic-gradient({{ $warnaSkor }} 0% {{ $skor }}%, #E7EEEB {{ $skor }}% 100%)">
        <div><span style="font-size:42px;line-height:1;font-weight:800">{{ $skor }}</span><span class="redup kecil">dari 100</span></div>
    </div>
    <div style="flex:1 1 280px">
        <h2>Skor Dompet: {{ $kataSkor }}</h2>
        <div>Skor mulai dari 100. Berkurang 20 untuk tiap kategori yang lewat batas, dan 10 untuk yang hampir habis.</div>
    </div>
</section>

<section class="baris" style="align-items:stretch">
    <div class="kartu" style="flex:2 1 340px;background:#0B6B53;color:#fff">
        <strong>Hari ini aman belanja</strong>
        <div style="font-size:48px;line-height:1.2;font-weight:800">@rp($perHari)</div>
        <div>Belanja paling banyak segini per hari agar cukup untuk {{ $sisaHari }} hari lagi. Sisa anggaran @rp($sisaAnggaran).</div>
    </div>
    <div class="kartu"><div class="redup">Uang yang tersisa</div><div class="besar hijau">@rp($saldo)</div><div class="redup">dari pemasukan @rp($masuk)</div></div>
    <div class="kartu"><div class="redup">Uang yang sudah keluar</div><div class="besar merah">@rp($keluar)</div><div class="redup">{{ $persenAnggaran }}% dari total anggaran</div></div>
</section>

<section class="kartu tumpuk">
    <h2>Dari setiap Rp100 yang masuk, Rp{{ $per100 }} sudah terpakai</h2>
    <div class="jalur" style="height:28px;border-radius:14px;background:#7FE0B5"><div class="isi" style="border-radius:0;width:{{ min(100, $per100) }}%;background:#B42318"></div></div>
</section>

@php
    $posisi = 0;
    $irisan = [];
    foreach ($peringkat->where('terpakai', '>', 0) as $k) {
        $akhir = $posisi + $k->terpakai / $keluar * 100;
        $irisan[] = "{$k->warna} {$posisi}% {$akhir}%";
        $posisi = $akhir;
    }
@endphp
<div class="baris">
    <section class="kartu tumpuk" style="flex:3 1 440px">
        <h2>Ke mana uangmu pergi?</h2>
        <div class="aksi" style="gap:24px;justify-content:center">
            <div class="cincin lebar" role="img" aria-label="Diagram pengeluaran per kategori, rinciannya ada di daftar" style="background:{{ $irisan ? 'conic-gradient('.implode(', ', $irisan).')' : '#E7EEEB' }}">
                <div><span class="redup kecil">Total keluar</span><strong>@rp($keluar)</strong></div>
            </div>
            <div class="tumpuk" style="flex:1 1 240px">
                @foreach ($peringkat as $k)
                    <div class="aksi" style="flex-wrap:nowrap">
                        <span class="titik" style="background:{{ $k->warna }}"></span>
                        <span style="flex:1;font-weight:600">{{ $k->nama }}</span>
                        <span class="kanan"><strong>@rp($k->terpakai)</strong><br><span class="redup kecil">{{ $keluar ? round($k->terpakai / $keluar * 100) : 0 }}%</span></span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="kartu tumpuk" style="flex:2 1 300px">
        <h2>Perlu diperhatikan</h2>
        @include('partials.peringatan')
        <a class="tombol garis" href="{{ route('anggaran.index') }}">Atur batas anggaran</a>
    </section>
</div>
@endsection
