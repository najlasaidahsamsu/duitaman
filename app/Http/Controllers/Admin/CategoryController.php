<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Rupiah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $kategori = Category::withCount('transactions')->orderBy('id')->get();

        return view('admin.kategori-index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori-form', [
            'category' => new Category(['type' => 'keluar', 'color' => '#0B6B53', 'default_limit' => 0, 'is_active' => true]),
        ]);
    }

    public function store(Request $request)
    {
        Category::create($this->validasi($request, new Category));

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.kategori-form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validasi($request, $category);

        // Jenis tidak boleh berubah kalau sudah dipakai, supaya riwayat tetap konsisten.
        if ($category->transactions()->exists()) {
            $data['type'] = $category->type;
        }
        $category->update($data);

        return redirect()->route('admin.kategori.index')->with('sukses', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->transactions()->exists()) {
            return back()->withErrors(['hapus' => 'Kategori sudah dipakai transaksi. Nonaktifkan saja lewat tombol Ubah.']);
        }
        $category->delete();

        return back()->with('sukses', 'Kategori dihapus.');
    }

    private function validasi(Request $request, Category $category): array
    {
        $request->merge(['default_limit' => Rupiah::bersihkan($request->input('default_limit') ?: 0)]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('categories')->ignore($category->id)],
            'type' => ['required', 'in:masuk,keluar'],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'tip' => ['nullable', 'string', 'max:150'],
            'default_limit' => ['required', 'integer', 'min:0'],
        ], [
            'name.unique' => 'Nama kategori sudah ada.',
            'name.*' => 'Nama kategori wajib diisi, maksimal 50 huruf.',
            'default_limit.*' => 'Batas bawaan harus angka 0 atau lebih.',
        ]);

        $data['is_fixed'] = $request->boolean('is_fixed');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
