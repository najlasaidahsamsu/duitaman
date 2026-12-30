@extends('layouts.app')
@section('judul', 'Transaksi')
@section('isi')
    <div class="kepala">
        <div>
            <h1>Transaksi</h1>
            <div>Tulis setiap uang yang masuk atau keluar di sini.</div>
        </div>
    </div>
    <div class="baris">
        <form method="POST" action="{{ route('transaksi.store') }}" class="kartu tumpuk" style="flex:1 1 280px">
            @csrf
            <h2>Catat transaksi</h2>
            <div class="redup">Isi cepat:</div>
            <div class="aksi">
                @foreach ([['Kopi', 28000, 'Kopi & jajan', 'Es kopi susu'], ['Makan', 45000, 'Makan', 'Makan siang'], ['Belanja', 150000, 'Belanja online', 'Belanja online']] as [$nama, $nilai, $kat, $cat])
                    @if ($k = $kategori->first(fn($x) => $x->name === $kat && $x->is_active))
                        <button type="button" class="chip" data-jumlah="{{ $nilai }}"
                            data-kategori="{{ $k->id }}" data-catatan="{{ $cat }}">{{ $nama }}
                            @rp($nilai)</button>
                    @endif
                @endforeach
            </div>
            <div class="pilih">
                <label><input type="radio" name="type" value="keluar"
                        @checked(old('type', 'keluar') === 'keluar')><span>Pengeluaran</span></label>
                <label><input type="radio" name="type" value="masuk"
                        @checked(old('type') === 'masuk')><span>Pemasukan</span></label>
            </div>
            <label>Jumlah (Rp)
                <input id="amount" name="amount" type="text" inputmode="numeric" data-rupiah
                    placeholder="Contoh: 28.000" value="{{ old('amount') }}" required>
            </label>

            <label id="kotak-kategori">
                Kategori / Anggaran

                <select id="target" name="target" required>
                    <optgroup label="Kategori Bawaan">
                        @foreach ($kategori->where('type', 'keluar')->where('is_active', true) as $k)
                            <option value="kategori-{{ $k->id }}" @selected(old('target') === 'kategori-' . $k->id)>
                                {{ $namaKhusus[$k->id] ?? $k->name }}
                            </option>
                        @endforeach
                    </optgroup>

                    @if ($anggaranPribadi->isNotEmpty())
                        <optgroup label="Anggaran Saya">
                            @foreach ($anggaranPribadi as $b)
                                <option value="anggaran-{{ $b->id }}" @selected(old('target') === 'anggaran-' . $b->id)>
                                    {{ $b->custom_name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endif
                </select>

                @error('target')
                    <div class="redup">{{ $message }}</div>
                @enderror
            </label>

            <label>Tanggal
                <input type="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                    max="{{ now()->toDateString() }}" required>
            </label>
            <label>Catatan
                <input id="note" name="note" maxlength="100" value="{{ old('note') }}">
            </label>
            <button type="submit" class="tombol">Simpan</button>
        </form>

        <section class="kartu tumpuk" style="flex:3 1 520px">
            <div class="kepala">
                <h2>Riwayat ({{ min($transaksi->count(), 10) }} dari {{ $transaksi->count() }} transaksi)</h2>
                <form method="GET" class="aksi">
                    <input type="month" name="bulan" aria-label="Pilih bulan" value="{{ $bulan->format('Y-m') }}"
                        max="{{ now()->format('Y-m') }}">
                    <select name="kategori" aria-label="Saring kategori">
                        <option value="">Semua</option>
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}" @selected($filter == $k->id)>{{ $k->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="tombol garis">Tampilkan</button>
                    <button type="submit" formaction="{{ route('transaksi.export') }}" formmethod="GET" class="tombol"
                        style="display: inline-flex; align-items: center; gap: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <path d="M14 2v6h6" />
                            <path d="m8 13 4 6" />
                            <path d="m12 13-4 6" />
                            <path d="M14 13h3" />
                            <path d="M14 17h3" />
                        </svg>

                        Export Excel
                    </button>
                </form>
            </div>
            <div class="gulir">
                <table>
                    <thead>
                        <tr>
                            <th>Tgl</th>
                            <th>Catatan</th>
                            <th>Kategori</th>
                            <th class="kanan">Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi->take(10) as $t)
                            <tr>
                                <td>{{ $t->date->locale('id')->translatedFormat('j M') }}</td>
                                <td>{{ $t->note }}</td>
                                <td>@php
                                    $namaKategori =
                                        $t->category?->name ?? ($t->budget?->custom_name ?? 'Anggaran dihapus');

                                    $warnaKategori = $t->category?->color ?? '#3978D4';
                                @endphp

                                    <span class="label-kat" style="border-color:{{ $warnaKategori }}">
                                        {{ $namaKategori }}
                                    </span>
                                </td>
                                <td class="kanan {{ $t->type === 'masuk' ? 'hijau' : '' }}">
                                    <strong>{{ $t->type === 'masuk' ? '+' : '-' }}@rp($t->amount)</strong>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('transaksi.destroy', $t) }}"
                                        onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tombol bahaya">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="redup">Belum ada transaksi. Catat lewat formulir.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($transaksi->count() > 10)
                <div class="redup" style="text-align: center; padding: 10px;">
                    Menampilkan 10 transaksi terbaru dari
                    {{ $transaksi->count() }} transaksi.
                    Seluruh transaksi dapat diunduh melalui Export Excel.
                </div>
            @endif
        </section>
    </div>
    <script>
        const radio = document.querySelectorAll('input[name=type]');
        document.getElementById('target').value = 'kategori-' + b.dataset.kategori;

        function aturKategori() {
            const masuk = document.querySelector('input[name=type]:checked').value === 'masuk';
            document.getElementById('kotak-kategori').style.display = masuk ? 'none' : '';
            document.getElementById('target').disabled = masuk;
        }
        radio.forEach(r => r.addEventListener('change', aturKategori));
        document.querySelectorAll('.chip').forEach(b => b.addEventListener('click', () => {
            radio[0].checked = true;
            aturKategori();
            document.getElementById('amount').value = b.dataset.jumlah;
            document.getElementById('target').value = b.dataset.kategori;
            document.getElementById('note').value = b.dataset.catatan;
        }));
        aturKategori();
    </script>
@endsection
