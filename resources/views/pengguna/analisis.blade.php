@extends('layouts.app')
@section('judul', 'Analisis')
@section('isi')
<div class="kepala">
    <div><h1>Analisis kebiasaan belanja</h1><div class="redup">{{ $bulan->locale('id')->translatedFormat('F Y') }}</div></div>
    @include('partials.bulan')
</div>
<section class="baris" style="align-items:stretch">
    @foreach (['Kategori terbesar' => $terbesar, 'Terbesar di luar tagihan rutin' => $terbesarFleksibel] as $judul => $k)
        <div class="kartu">
            <div class="redup">{{ $judul }}</div>
            <div class="besar">{{ $k?->nama ?? '-' }}</div>
            @if ($k)<div>@rp($k->terpakai), {{ round($k->terpakai / $total * 100) }}% dari total</div>@endif
        </div>
    @endforeach
    <div class="kartu hampir">
        <div>Kebocoran kecil (di bawah @rp($batasKecil))</div>
        <div class="besar">@rp($bocor)</div>
        <div>{{ $jumlahKecil }} transaksi. Jika berlanjut, sekitar @rp($proyeksi) sebulan.</div>
    </div>
</section>
<section class="kartu tumpuk">
    <h2>Belanja harian, tanpa tagihan rutin</h2>
    <div class="redup">Makin tinggi batangnya, makin banyak uang keluar hari itu. Angka dalam ribuan rupiah.</div>
    <div class="batang">
        @foreach ($hari as $d)
            <div title="Tanggal {{ $d->hari }}: @rp($d->total)">
                <span>{{ round($d->total / 1000) }}</span>
                <span class="bar" style="height:{{ $puncak->total ? round($d->total / $puncak->total * 86) : 0 }}%;background:{{ $puncak->total && $d->total === $puncak->total ? '#B7791F' : '#0B6B53' }}"></span>
            </div>
        @endforeach
    </div>
    <div class="hari">@foreach ($hari as $d)<span>{{ $d->hari }}</span>@endforeach</div>
    @if ($puncak->total)
        <div>Hari paling boros: <strong>tanggal {{ $puncak->hari }}, @rp($puncak->total)</strong></div>
    @endif
</section>
<section class="kartu tumpuk">
    <h2>Peringatan</h2>
    @include('partials.peringatan')
</section>
<section class="kartu aman">
    <h2>Saran hemat</h2>
    <div>Kurangi separuh pengeluaran kecil dan kamu bisa menyimpan sekitar <strong>@rp($hemat)</strong> per bulan.</div>
</section>
@endsection
