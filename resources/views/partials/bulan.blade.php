<form method="GET" class="aksi tanpa-cetak">
    <input type="month" name="bulan" aria-label="Pilih bulan" value="{{ $bulan->format('Y-m') }}" max="{{ now()->format('Y-m') }}">
    <button type="submit" class="tombol garis">Tampilkan</button>
</form>
