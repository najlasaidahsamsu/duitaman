<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Services\Keuangan;
use Illuminate\Http\Request;

class AnalisisController extends Controller
{
    public function index(Request $request, Keuangan $keuangan)
    {
        $bulan = $this->bulan($request);
        $data = $keuangan->analisis($request->user(), $bulan);
        $data['peringatan'] = $keuangan->ringkasan($request->user(), $bulan)['peringatan'];

        return view('pengguna.analisis', $data + compact('bulan'));
    }
}
