<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Stok') - CV Xentra Mesin Laundry</title>
    
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        xentra: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            300: '#7cc8fb',
                            400: '#36abf6',
                            500: '#0c8ee9',
                            600: '#0070c7',
                            700: '#0159a2',
                            800: '#064c84',
                            900: '#0b3f6f',
                            950: '#072849',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Alpine.js for lightweight UI interactivity -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @stack('styles')
</head>
<body class="h-full text-slate-800 antialiased font-sans flex flex-col md:flex-row overflow-x-hidden bg-slate-100" x-data="{ sidebarOpen: false }">

    @php
        $user = auth()->user();
        $isAdmin = $user && $user->role === 'Admin';
        $isOwner = $user && $user->role === 'Owner';
        
        // Cek stok kritis untuk lonceng notifikasi
        $kritisGlobal = \App\Models\Barang::all()->filter(fn($b) => $b->status_stok === 'Kritis' || $b->status_stok === 'Menipis');
        $criticalCount = $kritisGlobal->count();
    @endphp

    <!-- Mobile Header -->
    <div class="md:hidden flex items-center justify-between bg-slate-900 text-white px-4 py-3 border-b border-slate-800 z-30">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-cyan-500 to-blue-600 flex items-center justify-center font-bold text-white shadow-md">
                X
            </div>
            <div>
                <span class="font-bold text-sm tracking-wide block leading-none">CV XENTRA</span>
                <span class="text-[10px] text-slate-400 leading-none">Mesin Laundry Palembang</span>
            </div>
        </div>
        <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg bg-slate-800 text-slate-300 hover:text-white focus:outline-none">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Backdrop for Mobile Sidebar -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak
         class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 md:hidden transition-opacity"></div>

    <!-- SIDEBAR NAVIGATION -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 flex flex-col transition-transform duration-300 ease-in-out md:static md:translate-x-0 border-r border-slate-800 shadow-xl md:shadow-none flex-shrink-0">
        
        <!-- Brand Header -->
        <div class="px-5 py-5 border-b border-slate-800/80 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 via-blue-600 to-indigo-600 flex items-center justify-center font-black text-white text-lg shadow-lg shadow-blue-500/20 ring-1 ring-white/20">
                    X
                </div>
                <div>
                    <h1 class="font-extrabold text-white text-base tracking-tight leading-none">CV XENTRA</h1>
                    <p class="text-[11px] text-cyan-400 font-medium tracking-wide mt-1">Mesin Laundry Palembang</p>
                </div>
            </div>
            <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Role Badge Indicator -->
        <div class="px-4 py-3 mx-3 my-3 rounded-xl {{ $isAdmin ? 'bg-gradient-to-r from-blue-900/40 to-indigo-900/30 border border-blue-500/30 text-blue-300' : 'bg-gradient-to-r from-purple-900/40 to-slate-800/40 border border-purple-500/30 text-purple-300' }} flex items-center justify-between shadow-inner">
            <div class="flex items-center space-x-2">
                <span class="w-2.5 h-2.5 rounded-full {{ $isAdmin ? 'bg-blue-400 animate-pulse' : 'bg-purple-400 ring-2 ring-purple-400/30' }}"></span>
                <span class="text-xs font-semibold uppercase tracking-wider">
                    {{ $isAdmin ? 'Admin Operasional' : 'Owner / Eksekutif' }}
                </span>
            </div>
            @if($isOwner)
                <span class="text-[10px] bg-purple-500/20 text-purple-300 px-2 py-0.5 rounded-full font-medium">Hanya Lihat</span>
            @endif
        </div>

        <!-- Navigation Links -->
        <div class="flex-1 overflow-y-auto px-3 py-2 space-y-6">
            
            @if($isAdmin)
                <!-- ================= ADMIN MENU ================= -->
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Menu Utama</div>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="layout-dashboard" class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                                <span>Dashboard Admin</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Master Data</div>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('barang.index') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('barang.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="package" class="w-4 h-4 {{ request()->routeIs('barang.*') ? 'text-white' : 'text-slate-400' }}"></i>
                                <span class="flex-1">Master Barang</span>
                                @if($criticalCount > 0)
                                    <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-red-500/20 text-red-300 border border-red-500/30">
                                        {{ $criticalCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('pemasok.index') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('pemasok.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="truck" class="w-4 h-4 {{ request()->routeIs('pemasok.*') ? 'text-white' : 'text-slate-400' }}"></i>
                                <span>Data Pemasok</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('pelanggan.index') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('pelanggan.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="users" class="w-4 h-4 {{ request()->routeIs('pelanggan.*') ? 'text-white' : 'text-slate-400' }}"></i>
                                <span>Data Pelanggan</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Transaksi Mutasi</div>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('stok-masuk.index') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('stok-masuk.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="arrow-down-left" class="w-4 h-4 text-emerald-400"></i>
                                <span>Stok Masuk</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('stok-keluar.index') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('stok-keluar.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="arrow-up-right" class="w-4 h-4 text-amber-400"></i>
                                <span>Stok Keluar</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Audit & Laporan</div>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('riwayat-stok.index') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('riwayat-stok.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="history" class="w-4 h-4 {{ request()->routeIs('riwayat-stok.*') ? 'text-white' : 'text-slate-400' }}"></i>
                                <span>Riwayat Mutasi Stok</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('laporan.persediaan') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('laporan.persediaan*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="file-spreadsheet" class="w-4 h-4 {{ request()->routeIs('laporan.persediaan*') ? 'text-white' : 'text-slate-400' }}"></i>
                                <span>Laporan Persediaan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('users.index') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="user-check" class="w-4 h-4 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-400' }}"></i>
                                <span>Kelola Pengguna</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endif

            @if($isOwner)
                <!-- ================= OWNER MENU ================= -->
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Panel Eksekutif</div>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('owner.dashboard') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('owner.dashboard') ? 'bg-purple-600 text-white shadow-md shadow-purple-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="pie-chart" class="w-4 h-4 text-purple-300"></i>
                                <span>Pemantauan Owner</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('laporan.persediaan') }}" 
                               class="flex items-center space-x-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('laporan.persediaan*') ? 'bg-purple-600 text-white shadow-md shadow-purple-600/30 font-semibold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }}">
                                <i data-lucide="clipboard-list" class="w-4 h-4 text-purple-300"></i>
                                <span>Laporan Persediaan</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="px-3 py-4 rounded-xl bg-slate-800/60 border border-slate-700/60 text-xs text-slate-400 leading-relaxed">
                    <div class="flex items-center space-x-2 text-purple-300 font-semibold mb-1">
                        <i data-lucide="shield-alert" class="w-4 h-4"></i>
                        <span>Akses Eksekutif</span>
                    </div>
                    Sesuai SOP, akun Owner memiliki izin pengawasan dan evaluasi laporan secara read-only tanpa hak manipulasi stok operasional.
                </div>
            @endif

        </div>

        <!-- User Profile & Session Footer -->
        <div class="p-3 border-t border-slate-800 bg-slate-950/40">
            <div class="flex items-center space-x-3 px-2 py-2">
                <div class="w-9 h-9 rounded-full {{ $isAdmin ? 'bg-blue-600 ring-2 ring-blue-400/40' : 'bg-purple-600 ring-2 ring-purple-400/40' }} flex items-center justify-center font-bold text-white text-sm shadow">
                    {{ substr($user->name ?? 'U', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ $user->name ?? 'Pengguna' }}</p>
                    <p class="text-[11px] text-slate-400 truncate">{{ session('active_shift', 'Shift Kerja Aktif') }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar dari sistem" class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-slate-800 transition-colors">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN APP CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        
        <!-- Top App Bar -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-20 shadow-xs px-4 sm:px-8 py-3.5 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <h2 class="text-lg sm:text-xl font-bold text-slate-800 tracking-tight">
                    @yield('header_title', 'Sistem Informasi Manajemen Stok Barang')
                </h2>
                @yield('header_badge')
            </div>

            <div class="flex items-center space-x-3 sm:space-x-4">
                <!-- Shift Pill -->
                <div class="hidden lg:flex items-center space-x-1.5 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-medium text-slate-600">
                    <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>{{ session('active_shift', 'Shift Pagi (08:00 - 17:00 WIB)') }}</span>
                </div>

                <!-- Stock Alert Bell Notification -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="relative p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        @if($criticalCount > 0)
                            <span class="absolute top-1 right-1 w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-white animate-pulse"></span>
                        @endif
                    </button>

                    <div x-show="open" @click.away="open = false" x-cloak
                         class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
                        <div class="px-4 py-2 border-b border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Peringatan Stok</span>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-red-100 text-red-700">
                                {{ $criticalCount }} Perlu Perhatian
                            </span>
                        </div>
                        <div class="max-h-60 overflow-y-auto divide-y divide-slate-50">
                            @forelse($kritisGlobal->take(5) as $kb)
                                <div class="px-4 py-2.5 hover:bg-slate-50 text-xs">
                                    <div class="flex items-center justify-between font-semibold text-slate-800">
                                        <span>{{ $kb->nama_barang }}</span>
                                        <span class="text-[10px] px-1.5 py-0.5 rounded font-bold {{ $kb->status_stok === 'Kritis' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $kb->status_stok }}
                                        </span>
                                    </div>
                                    <div class="text-slate-500 mt-0.5 flex justify-between">
                                        <span>Sisa Stok: <strong>{{ $kb->stok }} {{ $kb->satuan }}</strong></span>
                                        <span class="text-slate-400">Min: {{ $kb->batas_minimum }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="px-4 py-4 text-center text-xs text-slate-400">
                                    Semua stok barang dalam kondisi aman.
                                </div>
                            @endforelse
                        </div>
                        @if($isAdmin)
                            <div class="px-4 py-2 border-t border-slate-100 text-center">
                                <a href="{{ route('barang.index', ['status' => 'Kritis']) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                                    Lihat Semua Barang Kritis &rarr;
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- User Quick Info -->
                <div class="flex items-center space-x-2.5 pl-3 border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full {{ $isAdmin ? 'bg-blue-600' : 'bg-purple-600' }} text-white font-bold text-xs flex items-center justify-center">
                        {{ substr($user->name ?? 'U', 0, 1) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <div class="text-xs font-bold text-slate-800 leading-tight">{{ $user->name ?? 'User' }}</div>
                        <div class="text-[10px] text-slate-500 font-medium">{{ $user->role ?? 'Role' }}</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- FLASH NOTIFICATION ALERTS -->
        <div class="px-4 sm:px-8 pt-4">
            @if(session('success'))
                <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 p-4 flex items-start space-x-3 text-emerald-800 shadow-xs" role="alert">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5"></i>
                    <div class="flex-1 text-sm font-medium">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 flex items-start space-x-3 text-red-800 shadow-xs" role="alert">
                    <i data-lucide="alert-octagon" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"></i>
                    <div class="flex-1 text-sm font-medium">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 rounded-xl bg-blue-50 border border-blue-200 p-4 flex items-start space-x-3 text-blue-800 shadow-xs" role="alert">
                    <i data-lucide="info" class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5"></i>
                    <div class="flex-1 text-sm font-medium">
                        {{ session('info') }}
                    </div>
                </div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-red-800 shadow-xs">
                    <div class="flex items-center space-x-2 font-semibold text-sm mb-1 text-red-700">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                        <span>Mohon periksa data input Anda:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 text-red-600">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- MAIN PAGE CONTENT -->
        <main class="flex-1 px-4 sm:px-8 py-4 sm:py-6">
            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="bg-white border-t border-slate-200 py-3.5 px-4 sm:px-8 text-center sm:flex sm:justify-between sm:items-center text-xs text-slate-400">
            <div>
                &copy; {{ date('Y') }} <strong>CV Xentra Mesin Laundry Palembang</strong> &bull; Sistem Informasi Stok Barang (Laporan KP)
            </div>
            <div class="mt-2 sm:mt-0 font-medium">
                Versi 1.0 &bull; Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
            </div>
        </footer>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>
