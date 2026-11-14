<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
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

    public function showResetPassword()
    {
        return view('auth.reset-password');
    }

    public function processResetPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:4|confirmed',
        ], [
            'username.required' => 'Username / ID Pengguna / Email wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 4 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok. Harap periksa kembali.',
        ]);

        $loginInput = trim($request->input('username'));

        $user = User::where('username', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        if (!$user) {
            return back()->withErrors([
                'username' => 'Pengguna dengan Username / Email [' . $loginInput . '] tidak ditemukan dalam sistem.',
            ])->withInput();
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        LogAktivitas::catat('Autentikasi', 'Reset Password', 'Kata sandi pengguna [' . ($user->username ?? $user->name) . '] berhasil diatur ulang.');

        return redirect()->route('login')->with('success', 'Kata sandi untuk pengguna [' . ($user->username ?? $user->name) . '] berhasil direset! Silakan masuk menggunakan kata sandi baru.');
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
