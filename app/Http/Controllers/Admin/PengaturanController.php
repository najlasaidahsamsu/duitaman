<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Rupiah;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function edit()
    {
        return view('admin.pengaturan', [
            'app_name' => Setting::ambil('app_name', 'DuitAman'),
            'warning_percent' => Setting::ambil('warning_percent', '80'),
            'small_expense' => Setting::ambil('small_expense', '50000'),
            'announcement' => Setting::ambil('announcement'),
        ]);
    }

    public function update(Request $request)
    {
        $request->merge(['small_expense' => Rupiah::bersihkan($request->input('small_expense'))]);

        $data = $request->validate([
            'app_name' => ['required', 'string', 'max:50'],
            'warning_percent' => ['required', 'integer', 'between:50,100'],
            'small_expense' => ['required', 'integer', 'min:1000'],
            'announcement' => ['nullable', 'string', 'max:200'],
        ], [
            'app_name.*' => 'Nama aplikasi wajib diisi.',
            'warning_percent.*' => 'Ambang peringatan antara 50 sampai 100.',
            'small_expense.*' => 'Batas pengeluaran kecil minimal 1000.',
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value ?? '']);
        }

        return back()->with('sukses', 'Pengaturan disimpan.');
    }
}
