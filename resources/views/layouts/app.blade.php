<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Beranda') - {{ $namaAplikasi }}</title>
    <link rel="stylesheet" href="{{ asset('css/duitaman.css') }}">
</head>
<body>
<header>
    <div class="wadah">
        <div class="merek">
            <svg width="32" height="32" viewBox="0 0 32 32" aria-hidden="true"><path d="M16 2 28 7v8c0 8-5 13-12 15C9 28 4 23 4 15V7z" fill="#7FE0B5"/><path d="m10 16 4 4 8-8" fill="none" stroke="#0E2A22" stroke-width="3"/></svg>
            <span>{{ $namaAplikasi }}</span>
        </div>
        @auth
            @php
                $menu = auth()->user()->isAdmin()
                    ? ['admin.dashboard' => ['Dashboard', 'admin.dashboard'], 'admin.pengguna.index' => ['Pengguna', 'admin.pengguna.*'], 'admin.kategori.index' => ['Kategori', 'admin.kategori.*'], 'admin.transaksi' => ['Transaksi', 'admin.transaksi'], 'admin.anggaran' => ['Anggaran', 'admin.anggaran'], 'admin.laporan' => ['Laporan', 'admin.laporan'], 'admin.pengaturan' => ['Pengaturan', 'admin.pengaturan']]
                    : ['beranda' => ['Beranda', 'beranda'], 'ringkasan' => ['Ringkasan', 'ringkasan'], 'transaksi.index' => ['Transaksi', 'transaksi.*'], 'anggaran.index' => ['Anggaran', 'anggaran.*'], 'analisis' => ['Analisis', 'analisis']];
            @endphp
            <nav aria-label="Menu utama">
                @foreach ($menu as $rute => [$teks, $pola])
                    <a href="{{ route($rute) }}" @class(['aktif' => request()->routeIs($pola)])>{{ $teks }}</a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Logout dari sistem?')">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </nav>
        @endauth
    </div>
</header>

<main class="wadah">
    @auth
        @if ($pengumuman && ! auth()->user()->isAdmin())
            <div class="notis hampir">{{ $pengumuman }}</div>
        @endif
    @endauth
    @if (session('sukses'))
        <div role="status" class="notis {{ ['aman', 'hampir', 'lewat'][session('level', 0)] }}">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
        <div role="alert" class="notis lewat">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    @endif

    @yield('isi')
</main>
</body>
</html>
