<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    /**
     * Daftar semua akun admin
     */
    public function index()
    {
        $admins = User::where('is_admin', true)->latest()->get();
        return view('admin.users.index', compact('admins'));
    }

    /**
     * Form tambah admin baru
     */
    public function create()
    {
        return view('admin.users.form');
    }

    /**
     * Simpan admin baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'is_admin' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun admin berhasil ditambahkan.');
    }

    /**
     * Form edit akun admin
     */
    public function edit(User $user)
    {
        abort_if(!$user->is_admin, 404);

        return view('admin.users.form', compact('user'));
    }

    /**
     * Update akun admin
     */
    public function update(Request $request, User $user)
    {
        abort_if(!$user->is_admin, 404);

        $rules = [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ];

        // Password opsional saat edit
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::min(8)];
        }

        $data = $request->validate($rules);

        $user->name  = $data['name'];
        $user->email = $data['email'];

        if ($request->filled('password')) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun admin berhasil diperbarui.');
    }

    /**
     * Hapus akun admin
     */
    public function destroy(User $user)
    {
        abort_if(!$user->is_admin, 404);

        // Jangan hapus diri sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        // Pastikan minimal ada 1 admin tersisa
        $adminCount = User::where('is_admin', true)->count();
        if ($adminCount <= 1) {
            return back()->with('error', 'Tidak dapat menghapus admin terakhir.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun admin berhasil dihapus.');
    }
}
