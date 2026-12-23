<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@duitaman.test'], [
            'name' => 'Admin DuitAman', 'password' => 'password', 'role' => 'admin', 'is_active' => true,
        ]);
        $pengguna = User::updateOrCreate(['email' => 'pengguna@duitaman.test'], [
            'name' => 'Pengguna Contoh', 'password' => 'password', 'role' => 'pengguna', 'is_active' => true,
        ]);

        // nama, jenis, warna, batas bawaan, tagihan rutin, saran
        $daftar = [
            ['Pemasukan', 'masuk', '#0B6B53', 0, false, null],
            ['Makan', 'keluar', '#C2470A', 1500000, false, 'bawa bekal atau masak sendiri.'],
            ['Kopi & jajan', 'keluar', '#8B5A2B', 400000, false, 'seduh kopi sendiri beberapa hari.'],
            ['Belanja online', 'keluar', '#C2255C', 600000, false, 'tunda checkout sampai bulan depan.'],
            ['Transportasi', 'keluar', '#1864AB', 500000, false, null],
            ['Langganan', 'keluar', '#6741D9', 200000, false, 'matikan aplikasi yang jarang dipakai.'],
            ['Tagihan & kos', 'keluar', '#0B7A5C', 2400000, true, null],
            ['Hiburan', 'keluar', '#8F5B00', 300000, false, null],
        ];
        $id = [];
        foreach ($daftar as [$nama, $jenis, $warna, $batas, $tetap, $saran]) {
            $id[$nama] = Category::updateOrCreate(['name' => $nama], [
                'type' => $jenis, 'color' => $warna, 'default_limit' => $batas, 'is_fixed' => $tetap, 'tip' => $saran,
            ])->id;
        }

        foreach (['app_name' => 'DuitAman', 'warning_percent' => '80', 'small_expense' => '50000', 'announcement' => ''] as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        if ($pengguna->transactions()->exists()) {
            return;
        }

        $M = 'Makan'; $K = 'Kopi & jajan'; $B = 'Belanja online'; $T = 'Transportasi';
        $L = 'Langganan'; $G = 'Tagihan & kos'; $H = 'Hiburan'; $IN = 'Pemasukan';
        $contoh = [
            [1,$IN,6500000,'Gaji bulanan'],[1,$G,1500000,'Bayar kos'],[1,$K,28000,'Es kopi susu'],[1,$M,45000,'Makan siang'],
            [2,$M,38000,'Nasi padang'],[2,$K,35000,'Kopi dan roti'],[2,$L,65000,'Netflix'],[2,$T,40000,'Ojek online'],
            [3,$G,285000,'Listrik dan internet'],[3,$B,189000,'Kaos'],[3,$M,52000,'Makan malam'],[3,$K,18000,'Gorengan'],
            [4,$L,55000,'Spotify'],[4,$K,42000,'Boba'],[4,$M,40000,'Makan siang'],
            [5,$M,65000,'Ayam bakar'],[5,$L,45000,'Penyimpanan cloud'],[5,$T,50000,'Ojek online'],
            [6,$H,100000,'Nonton bioskop'],[6,$M,88000,'Makan bareng teman'],[6,$K,28000,'Es kopi susu'],
            [7,$B,245000,'Skincare'],[7,$M,72000,'Pesan antar'],[7,$K,25000,'Camilan'],
            [8,$IN,750000,'Proyek freelance'],[8,$T,100000,'Bensin'],[8,$M,35000,'Sarapan'],[8,$K,38000,'Kopi'],
            [9,$L,25000,'Aplikasi edit foto'],[9,$K,30000,'Martabak'],[9,$M,48000,'Makan siang'],
            [10,$K,45000,'Kopi kafe'],[10,$M,42000,'Makan malam'],[10,$T,36000,'Ojek online'],
            [11,$B,215000,'Sepatu promo'],[11,$M,55000,'Pesan antar'],[11,$K,28000,'Es kopi susu'],
            [12,$M,95000,'Makan akhir pekan'],[12,$K,36000,'Dessert'],[12,$H,65000,'Karaoke'],
            [13,$M,47000,'Sarapan'],[13,$T,22000,'Parkir dan ojek'],
        ];
        foreach ($contoh as [$hari, $kategori, $jumlah, $catatan]) {
            Transaction::create([
                'user_id' => $pengguna->id,
                'category_id' => $id[$kategori],
                'type' => $kategori === $IN ? 'masuk' : 'keluar',
                'amount' => $jumlah,
                'note' => $catatan,
                'date' => now()->setDay(min($hari, now()->day))->toDateString(),
            ]);
        }
    }
}
