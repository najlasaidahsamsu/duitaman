<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Services\Keuangan;
use Illuminate\Http\Request;

class RingkasanController extends Controller
{
    public function index(Request $request, Keuangan $keuangan)
    {
        $bulan = $this->bulan($request);

        return view('pengguna.ringkasan', $keuangan->ringkasan($request->user(), $bulan) + compact('bulan'));
    }
}
