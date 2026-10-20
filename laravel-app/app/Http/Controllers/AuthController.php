<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            $shift = $request->input('shift', 'Shift Pagi');
            $request->session()->put('active_shift', $shift);

            if ($user->role === 'Owner') {
                return redirect()->intended(route('owner.dashboard'))
                    ->with('success', 'Selamat datang kembali, Bapak Hendra (Owner CV Xentra).');
            }

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . ' (Admin Operasional).');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan tidak cocok.',
        ])->onlyInput('email');
    }

    public function quickLogin(Request $request)
    {
        $role = $request->input('role', 'Admin');
        $email = $role === 'Owner' ? 'owner@xentra.com' : 'admin@xentra.com';

        if (Auth::attempt(['email' => $email, 'password' => 'password'])) {
            $request->session()->regenerate();
            $request->session()->put('active_shift', 'Shift Pagi (08:00 - 17:00 WIB)');

            if ($role === 'Owner') {
                return redirect()->route('owner.dashboard')
                    ->with('success', 'Masuk berhasil sebagai Bapak Hendra (Owner). Mode Hanya Lihat aktif.');
            }

            return redirect()->route('admin.dashboard')
                ->with('success', 'Masuk berhasil sebagai Budi Santoso (Admin Operasional).');
        }

        return redirect()->route('login')->with('error', 'Gagal melakukan login cepat.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'Sesi operasional berhasil ditutup. Silakan login kembali.');
    }
}
