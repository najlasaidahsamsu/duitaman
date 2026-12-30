<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** Semua hitungan keuangan ada di sini agar halaman pengguna dan admin memakai rumus yang sama. */
class Keuangan
{
    public const STATUS = [
        0 => ['label' => 'Aman', 'kelas' => 'aman'],
        1 => ['label' => 'Hampir habis', 'kelas' => 'hampir'],
        2 => ['label' => 'Lewat batas', 'kelas' => 'lewat'],
    ];

    public static function level(int $terpakai, int $batas): int
    {
        if ($batas <= 0) {
            return 0; // belum ada batas
        }
        if ($terpakai > $batas) {
            return 2;
        }
        $persen = (int) Setting::ambil('warning_percent', '80');

        return $terpakai * 100 >= $batas * $persen ? 1 : 0;
    }

    public function transaksiBulan(User $user, Carbon $bulan)
{
    return $user->transactions()
        ->with(['category', 'budget'])
        ->whereBetween('date', [
            $bulan->copy()->startOfMonth(),
            $bulan->copy()->endOfMonth(),
        ])
        ->orderByDesc('date')
        ->get()->each(function ($t) use ($user) {
    static $nama = [];
    $nama[$user->id] ??= $this->namaKhusus($user);
    if ($t->category && $nama[$user->id]->has($t->category_id)) {
        $t->category->name = $nama[$user->id]->get($t->category_id);
    }
});;
}

    /** Terpakai, batas, dan status tiap kategori pengeluaran. */
    
public function anggaran(User $user, Carbon $bulan): Collection
{
    $transaksi = $this->transaksiBulan($user, $bulan)
        ->where('type', 'keluar');

    // Total pengeluaran berdasarkan kategori bawaan
    $pakai = $transaksi
        ->whereNotNull('category_id')
        ->groupBy('category_id')
        ->map->sum('amount');

    // Total pengeluaran berdasarkan anggaran pribadi
    $pakaiBudget = $transaksi
        ->whereNotNull('budget_id')
        ->groupBy('budget_id')
        ->map->sum('amount');

    $batas = $user->budgets()->pluck('limit_amount', 'category_id');

    // Anggaran berdasarkan kategori bawaan
    $nama = $this->namaKhusus($user);
    $anggaranKategori = Category::where('type', 'keluar')
        ->orderBy('id')
        ->get()
        ->filter(fn ($k) => $k->is_active || $pakai->has($k->id))
        ->map(function ($k) use ($pakai, $batas, $nama) {
            $terpakai = (int) $pakai->get($k->id, 0);
            $limit = (int) $batas->get($k->id, $k->default_limit);
            $level = self::level($terpakai, $limit);

            return (object) [
                'id' => $k->id,
                'nama' => $nama->get($k->id, $k->name),
                'warna' => $k->color,
                'saran' => $k->tip,
                'tetap' => $k->is_fixed,
                'terpakai' => $terpakai,
                'batas' => $limit,
                'sisa' => $limit - $terpakai,
                'persen' => $limit > 0
                    ? (int) round($terpakai / $limit * 100)
                    : 0,
                'level' => $level,
                'status' => self::STATUS[$level]['label'],
                'kelas' => self::STATUS[$level]['kelas'],
                'custom' => false,
            ];
        });

    // Anggaran tambahan yang dibuat sendiri oleh pengguna
    $anggaranPribadi = $user->budgets()
        ->whereNull('category_id')
        ->orderByDesc('id')
        ->get()
        ->map(function ($b) use ($pakaiBudget) {
            $terpakai = (int) $pakaiBudget->get($b->id, 0);
            $limit = (int) $b->limit_amount;
            $level = self::level($terpakai, $limit);

            return (object) [
                'id' => $b->id,
                'nama' => $b->custom_name,
                'warna' => '#3978D4',
                'saran' => null,
                'tetap' => false,
                'terpakai' => $terpakai,
                'batas' => $limit,
                'sisa' => $limit - $terpakai,
                'persen' => $limit > 0
                    ? (int) round($terpakai / $limit * 100)
                    : 0,
                'level' => $level,
                'status' => self::STATUS[$level]['label'],
                'kelas' => self::STATUS[$level]['kelas'],
                'custom' => true,
            ];
        });

    return $anggaranKategori
        ->concat($anggaranPribadi)
        ->values();
}



    public function ringkasan(User $user, Carbon $bulan): array
    {
        $transaksi = $this->transaksiBulan($user, $bulan);
        $anggaran = $this->anggaran($user, $bulan);
        $masuk = (int) $transaksi->where('type', 'masuk')->sum('amount');
        $keluar = (int) $transaksi->where('type', 'keluar')->sum('amount');
        $totalBatas = (int) $anggaran->sum('batas');
        $lewat = $anggaran->where('level', 2)->count();
        $hampir = $anggaran->where('level', 1)->count();
        $skor = max(0, 100 - $lewat * 20 - $hampir * 10);
        $sisaHari = $bulan->daysInMonth - $bulan->day + 1; // termasuk hari ini
        $sisaAnggaran = $totalBatas - $keluar;

        return [
            'masuk' => $masuk, 'keluar' => $keluar, 'saldo' => $masuk - $keluar,
            'sisaAnggaran' => $sisaAnggaran, 'sisaHari' => $sisaHari,
            'perHari' => intdiv(max(0, min($sisaAnggaran, $masuk - $keluar)), $sisaHari),
            'persenAnggaran' => $totalBatas ? (int) round($keluar / $totalBatas * 100) : 0,
            'per100' => $masuk ? (int) round($keluar / $masuk * 100) : 0,
            'lewat' => $lewat, 'hampir' => $hampir, 'skor' => $skor,
            'kataSkor' => $skor >= 80 ? 'Sehat' : ($skor >= 50 ? 'Perlu hati-hati' : 'Bahaya'),
            'warnaSkor' => $skor >= 80 ? '#0B6B53' : ($skor >= 50 ? '#B7791F' : '#B42318'),
            'peringatan' => $anggaran->where('level', '>', 0)->sortByDesc('level')->values(),
            'peringkat' => $anggaran->sortByDesc('terpakai')->values(),
        ];
    }

    public function analisis(User $user, Carbon $bulan): array
    {
        $keluar = $this->transaksiBulan($user, $bulan)->where('type', 'keluar');
        $total = (int) $keluar->sum('amount');
        $perKategori = $this->anggaran($user, $bulan)->where('terpakai', '>', 0)->sortByDesc('terpakai')->values();
        $harian = $keluar->filter(fn ($t) => ! ($t->category?->is_fixed ?? false));

        $hari = collect(range(1, $bulan->day))->map(fn ($d) => (object) [
            'hari' => $d,
            'total' => (int) $harian->filter(fn ($t) => $t->date->day === $d)->sum('amount'),
        ]);
        $puncak = $hari->sortByDesc('total')->first();

        $batasKecil = (int) Setting::ambil('small_expense', '50000');
        $kecil = $harian->where('amount', '<', $batasKecil);
        $bocor = (int) $kecil->sum('amount');
        $proyeksi = (int) round($bocor / $bulan->day * $bulan->daysInMonth, -3);

        return [
            'total' => $total,
            'terbesar' => $perKategori->first(),
            'terbesarFleksibel' => $perKategori->firstWhere('tetap', false),
            'hari' => $hari, 'puncak' => $puncak,
            'batasKecil' => $batasKecil, 'bocor' => $bocor, 'jumlahKecil' => $kecil->count(),
            'proyeksi' => $proyeksi, 'hemat' => (int) round($proyeksi / 2, -3),
        ];
    }
    public function namaKhusus(User $user): Collection
{
    return $user->budgets()
        ->whereNotNull('category_id')
        ->whereNotNull('custom_name')
        ->pluck('custom_name', 'category_id');
}
}
