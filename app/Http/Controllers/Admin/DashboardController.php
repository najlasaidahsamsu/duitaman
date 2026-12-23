<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $pengguna = User::where('role', 'pengguna');

        return view('admin.dashboard', [

            // Total pengguna biasa
            'jumlahPengguna' => (clone $pengguna)->count(),

            // Akun aktif
            'akunAktif' => (clone $pengguna)
                ->where('is_active', true)
                ->count(),

            // Akun nonaktif
            'akunNonaktif' => (clone $pengguna)
                ->where('is_active', false)
                ->count(),

            // Total administrator
            'jumlahAdmin' => User::where('role', 'admin')->count(),

            // Pengguna baru bulan ini
            'penggunaBaru' => (clone $pengguna)
                ->whereBetween('created_at', [
                    now()->startOfMonth(),
                    now()->endOfMonth()
                ])
                ->count(),

            // Lima pengguna terbaru
            'penggunaTerbaru' => (clone $pengguna)
                ->latest('created_at')
                ->limit(5)
                ->get()
        ]);
    }
}
