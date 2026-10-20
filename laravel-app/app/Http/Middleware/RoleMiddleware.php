<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles)) {
            if ($user->role === 'Owner') {
                return redirect()->route('owner.dashboard')->with('error', 'Akses Terkunci: Akun Owner hanya memiliki izin akses pada menu Pemantauan Eksekutif dan Laporan.');
            }

            return redirect()->route('admin.dashboard')->with('error', 'Akses Ditolak: Halaman ini hanya dapat diakses oleh: ' . implode(', ', $roles) . '.');
        }

        return $next($request);
    }
}
