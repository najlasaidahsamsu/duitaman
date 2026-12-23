<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Services\Keuangan;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index(Request $request, Keuangan $keuangan)
    {
        // Contoh "struk": tiga kategori yang sering dianggap sepele.
        $struk = $keuangan->anggaran($request->user(), now())
            ->whereIn('nama', ['Kopi & jajan', 'Langganan', 'Belanja online']);

        return view('pengguna.beranda', compact('struk'));
    }
}
