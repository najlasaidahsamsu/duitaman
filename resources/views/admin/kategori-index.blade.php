@extends('layouts.app')
@section('judul', 'Kategori Transaksi')
@section('isi')
<div class="kepala"><h1>Kategori transaksi</h1><div class="aksi">@include('partials.kembali')<a class="tombol" href="{{ route('admin.kategori.create') }}">+ Tambah kategori</a></div></div>
<section class="kartu gulir"><table>
    <thead><tr><th>Nama</th><th>Jenis</th><th class="kanan">Batas bawaan</th><th>Dipakai</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($kategori as $k)
        <tr>
            <td><span class="titik" style="background:{{ $k->color }}"></span> {{ $k->name }}</td>
            <td>{{ $k->type === 'masuk' ? 'Pemasukan' : 'Pengeluaran' }}</td>
            <td class="kanan">{{ $k->type === 'keluar' ? \App\Support\Rupiah::format($k->default_limit) : '-' }}</td>
            <td>{{ $k->transactions_count }} transaksi</td>
            <td><span class="lencana {{ $k->is_active ? 'aman' : 'lewat' }}">{{ $k->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td><div class="aksi">
                <a class="tombol garis" href="{{ route('admin.kategori.edit', $k) }}">Ubah</a>
                <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')<button type="submit" class="tombol bahaya">Hapus</button>
                </form>
            </div></td>
        </tr>
    @endforeach
    </tbody>
</table></section>
@endsection
