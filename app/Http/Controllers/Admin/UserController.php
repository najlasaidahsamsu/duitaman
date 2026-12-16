<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $users = User::when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.pengguna-index', compact('users', 'cari'));
    }

    public function create()
    {
        return view('admin.pengguna-form', ['user' => new User(['role' => 'pengguna', 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        User::create($this->validasi($request, new User));

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Pengguna ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.pengguna-form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user);

        // Admin tidak boleh mengunci dirinya sendiri.
        if ($user->is($request->user())) {
            $data['role'] = 'admin';
            $data['is_active'] = true;
        }

        $user->update($data);

        return redirect()->route('admin.pengguna.index')->with('sukses', 'Data pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['hapus' => 'Akun yang sedang dipakai tidak bisa dihapus.']);
        }
        $user->delete();

        return back()->with('sukses', 'Pengguna beserta datanya dihapus.');
    }

    private function validasi(Request $request, User $user): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => [$user->exists ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,pengguna'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.unique' => 'Email sudah dipakai.',
            'email.*' => 'Isi email yang benar.',
            'password.*' => 'Kata sandi minimal 8 karakter.',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
