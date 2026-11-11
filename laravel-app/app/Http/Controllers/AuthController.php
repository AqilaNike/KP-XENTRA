<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->role === 'Owner'
                ? redirect()->route('owner.dashboard')
                : redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ], [
            'username.required' => 'Username / ID Pengguna wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim($request->input('username'));
        $password = $request->input('password');
        $remember = $request->has('remember');

        // Check if input is email or username
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$fieldType => $loginInput, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            LogAktivitas::catat('Autentikasi', 'Login', 'Pengguna berhasil login.');

            $shift = $request->input('shift', 'Shift Pagi (08:00 - 17:00 WIB)');
            $request->session()->put('active_shift', $shift);

            if ($user->role === 'Owner') {
                return redirect()->intended(route('owner.dashboard'))
                    ->with('success', 'Selamat datang kembali, Bapak Hendra (Owner CV Xentra).');
            }

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . ' (Admin Operasional).');
        }

        // Secondary fallback: if fieldType was username, try checking email if username didn't match and vice versa
        $altFieldType = $fieldType === 'username' ? 'email' : 'username';
        if (Auth::attempt([$altFieldType => $loginInput, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            LogAktivitas::catat('Autentikasi', 'Login', 'Pengguna berhasil login.');

            $shift = $request->input('shift', 'Shift Pagi (08:00 - 17:00 WIB)');
            $request->session()->put('active_shift', $shift);

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . ' (Admin Operasional).');
        }

        return back()->withErrors([
            'username' => 'Username / kata sandi yang Anda masukkan tidak cocok.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        LogAktivitas::catat('Autentikasi', 'Logout', 'Pengguna berhasil logout.');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Sesi operasional berhasil ditutup. Silakan login kembali.');
    }
}
