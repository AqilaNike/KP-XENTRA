<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Stok CV Xentra Mesin Laundry Palembang</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 sm:p-6 bg-slate-950 text-slate-100 relative overflow-hidden">
    
    <!-- Background Glow Effects -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-indigo-600/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10">
        
        <!-- Brand Header Card -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-cyan-500 via-blue-600 to-indigo-600 shadow-xl shadow-blue-500/25 ring-1 ring-white/20 mb-3">
                <span class="text-2xl font-black text-white tracking-wider">X</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-white">CV XENTRA MESIN LAUNDRY</h1>
            <p class="text-xs text-cyan-400 font-semibold tracking-wide uppercase mt-1">Sistem Informasi Manajemen Stok Barang</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Laporan Kerja Praktik (KP) &bull; Kota Palembang</p>
        </div>

        <!-- Main Login Card -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-2xl backdrop-blur-md">
            
            <!-- Alert Messages -->
            @if(session('info'))
                <div class="mb-4 p-3 rounded-xl bg-blue-500/10 border border-blue-500/20 text-xs text-blue-300 flex items-center space-x-2">
                    <i data-lucide="info" class="w-4 h-4 flex-shrink-0"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 rounded-xl bg-red-500/10 border border-red-500/20 text-xs text-red-300 flex items-center space-x-2">
                    <i data-lucide="alert-octagon" class="w-4 h-4 flex-shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-500/10 border border-red-500/20 text-xs text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Regular Login Form -->
            <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email', 'admin@xentra.com') }}" required
                               class="w-full bg-slate-800/80 border border-slate-700 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="nama@xentra.com">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" name="password" value="password" required
                               class="w-full bg-slate-800/80 border border-slate-700 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="••••••••">
                    </div>
                </div>

                <!-- Shift Kerja Operasional -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Shift Operasional
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i data-lucide="clock" class="w-4 h-4"></i>
                        </div>
                        <select name="shift" class="w-full bg-slate-800/80 border border-slate-700 rounded-xl pl-10 pr-8 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all appearance-none">
                            <option value="Shift Pagi (08:00 - 17:00 WIB)">Shift Pagi (08:00 - 17:00 WIB)</option>
                            <option value="Shift Siang (13:00 - 21:00 WIB)">Shift Siang (13:00 - 21:00 WIB)</option>
                            <option value="Shift Lembur / Khusus">Shift Lembur / Khusus</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-500">
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center space-x-2 cursor-pointer text-slate-400 hover:text-slate-200">
                        <input type="checkbox" name="remember" class="rounded bg-slate-800 border-slate-700 text-blue-600 focus:ring-0">
                        <span>Ingat Sesi Masuk</span>
                    </label>
                    <span class="text-slate-500">Verifikasi RBAC</span>
                </div>

                <button type="submit" 
                        class="w-full mt-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-blue-600/30 transition-all flex items-center justify-center space-x-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk ke Sistem</span>
                </button>
            </form>

            <!-- Divider -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-slate-800"></div>
                </div>
                <div class="relative flex justify-center text-xs uppercase">
                    <span class="bg-slate-900 px-3 text-slate-500 font-semibold tracking-wider">Akses Cepat Pengujian (1-Klik)</span>
                </div>
            </div>

            <!-- Quick Demo Login Buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <!-- Admin Demo Button -->
                <form action="{{ route('quick-login') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="Admin">
                    <button type="submit" 
                            class="w-full p-3 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-blue-500/30 text-left transition-all group flex flex-col justify-between h-full">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-bold text-blue-400 flex items-center space-x-1.5">
                                <i data-lucide="shield" class="w-3.5 h-3.5"></i>
                                <span>ADMIN</span>
                            </span>
                            <span class="text-[10px] text-slate-400 group-hover:text-blue-300 font-mono">Budi S.</span>
                        </div>
                        <p class="text-[11px] text-slate-400 line-clamp-1">Operasional & Mutasi</p>
                    </button>
                </form>

                <!-- Owner Demo Button -->
                <form action="{{ route('quick-login') }}" method="POST">
                    @csrf
                    <input type="hidden" name="role" value="Owner">
                    <button type="submit" 
                            class="w-full p-3 rounded-xl bg-slate-800/80 hover:bg-slate-800 border border-purple-500/30 text-left transition-all group flex flex-col justify-between h-full">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-bold text-purple-400 flex items-center space-x-1.5">
                                <i data-lucide="crown" class="w-3.5 h-3.5"></i>
                                <span>OWNER</span>
                            </span>
                            <span class="text-[10px] text-slate-400 group-hover:text-purple-300 font-mono">Bpk Hendra</span>
                        </div>
                        <p class="text-[11px] text-slate-400 line-clamp-1">Pemantauan & Laporan</p>
                    </button>
                </form>
            </div>

            <!-- Security Notice -->
            <div class="mt-5 p-3 rounded-xl bg-slate-950/60 border border-slate-800/80 text-[11px] text-slate-400 flex items-start space-x-2">
                <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-500 flex-shrink-0 mt-0.5"></i>
                <p>
                    Akses dikontrol dengan ketat: Akun Owner tidak dapat mengakses modul penginputan atau mutasi operasional.
                </p>
            </div>

        </div>

        <p class="text-center text-xs text-slate-500 mt-6 font-medium">
            &copy; {{ date('Y') }} CV Xentra Mesin Laundry Palembang. All rights reserved.
        </p>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
</body>
</html>
