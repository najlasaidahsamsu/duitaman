<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Category;
use App\Services\Keuangan;
use App\Support\Rupiah;
use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    public function index(Request $request, Keuangan $keuangan)
    {
        $anggaran = $keuangan->anggaran($request->user(), now());

        return view('pengguna.anggaran', compact('anggaran'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'limit_amount' => Rupiah::bersihkan(
                $request->input('limit_amount')
            ),
        ]);

        $data = $request->validate([
            'custom_name' => ['required', 'string', 'max:100'],
            'limit_amount' => [
                'required',
                'integer',
                'min:1',
                'max:1000000000000',
            ],
        ]);

        $request->user()->budgets()->create([
            'category_id' => null,
            'custom_name' => $data['custom_name'],
            'limit_amount' => $data['limit_amount'],
        ]);

        return redirect()
            ->route('anggaran.index')
            ->with('sukses', 'Anggaran baru berhasil ditambahkan.');
    }

    
public function updateCustom(Request $request, Budget $budget)
{
    // Pastikan anggaran milik pengguna yang sedang login
    abort_unless(
        $budget->user_id === $request->user()->id,
        404
    );

    // Pastikan ini anggaran buatan sendiri
    abort_unless($budget->category_id === null, 404);

    $request->merge([
        'limit_amount' => Rupiah::bersihkan(
            $request->input('limit_amount')
        ),
    ]);

    $data = $request->validate([
        'limit_amount' => [
            'required',
            'integer',
            'min:1',
            'max:1000000000000',
        ],
    ]);

    $budget->update([
        'limit_amount' => $data['limit_amount'],
    ]);

    return redirect()
        ->route('anggaran.index')
        ->with('sukses', 'Nominal anggaran berhasil diperbarui.');
}


public function destroyCategory(Request $request, Category $category)
{
    abort_unless($category->type === 'keluar', 404);

    // Hapus batas anggaran kategori milik pengguna
    $request->user()->budgets()
        ->where('category_id', $category->id)
        ->delete();

    return redirect()
        ->route('anggaran.index')
        ->with('sukses', "Anggaran {$category->name} berhasil dihapus.");
}

    
public function destroy(Request $request, Budget $budget)
{
    // Pastikan anggaran milik pengguna yang sedang login
    abort_unless(
        $budget->user_id === $request->user()->id,
        404
    );

    // Hapus anggaran
    $budget->delete();

    return redirect()
        ->route('anggaran.index')
        ->with('sukses', 'Anggaran berhasil dihapus.');
}
}
