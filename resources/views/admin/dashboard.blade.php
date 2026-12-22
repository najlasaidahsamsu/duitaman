@extends('layouts.app')

@section('judul', 'Dashboard Admin')

@section('isi')


{{-- HEADER DASHBOARD --}}
<section class="kepala">
    <div>
        <div class="redup kecil">HALO, ADMINISTRATOR</div>
        <h1>Dashboard Admin</h1>
        <p class="redup">
            Selamat datang, {{ auth()->user()->name }}!
            Berikut ringkasan pengelolaan DuitAman.
        </p>
    </div>

    <div class="redup kecil">
        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
    </div>
</section>

{{-- STATISTIK PENGGUNA --}}
<section class="grid">

    <div class="kartu tumpuk">
        <div class="baris">
            <div>
                <div class="redup kecil">Total Pengguna</div>
                <div class="besar">{{ $jumlahPengguna }}</div>
            </div>
            <div class="hijau">
                <svg width="38" height="38" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
        </div>
        <div class="redup kecil">Seluruh akun pengguna</div>
    </div>

    <div class="kartu tumpuk">
        <div class="baris">
            <div>
                <div class="redup kecil">Akun Aktif</div>
                <div class="besar hijau">{{ $akunAktif }}</div>
            </div>
            <div class="hijau">
                <svg width="38" height="38" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m8 12 3 3 5-6"/>
                </svg>
            </div>
        </div>
        <div class="redup kecil">Pengguna yang dapat mengakses sistem</div>
    </div>

    <div class="kartu tumpuk">
        <div class="baris">
            <div>
                <div class="redup kecil">Akun Nonaktif</div>
                <div class="besar merah">{{ $akunNonaktif }}</div>
            </div>
            <div class="merah">
                <svg width="38" height="38" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m15 9-6 6m0-6 6 6"/>
                </svg>
            </div>
        </div>
        <div class="redup kecil">Pengguna yang dinonaktifkan</div>
    </div>

    <div class="kartu tumpuk">
        <div class="baris">
            <div>
                <div class="redup kecil">Administrator</div>
                <div class="besar">{{ $jumlahAdmin }}</div>
            </div>
            <div class="hijau">
                <svg width="38" height="38" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>
        </div>
        <div class="redup kecil">Total akun administrator</div>
    </div>

</section>

{{-- INFORMASI PENGGUNA BARU --}}
<section class="kartu tumpuk">
    <div class="kepala">
        <div>
            <h2>Pengguna Baru</h2>
            <div class="redup kecil">
                Jumlah pengguna yang mendaftar bulan ini
            </div>
        </div>

        <div class="besar hijau">
            {{ $penggunaBaru }}
        </div>
    </div>
</section>

{{-- AKSI CEPAT --}}
<section class="kartu tumpuk">
    <h2>Aksi Cepat</h2>
    <p class="redup kecil">
        Akses fitur utama pengelolaan administrator.
    </p>

    <div class="aksi">
        <a href="{{ route('admin.pengguna.index') }}" class="tombol">
            Kelola Data Pengguna
        </a>

        <a href="{{ route('admin.pengaturan') }}" class="tombol garis">
            Pengaturan Admin
        </a>
    </div>
</section>

{{-- TABEL PENGGUNA TERBARU --}}
<section class="kartu tumpuk">

    <div class="kepala">
        <div>
            <h2>Pengguna Terbaru</h2>
            <div class="redup kecil">
                Lima pengguna yang terakhir terdaftar
            </div>
        </div>

        <a href="{{ route('admin.pengguna.index') }}">
            Lihat Semua →
        </a>
    </div>

    <div class="gulir">
        <table>
            <thead>
                <tr>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($penggunaTerbaru as $pengguna)
                    <tr>
                        <td>
                            <strong>{{ $pengguna->name }}</strong>
                        </td>

                        <td>{{ $pengguna->email }}</td>

                        <td>
                            {{ $pengguna->created_at?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>
                            @if ($pengguna->is_active)
                                <span class="lencana aman">Aktif</span>
                            @else
                                <span class="lencana lewat">Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="redup">
                            Belum ada pengguna terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>

@endsection
