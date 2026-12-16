<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $this->bulan($request);
        $semua = Transaction::with(['user', 'category'])
            ->whereBetween('date', [$bulan->copy()->startOfMonth()->toDateString(), $bulan->copy()->endOfMonth()->toDateString()])
            ->get();
        $keluar = $semua->where('type', 'keluar');

        return view('admin.laporan', [
            'bulan' => $bulan,
            'masuk' => (int) $semua->where('type', 'masuk')->sum('amount'),
            'keluar' => (int) $keluar->sum('amount'),
            'perKategori' => $keluar->groupBy(fn ($t) => $t->category->name)->map->sum('amount')->sortDesc(),
            'perPengguna' => $semua->groupBy('user_id')->map(fn ($g) => (object) [
                'nama' => $g->first()->user->name,
                'masuk' => (int) $g->where('type', 'masuk')->sum('amount'),
                'keluar' => (int) $g->where('type', 'keluar')->sum('amount'),
                'jumlah' => $g->count(),
            ])->sortBy('nama')->values(),
        ]);
    }
}
