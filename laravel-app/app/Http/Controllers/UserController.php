<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        // Hanya bisa mengatur akun kita sendiri
        $user = auth()->user();
        return view('users.index', compact('user'));
    }

    public function update(Request $request, $id = null)
    {
        // Hanya bisa mengatur akun kita sendiri
        $user = auth()->user();

        $request->validate([
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'name' => 'nullable|string|max:255',
            'password' => 'nullable|min:6|confirmed',
            'current_password' => 'nullable|required_with:password|current_password',
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
            'current_password.required_with' => 'Kata sandi lama wajib diisi untuk mengganti kata sandi.',
            'current_password.current_password' => 'Kata sandi lama tidak sesuai.',
        ]);

        $user->username = trim($request->username);

        if ($request->filled('name')) {
            $user->name = trim($request->name);
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        LogAktivitas::catat(
            'Pengaturan Akun',
            'Update Profil',
            "Pengguna {$user->name} ({$user->role}) memperbarui profil akun / kata sandi pribadinya."
        );

        return redirect()->route('users.index')->with('success', 'Pengaturan akun Anda berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        return redirect()->route('users.index');
    }

    public function destroy($id)
    {
        return redirect()->route('users.index');
    }
}
