<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Tampilkan daftar user (Khusus Admin)
     */
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Simpan user baru ke database (Khusus Admin)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'alpha_num', 'max:50', 'unique:users,username'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', Password::min(8)],
            'role' => ['required', Rule::in(['admin', 'guru', 'staf', 'siswa'])],
        ]);

        User::create([
            'username' => $validated['username'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Memperbarui data user (Khusus Admin)
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'alpha_num', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', Password::min(8)],
            'role' => ['required', Rule::in(['admin', 'guru', 'staf', 'siswa'])],
        ]);

        $userData = [
            'username' => $validated['username'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'role' => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);

        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Menghapus user (Khusus Admin)
     */
    public function destroy(User $user)
    {
        // Mencegah admin menghapus dirinya sendiri
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
