<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Keuangan;
use Illuminate\Http\Request;

class MonitorController extends Controller
{
    public function transaksi(Request $request)
    {
        $bulan = $this->bulan($request);
        $userId = $request->query('user');
        $query = Transaction::with(['user', 'category'])
            ->whereBetween('date', [$bulan->copy()->startOfMonth()->toDateString(), $bulan->copy()->endOfMonth()->toDateString()])
            ->when($userId, fn ($q) => $q->where('user_id', $userId));

        return view('admin.transaksi', [
            'transaksi' => $query->orderByDesc('date')->orderByDesc('id')->paginate(15)->withQueryString(),
            'users' => User::where('role', 'pengguna')->orderBy('name')->get(),
            'userId' => $userId,
            'bulan' => $bulan,
        ]);
    }

    public function anggaran(Request $request, Keuangan $keuangan)
    {
        $bulan = $this->bulan($request);
        $data = User::where('role', 'pengguna')->orderBy('name')->get()
            ->map(fn ($u) => (object) ['user' => $u, 'anggaran' => $keuangan->anggaran($u, $bulan)]);

        return view('admin.anggaran', compact('data', 'bulan'));
    }
}
