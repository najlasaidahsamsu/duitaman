@extends('layouts.app')
@section('judul', 'Data Pengguna')
@section('isi')
<div class="kepala"><h1>Data pengguna</h1><div class="aksi">@include('partials.kembali')<a class="tombol" href="{{ route('admin.pengguna.create') }}">+ Tambah pengguna</a></div></div>
<section class="kartu tumpuk">
    <form method="GET" class="aksi">
        <input name="cari" value="{{ $cari }}" placeholder="Cari nama atau email" aria-label="Cari pengguna">
        <button type="submit" class="tombol garis">Cari</button>
    </form>
    <div class="gulir"><table>
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($users as $u)
            <tr>
                <td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ ucfirst($u->role) }}</td>
                <td><span class="lencana {{ $u->is_active ? 'aman' : 'lewat' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td><div class="aksi">
                    <a class="tombol garis" href="{{ route('admin.pengguna.edit', $u) }}">Ubah</a>
                    @unless ($u->is(auth()->user()))
                        <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna beserta seluruh transaksinya?')">
                            @csrf @method('DELETE')<button type="submit" class="tombol bahaya">Hapus</button>
                        </form>
                    @endunless
                </div></td>
            </tr>
        @empty
            <tr><td colspan="5" class="redup">Pengguna tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.pager', ['data' => $users])
</section>
@endsection
