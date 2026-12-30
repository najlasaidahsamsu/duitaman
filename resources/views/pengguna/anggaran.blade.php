@extends('layouts.app')

@section('judul', 'Anggaran')

@section('isi')
    <div class="tumpuk">

        {{-- JUDUL HALAMAN --}}
        <div>
            <h1>Anggaran Bulanan</h1>
            <div class="redup">
                Atur batas pengeluaran dan buat anggaran sesuai kebutuhanmu.
            </div>
        </div>

        {{-- TOMBOL TAMBAH ANGGARAN --}}
        <div>
            <button type="button" class="tombol" id="btnTambahAnggaran" onclick="toggleFormAnggaran()">
                + Tambah Anggaran
            </button>
        </div>

        {{-- FORM TAMBAH ANGGARAN --}}
        <div class="kartu tumpuk" id="formAnggaran" style="display: {{ $errors->any() ? 'block' : 'none' }};">

            <h2>Tambah Anggaran Sendiri</h2>

            <form method="POST" action="{{ route('anggaran.store') }}" class="tumpuk">
                @csrf

                <div>
                    <label for="custom_name">Nama Anggaran</label>
                    <input id="custom_name" type="text" name="custom_name" value="{{ old('custom_name') }}"
                        placeholder="Contoh: Tabungan Liburan" maxlength="100" required>

                    @error('custom_name')
                        <div class="redup">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="limit_amount">Nominal Anggaran</label>
                    <input id="limit_amount" type="text" inputmode="numeric" data-rupiah name="limit_amount"
                        value="{{ old('limit_amount') }}" placeholder="Contoh: 500.000" required>

                    @error('limit_amount')
                        <div class="redup">{{ $message }}</div>
                    @enderror
                </div>

                <div class="aksi">
                    <button type="submit" class="tombol">
                        Simpan Anggaran
                    </button>

                    <button type="button" class="tombol" onclick="toggleFormAnggaran()">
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

                        {{-- HEADER KARTU --}}
                        <div class="pager">
                            <h2 class="aksi">
                                <span class="titik" style="background:{{ $b->warna }}">
                                </span>

                                {{ $b->nama }}
                            </h2>

                            <span class="lencana {{ $b->kelas }}">
                                {{ $b->status }}
                            </span>
                        </div>

                        {{-- PROGRESS BAR --}}
                        <div class="jalur">
                            <div class="isi"
                                style="
                                width:{{ $b->batas ? min(100, $b->persen) : 0 }}%;
                                background:{{ ['#0B6B53', '#B7791F', '#B42318'][$b->level] }}
                            ">
                            </div>
                        </div>

                        {{-- SISA ANGGARAN --}}
                        <div class="besar" style="font-size:20px">
                            @if (!$b->batas)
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

                        {{-- TOMBOL EDIT ANGGARAN --}}
                        <button type="button" class="tombol"
                            onclick="bukaModalAnggaran('modal-anggaran-{{ $b->id }}')"
                            style="
                            background:#EABF43;
                            color:#493500;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            gap:8px;
                            width:fit-content;
                        ">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                            </svg>

                            Edit Anggaran
                        </button>

                        {{-- POPUP EDIT ANGGARAN --}}
                        <div id="modal-anggaran-{{ $b->id }}" class="modal-anggaran"
                            onclick="tutupModalAnggaran(this)"
                            style="
                            display:none;
                            position:fixed;
                            inset:0;
                            z-index:9999;
                            background:rgba(0,0,0,.60);
                            align-items:center;
                            justify-content:center;
                            padding:20px;
                        ">

                            <div class="kartu tumpuk" onclick="event.stopPropagation()"
                                style="
                                width:100%;
                                max-width:420px;
                                padding:24px;
                                background:#ffffff;
                                color:#17352D;
                                box-shadow:0 15px 50px rgba(0,0,0,.20);
                            ">

                                {{-- HEADER POPUP --}}
                                <div class="pager">

                                    <div>
                                        <h2 style="color:#17352D">
                                            Edit Anggaran
                                        </h2>

                                        <div style="color:#64748b;font-size:13px">
                                            Ubah batas pengeluaranmu.
                                        </div>
                                    </div>

                                    <button type="button"
                                        onclick="tutupModalAnggaran(document.getElementById('modal-anggaran-{{ $b->id }}'))"
                                        style="
                                        border:none;
                                        background:transparent;
                                        font-size:27px;
                                        cursor:pointer;
                                        color:#64748b;
                                    ">
                                        &times;
                                    </button>

                                </div>

                                {{-- NAMA KATEGORI --}}
                                <div>
                                    <label style="color:#17352D">
                                        Nama Anggaran
                                    </label>

                                    <input type="text" value="{{ $b->nama }}" readonly
                                        style="
                                        background:#f1f5f3;
                                        color:#17352D;
                                    ">
                                </div>

                                {{-- FORM UPDATE --}}
                                <form method="POST"
                                    action="{{ !empty($b->custom) ? route('anggaran.updateCustom', $b->id) : route('anggaran.update', $b->id) }}"
                                    class="tumpuk">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label style="color:#17352D">Nama Anggaran</label>
                                        <input type="text" name="custom_name" value="{{ $b->nama }}" maxlength="100" required>
                                    </div>
                                    <div>
                                        <label for="edit-nominal-{{ $b->id }}" style="color:#17352D">
                                            Nominal Anggaran
                                        </label>

                                        <input id="edit-nominal-{{ $b->id }}" type="text" inputmode="numeric"
                                            data-rupiah name="limit_amount" value="{{ $b->batas }}"
                                            placeholder="Contoh: 500.000" required>
                                    </div>

                                    {{-- TOMBOL SIMPAN DAN BATAL --}}
                                    <div class="aksi">

                                        <button type="submit" class="tombol"
                                            style="
                                            display:flex;
                                            align-items:center;
                                            justify-content:center;
                                            gap:7px;
                                            flex:1;
                                            background:#08785C;
                                            color:white;
                                        ">
                                            {{-- SVG SIMPAN --}}
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
                                                <path d="M17 21v-8H7v8" />
                                                <path d="M7 3v5h8" />
                                            </svg>

                                            Simpan
                                        </button>

                                        <button type="button" class="tombol"
                                            onclick="tutupModalAnggaran(document.getElementById('modal-anggaran-{{ $b->custom ? 'c' : 'k' }}{{ $b->id }}'))"
                                            style="
                                            background:#e5e7eb;
                                            color:#374151;
                                        ">
                                            Batal
                                        </button>

                                    </div>

                                </form>

                            </div>
                        </div>

                    </div>

                @empty

                    <div class="kartu">
                        Belum ada anggaran yang tersedia.
                    </div>
                @endforelse

            </div>
        </div>

    </div>

    {{-- JAVASCRIPT --}}
    <script>
        // FORM TAMBAH ANGGARAN
        function toggleFormAnggaran() {
            const form = document.getElementById('formAnggaran');

            if (form.style.display === 'none') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }

        // BUKA POPUP EDIT
        function bukaModalAnggaran(id) {
            const modal = document.getElementById(id);

            if (modal) {
                modal.style.display = 'flex';

                const input = modal.querySelector(
                    'input[name="limit_amount"]'
                );

                if (input) {
                    setTimeout(function() {
                        input.focus();
                    }, 100);
                }
            }
        }

        // TUTUP POPUP EDIT
        function tutupModalAnggaran(modal) {
            if (modal) {
                modal.style.display = 'none';
            }
        }

        // TUTUP POPUP DENGAN ESCAPE
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.modal-anggaran').forEach(function(modal) {
                    modal.style.display = 'none';
                });
            }
        });

        // FORMAT NOMINAL RUPIAH
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('[data-rupiah]').forEach(function(input) {

                function formatRupiah(value) {
                    let angka = value.replace(/\D/g, '');

                    if (!angka) return '';

                    return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                }

                input.value = formatRupiah(input.value);

                input.addEventListener('input', function() {
                    input.value = formatRupiah(input.value);
                });

                // Hapus titik sebelum form dikirim
                input.form.addEventListener('submit', function() {
                    input.value = input.value.replace(/\./g, '');
                });
            });

        });
    </script>

@endsection
