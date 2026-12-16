<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni = Transaction::whereBetween('date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]);

        return view('admin.dashboard', [
            'jumlahPengguna' => User::where('role', 'pengguna')->count(),
            'jumlahKategori' => Category::count(),
            'jumlahTransaksi' => (clone $bulanIni)->count(),
            'masuk' => (int) (clone $bulanIni)->where('type', 'masuk')->sum('amount'),
            'keluar' => (int) (clone $bulanIni)->where('type', 'keluar')->sum('amount'),
            'terbaru' => Transaction::with(['user', 'category'])->latest('id')->limit(5)->get(),
        ]);
    }
}
