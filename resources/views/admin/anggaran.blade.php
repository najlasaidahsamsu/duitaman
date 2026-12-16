@extends('layouts.app')
@section('judul', 'Monitor Anggaran')
@section('isi')
<div class="kepala">
    <div><h1>Monitor anggaran</h1><div class="redup">{{ $bulan->locale('id')->translatedFormat('F Y') }}. Batas yang tampil adalah batas yang berlaku saat ini.</div></div>
    <div class="aksi">@include('partials.bulan')@include('partials.kembali')</div>
</div>
@forelse ($data as $d)
    <section class="kartu tumpuk">
        <h2>{{ $d->user->name }}</h2>
        <div class="gulir"><table>
            <thead><tr><th>Kategori</th><th class="kanan">Terpakai</th><th class="kanan">Batas</th><th class="kanan">Persen</th><th>Status</th></tr></thead>
            <tbody>
            @foreach ($d->anggaran as $b)
                <tr><td>{{ $b->nama }}</td><td class="kanan">@rp($b->terpakai)</td><td class="kanan">@rp($b->batas)</td><td class="kanan">{{ $b->batas ? $b->persen.'%' : '-' }}</td>
                    <td><span class="lencana {{ $b->kelas }}">{{ $b->status }}</span></td></tr>
            @endforeach
            </tbody>
        </table></div>
    </section>
@empty
    <section class="kartu redup">Belum ada pengguna.</section>
@endforelse
@endsection
