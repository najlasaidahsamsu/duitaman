<?php

namespace App\Http\Controllers\Pengguna;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Services\Keuangan;
use App\Support\Rupiah;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request, Keuangan $keuangan)
    {
        $bulan = $this->bulan($request);
        $filter = $request->query('kategori');

        $transaksi = $keuangan->transaksiBulan($request->user(), $bulan)

            ->when($filter, fn($c) => $c->where('category_id', (int) $filter));


        $kategori = Category::orderBy('id')->get();

        // Mengambil anggaran pribadi milik pengguna
        $anggaranPribadi = $request->user()->budgets()
            ->whereNull('category_id')
            ->orderBy('custom_name')
            ->get();
            $namaKhusus = $keuangan->namaKhusus($request->user());
        return view('pengguna.transaksi', compact(
            'namaKhusus',
            'transaksi',
            'kategori',
            'anggaranPribadi',
            'bulan',
            'filter'
        ));
    }


    public function export(Request $request, Keuangan $keuangan)
    {
        $bulan = $this->bulan($request);
        $filter = $request->query('kategori');

        $transaksi = $keuangan->transaksiBulan($request->user(), $bulan)
            ->when($filter, fn($c) => $c->where(
                'category_id',
                (int) $filter
            ));

        $namaFile = 'transaksi-duitaman-' . $bulan->format('Y-m') . '.csv';

        return response()->streamDownload(function () use ($transaksi) {
            $output = fopen('php://output', 'w');

            // Supaya karakter terbaca dengan benar di Excel
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'Tanggal',
                'Jenis Transaksi',
                'Catatan',
                'Kategori / Anggaran',
                'Jumlah (Rp)',
            ], ';');

            foreach ($transaksi as $t) {
                $kategori = $t->category?->name
                    ?? $t->budget?->custom_name
                    ?? 'Anggaran dihapus';

                fputcsv($output, [
                    $t->date->format('d/m/Y'),
                    $t->type === 'masuk' ? 'Pemasukan' : 'Pengeluaran',
                    $t->note ?? '-',
                    $kategori,
                    (int) $t->amount,
                ], ';');
            }

            fclose($output);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }


    public function store(Request $request)
    {
        $request->merge([
            'amount' => Rupiah::bersihkan($request->input('amount')),
        ]);

        $jenis = $request->input('type') === 'masuk'
            ? 'masuk'
            : 'keluar';

        $data = $request->validate([
            'type' => ['required', 'in:masuk,keluar'],
            'amount' => ['required', 'integer', 'min:1', 'max:1000000000000'],
            'target' => ['required_if:type,keluar', 'nullable', 'string'],
            'note' => ['nullable', 'string', 'max:100'],
            'date' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'amount.*' => 'Isi jumlah dengan angka lebih dari 0.',
            'target.*' => 'Pilih kategori atau anggaran yang tersedia.',
            'date.*' => 'Tanggal tidak boleh kosong atau melewati hari ini.',
            'note.max' => 'Catatan paling panjang 100 huruf.',
        ]);

        $kategori = null;
        $budget = null;

        if ($jenis === 'masuk') {
            $kategori = Category::where('type', 'masuk')
                ->where('is_active', true)
                ->orderBy('id')
                ->first();

            if (! $kategori) {
                return back()->withInput()->withErrors([
                    'target' => 'Kategori pemasukan belum tersedia. Hubungi admin.',
                ]);
            }
        } else {
            $target = $data['target'] ?? '';

            if (str_starts_with($target, 'anggaran-')) {
                $budgetId = (int) substr($target, 9);

                $budget = $request->user()->budgets()
                    ->whereNull('category_id')
                    ->find($budgetId);

                if (! $budget) {
                    return back()->withInput()->withErrors([
                        'target' => 'Anggaran pribadi tidak ditemukan.',
                    ]);
                }
            } elseif (str_starts_with($target, 'kategori-')) {
                $categoryId = (int) substr($target, 9);

                $kategori = Category::where('id', $categoryId)
                    ->where('type', 'keluar')
                    ->where('is_active', true)
                    ->first();

                if (! $kategori) {
                    return back()->withInput()->withErrors([
                        'target' => 'Kategori tidak tersedia.',
                    ]);
                }
            } else {
                return back()->withInput()->withErrors([
                    'target' => 'Pilih kategori atau anggaran yang tersedia.',
                ]);
            }
        }

        $request->user()->transactions()->create([
            'category_id' => $kategori?->id,
            'budget_id' => $budget?->id,
            'type' => $jenis,
            'amount' => $data['amount'],
            'note' => ($data['note'] ?? null)
                ?: ($budget?->custom_name ?? $kategori?->name),
            'date' => $data['date'],
        ]);

        $pesan = 'Transaksi ' .
            ($jenis === 'masuk' ? 'pemasukan' : 'pengeluaran') .
            ' ' . Rupiah::format((int) $data['amount']) .
            ' berhasil disimpan.';

        return redirect()
            ->route('transaksi.index')
            ->with('sukses', $pesan);
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        abort_unless(
            $transaction->user_id === $request->user()->id,
            403
        );

        $transaction->delete();

        return back()->with('sukses', 'Transaksi dihapus.');
    }
}
