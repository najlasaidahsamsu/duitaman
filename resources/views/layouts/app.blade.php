<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Beranda') - {{ $namaAplikasi }}</title>
    <link rel="stylesheet" href="{{ asset('css/duitaman.css') }}">
    <link rel="stylesheet" href="{{ asset('css/liquid-glass.css') }}">
</head>

<body>
    <header>
        <div class="wadah">
            <div class="merek">
                <svg width="32" height="32" viewBox="0 0 32 32" aria-hidden="true">
                    <path d="M16 2 28 7v8c0 8-5 13-12 15C9 28 4 23 4 15V7z" fill="#7FE0B5" />
                    <path d="m10 16 4 4 8-8" fill="none" stroke="#0E2A22" stroke-width="3" />
                </svg>
                <span>{{ $namaAplikasi }}</span>
            </div>
            @auth
                @php
                    $menu = auth()->user()->isAdmin()
                        ? [
                            'admin.dashboard' => [
                                'Dashboard Admin',
                                'admin.dashboard',
                                '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/>',
                            ],
                            'admin.pengguna.index' => [
                                'Data Pengguna',
                                'admin.pengguna.*',
                                '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
                            ],
                            'admin.pengaturan' => [
                                'Pengaturan Admin',
                                'admin.pengaturan',
                                '<circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.5.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.5-.9l-1.7.7-1.4-2.4 1.4-1.1a8 8 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.5-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.5.9l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1 0 1.8z"/>',
                            ],
                        ]
                        : [
                            'beranda' => ['Beranda', 'beranda', ''],
                            'ringkasan' => ['Ringkasan', 'ringkasan', ''],
                            'transaksi.index' => ['Transaksi', 'transaksi.*', ''],
                            'anggaran.index' => ['Anggaran', 'anggaran.*', ''],
                            'analisis' => ['Analisis', 'analisis', ''],
                        ];
                @endphp

                <nav aria-label="Menu utama">
                    @foreach ($menu as $rute => [$teks, $pola, $ikon])
                        <a href="{{ route($rute) }}" @class(['aktif' => request()->routeIs($pola)])>
                            @if ($ikon)
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $ikon !!}
                                </svg>
                            @endif
                            <span>{{ $teks }}</span>
                        </a>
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
            @if ($pengumuman && !auth()->user()->isAdmin())
                <div class="notis hampir">{{ $pengumuman }}</div>
            @endif
        @endauth
        @if (session('sukses'))
            <div role="status" class="notis {{ ['aman', 'hampir', 'lewat'][session('level', 0)] }}">
                {{ session('sukses') }}</div>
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


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('[data-rupiah]');

            function formatRupiah(value) {
                const angka = value.replace(/\D/g, '');

                if (!angka) return '';

                return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            inputs.forEach(function(input) {
                // Format nilai awal
                input.value = formatRupiah(input.value);

                // Format otomatis saat pengguna mengetik
                input.addEventListener('input', function() {
                    input.value = formatRupiah(input.value);
                });
            });

            // Hilangkan titik sebelum data dikirim ke server
            document.querySelectorAll('form').forEach(function(form) {
                form.addEventListener('submit', function() {
                    inputs.forEach(function(input) {
                        if (form.contains(input)) {
                            input.value = input.value.replace(/\./g, '');
                        }
                    });
                });
            });
        });
    </script>

</body>
</html>
