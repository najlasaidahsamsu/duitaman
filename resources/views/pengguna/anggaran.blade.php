
        @extends('layouts.app')

        @section('judul', 'Anggaran')

        @section('isi')
        <div class="tumpuk">

            <div>
                <h1>Anggaran Bulanan</h1>
                <div class="redup">
                    Atur batas pengeluaran dan buat anggaran sesuai kebutuhanmu.
                </div>
            </div>

            {{-- TOMBOL TAMBAH ANGGARAN --}}
            <div>
                <button
                    type="button"
                    class="tombol"
                    id="btnTambahAnggaran"
                    onclick="toggleFormAnggaran()"
                >
                    + Tambah Anggaran
                </button>
            </div>

            {{-- FORM TAMBAH ANGGARAN --}}
            <div
                class="kartu tumpuk"
                id="formAnggaran"
                style="display: {{ $errors->any() ? 'block' : 'none' }};"
            >
                <h2>Tambah Anggaran Sendiri</h2>

                <form method="POST" action="{{ route('anggaran.store') }}" class="tumpuk">
                    @csrf

                    <div>
                        <label for="custom_name">Nama Anggaran</label>
                        <input
                            id="custom_name"
                            type="text"
                            name="custom_name"
                            value="{{ old('custom_name') }}"
                            placeholder="Contoh: Tabungan Liburan"
                            maxlength="100"
                            required
                        >
                        @error('custom_name')
                            <div class="redup">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="limit_amount">Nominal Anggaran</label>
                        <input
                            id="limit_amount"
                            type="number"
                            name="limit_amount"
                            value="{{ old('limit_amount') }}"
                            placeholder="Contoh: 500000"
                            min="1"
                            required
                        >
                        @error('limit_amount')
                            <div class="redup">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="aksi">
                        <button type="submit" class="tombol">
                            Simpan Anggaran
                        </button>

                        <button
                            type="button"
                            class="tombol"
                            onclick="toggleFormAnggaran()"
                        >
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            {{-- PESAN BERHASIL --}}
            @if (session('sukses'))
                <div class="kartu">
                    {{ session('sukses') }}
                </div>
            @endif

            {{-- DAFTAR ANGGARAN --}}
            <div>
                <h2>Daftar Anggaran</h2>

                <div class="grid">
                    @forelse ($anggaran as $b)
                        <div class="kartu tumpuk">

                            <div class="pager">
                                <h2 class="aksi">
                                    <span
                                        class="titik"
                                        style="background:{{ $b->warna }}"
                                    ></span>
                                    {{ $b->nama }}
                                </h2>

                                <span class="lencana {{ $b->kelas }}">
                                    {{ $b->status }}
                                </span>
                            </div>

                            <div class="jalur">
                                <div
                                    class="isi"
                                    style="width:{{ $b->batas ? min(100, $b->persen) : 0 }}%;background:{{ ['#0B6B53', '#B7791F', '#B42318'][$b->level] }}"
                                ></div>
                            </div>

                            <div class="besar" style="font-size:20px">
                                @if (! $b->batas)
                                    Belum ada batas
                                @elseif ($b->sisa < 0)
                                    Lebih @rp(-$b->sisa)
                                @else
                                    Sisa @rp($b->sisa)
                                @endif
                            </div>

                            <div class="redup">
                                Terpakai @rp($b->terpakai)
                                @if ($b->batas)
                                    ({{ $b->persen }}%)
                                @endif
                            </div>

                @if (!empty($b->custom))

                    {{-- ANGGARAN BUATAN PENGGUNA --}}
                    <form
                        method="POST"
                        action="{{ route('anggaran.updateCustom', $b->id) }}"
                        class="aksi"
                        style="flex-wrap:nowrap"
                    >
                        @csrf
                        @method('PUT')

                        <strong>Rp</strong>

                        <input
                            name="limit_amount"
                            type="number"
                            min="1"
                            value="{{ $b->batas }}"
                            aria-label="Batas {{ $b->nama }}"
                            style="flex:1;min-width:0"
                            required
                        >

                        <button type="submit" class="tombol">
                            Simpan
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('anggaran.destroy', $b->id) }}"
                        onsubmit="return confirm('Yakin ingin menghapus anggaran ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="tombol">
                            Hapus Anggaran
                        </button>
                    </form>

                @else

                    {{-- ANGGARAN KATEGORI BAWAAN --}}
                    <form
                        method="POST"
                        action="{{ route('anggaran.update', $b->id) }}"
                        class="aksi"
                        style="flex-wrap:nowrap"
                    >
                        @csrf
                        @method('PUT')

                        <strong>Rp</strong>

                        <input
                            name="limit_amount"
                            inputmode="numeric"
                            aria-label="Batas {{ $b->nama }}"
                            value="{{ $b->batas }}"
                            style="flex:1;min-width:0"
                        >

                        <button type="submit" class="tombol">
                            Simpan
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('anggaran.destroyCategory', $b->id) }}"
                        onsubmit="return confirm('Yakin ingin menghapus batas anggaran {{ $b->nama }}?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="tombol">
                            Hapus Anggaran
                        </button>
                    </form>

                @endif


                        </div>
                    @empty
                        <div class="kartu">
                            Belum ada anggaran yang tersedia.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <script>
            function toggleFormAnggaran() {
                const form = document.getElementById('formAnggaran');

                if (form.style.display === 'none') {
                    form.style.display = 'block';
                } else {
                    form.style.display = 'none';
                }
            }
        </script>
        @endsection
