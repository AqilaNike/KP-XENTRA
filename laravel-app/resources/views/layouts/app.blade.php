<!DOCTYPE html>
<html lang="id" class="h-full overflow-x-hidden bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Stok') - CV Xentra Mesin Laundry Palembang</title>
    
    <!-- Google Fonts Inter & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        xentra: {
                            red: '#dc2626',
                            'red-dark': '#b91c1c',
                            'red-light': '#fee2e2',
                            sidebar: '#181a1e',
                            'sidebar-hover': '#24272d',
                            'sidebar-border': '#2d3139',
                            bg: '#f8fafc',
                            card: '#ffffff',
                            border: '#e2e8f0',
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
        .overflow-x-auto {
            max-width: 100%;
            overscroll-behavior-x: contain;
            -webkit-overflow-scrolling: touch;
        }
        @media (max-width: 640px) {
            main .overflow-x-auto > table {
                min-width: 680px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="h-full text-slate-800 antialiased font-sans flex flex-col md:flex-row overflow-x-hidden bg-[#f8fafc]" x-data="{ sidebarOpen: false }">

    @php
        $user = auth()->user();
        $isAdmin = $user && $user->role === 'Admin';
        $isOwner = $user && $user->role === 'Owner';
        
        // Cek stok kritis untuk lonceng notifikasi
        $kritisGlobal = \App\Models\Barang::all()->filter(fn($b) => $b->status_stok === 'Kritis' || $b->status_stok === 'Menipis');
        $criticalCount = $kritisGlobal->count();
    @endphp

    <!-- Mobile Header -->
    <div class="md:hidden flex items-center justify-between bg-[#181a1e] text-white px-4 py-3 border-b border-[#2d3139] z-30">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center font-extrabold text-white text-base shadow-md shadow-red-900/40">
                X
            </div>
            <div>
                <span class="font-bold text-sm tracking-wide block leading-none">Xentra Mesin Laundry</span>
                <span class="text-[10px] text-red-400 font-bold tracking-widest leading-none uppercase">PALEMBANG</span>
            </div>
        </div>
        <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg bg-[#24272d] text-slate-300 hover:text-white focus:outline-none">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Backdrop for Mobile Sidebar -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak
         class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm z-40 md:hidden transition-opacity"></div>

    <!-- SIDEBAR NAVIGATION -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-[#181a1e] text-slate-300 flex flex-col transition-transform duration-300 ease-in-out md:static md:translate-x-0 border-r border-[#2d3139] shadow-xl md:shadow-none flex-shrink-0 select-none">
        
        <!-- Brand Header -->
        <div class="p-5 border-b border-[#2d3139] flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center shadow-lg shadow-red-900/40 text-white font-extrabold text-xl tracking-wider ring-2 ring-red-500/20">
                    X
                </div>
                <div>
                    <h1 class="font-bold text-white text-sm leading-tight tracking-wide">
                        Xentra Mesin Laundry
                    </h1>
                    <p class="text-[11px] font-bold tracking-wider text-red-500 uppercase mt-0.5">
                        PALEMBANG
                    </p>
                </div>
            </div>
            <button @click="sidebarOpen = false" class="md:hidden text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Role Badge Indicator -->
        @if($isOwner)
            <div class="px-4 pt-3 pb-1">
                <div class="px-3 py-1.5 rounded-lg border text-[11px] font-semibold flex items-center justify-between bg-amber-950/40 border-amber-800/50 text-amber-300">
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        <span>Owner</span>
                    </div>
                    <span class="bg-amber-900/40 text-amber-200 border border-amber-700/50 text-[9px] font-bold px-1.5 py-0.5 rounded">
                        Hanya Pantau
                    </span>
                </div>
            </div>
        @endif

        <!-- Navigation Links -->
        <div class="flex-1 overflow-y-auto px-4 py-3 space-y-5">
            
            @if($isAdmin)
                <!-- ================= NAVIGASI GUDANG ================= -->
                <div>
                    <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-2 px-3">
                        NAVIGASI GUDANG
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>Dashboard</span>
                        </a>

                        <a href="{{ route('barang.index') }}" 
                           class="w-full flex items-center justify-between border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('barang.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <div class="flex items-center space-x-3">
                                <i data-lucide="boxes" class="w-5 h-5 {{ request()->routeIs('barang.*') ? 'text-white' : 'text-slate-400' }}"></i>
                                <span>Data Barang</span>
                            </div>
                            @if($criticalCount > 0)
                                <span class="px-1.5 py-0.2 text-[10px] font-bold rounded bg-red-500/20 text-red-300 border border-red-500/40">
                                    {{ $criticalCount }}
                                </span>
                            @endif
                        </a>

                        <a href="{{ route('stok-masuk.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('stok-masuk.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="arrow-down-to-line" class="w-5 h-5 text-emerald-400"></i>
                            <span>Stok Masuk</span>
                        </a>

                        <a href="{{ route('stok-keluar.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('stok-keluar.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="arrow-up-from-line" class="w-5 h-5 text-amber-400"></i>
                            <span>Stok Keluar</span>
                        </a>

                        <a href="{{ route('riwayat-stok.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('riwayat-stok.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="history" class="w-5 h-5 {{ request()->routeIs('riwayat-stok.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>Riwayat Stok</span>
                        </a>

                        <a href="{{ route('laporan.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('laporan.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="file-bar-chart" class="w-5 h-5 {{ request()->routeIs('laporan.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>Laporan</span>
                        </a>
                    </div>
                </div>

                <!-- ================= MASTER DATA & SISTEM ================= -->
                <div>
                    <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-2 px-3">
                        MASTER DATA & PENGATURAN
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('pemasok.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('pemasok.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="truck" class="w-5 h-5 {{ request()->routeIs('pemasok.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>Data Pemasok</span>
                        </a>

                        <a href="{{ route('pelanggan.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('pelanggan.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="users" class="w-5 h-5 {{ request()->routeIs('pelanggan.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>Data Pelanggan</span>
                        </a>

                        <a href="{{ route('users.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('users.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="settings" class="w-5 h-5 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>Pengaturan Akun</span>
                        </a>

                        <a href="{{ route('log-aktivitas.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('log-aktivitas.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="activity" class="w-5 h-5 {{ request()->routeIs('log-aktivitas.*') ? 'text-white' : 'text-slate-400' }}"></i>
                            <span>Log Aktivitas</span>
                        </a>
                    </div>
                </div>
            @endif

            @if($isOwner)
                <!-- ================= OTORITAS & SISTEM (OWNER) ================= -->
                <div>
                    <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-2 px-3">
                        OTORITAS & SISTEM
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('owner.dashboard') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('owner.dashboard') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="shield-check" class="w-5 h-5 text-slate-400"></i>
                            <span>Pemantauan Owner</span>
                        </a>

                        <a href="{{ route('laporan.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('laporan.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="file-bar-chart" class="w-5 h-5 text-slate-400"></i>
                            <span>Laporan Persediaan & Stok</span>
                        </a>

                        <a href="{{ route('stok-masuk.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('stok-masuk.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="arrow-down-to-line" class="w-5 h-5 text-slate-400"></i>
                            <span>Laporan Stok Masuk</span>
                        </a>

                        <a href="{{ route('owner.laporan') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('owner.laporan*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="arrow-left-right" class="w-5 h-5 text-slate-400"></i>
                            <span>Laporan Transaksi</span>
                        </a>

                        <a href="{{ route('log-aktivitas.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('log-aktivitas.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="activity" class="w-5 h-5 text-slate-400"></i>
                            <span>Log Aktivitas</span>
                        </a>

                        <a href="{{ route('users.index') }}" 
                           class="w-full flex items-center space-x-3 border-l-2 px-3 py-2.5 rounded-r-xl rounded-l-md font-medium text-sm transition-all {{ request()->routeIs('users.*') ? 'bg-white/[0.06] border-red-500 text-white font-semibold' : 'border-transparent text-slate-400 hover:text-white hover:bg-[#24272d]' }}">
                            <i data-lucide="settings" class="w-5 h-5 text-slate-400"></i>
                            <span>Pengaturan Akun</span>
                        </a>
                    </div>
                </div>

                <div class="px-3 py-3 rounded-xl bg-[#202226]/70 border border-[#343840] text-xs text-slate-500 leading-relaxed">
                    <div class="flex items-center space-x-2 text-slate-300 font-semibold mb-1">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-slate-400"></i>
                        <span>Akses Terkunci</span>
                    </div>
                    Akun Owner hanya dapat mengakses menu Pemantauan Owner dan Laporan. Hak akses operasional dimatikan.
                </div>
            @endif

        </div>

        <!-- User Profile & Session Footer -->
        <div class="p-3 border-t border-[#2d3139] bg-[#141518]">
            <div class="flex items-center space-x-3 px-2 py-2">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-600 to-red-800 ring-2 ring-red-500/30 flex items-center justify-center font-bold text-white text-sm shadow">
                    {{ substr($user->name ?? 'U', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ $user->name ?? 'Pengguna' }}</p>
                    <p class="text-[11px] text-slate-400 truncate">{{ $user->role ?? 'User' }}</p>
                </div>
                <div class="flex items-center space-x-1">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar dari sistem" class="p-2 rounded-lg text-slate-400 hover:text-red-400 hover:bg-[#24272d] transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN APP CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        
        <!-- Top App Bar -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-20 shadow-xs px-3 sm:px-8 py-3.5 flex flex-wrap items-center justify-between gap-y-2">
            <div class="flex min-w-0 flex-1 items-center space-x-2 sm:space-x-3">
                <h2 class="min-w-0 text-base sm:text-xl font-bold text-slate-900 tracking-tight leading-snug">
                    @yield('header_title', 'Sistem Informasi Manajemen Stok Barang')
                </h2>
                @yield('header_badge')
            </div>

            <div class="ml-auto flex shrink-0 items-center space-x-2 sm:space-x-4">
                @if(!$isOwner)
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
                                {{ $criticalCount }} Perlu Restock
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
                                <a href="{{ route('barang.index', ['status' => 'Kritis']) }}" class="text-xs font-semibold text-red-600 hover:text-red-700">
                                    Lihat Semua Barang Kritis &rarr;
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- User Quick Info -->
                <div class="flex items-center space-x-2.5 pl-3 border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-red-600 text-white font-bold text-xs flex items-center justify-center shadow-xs">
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
        <div class="px-3 sm:px-8 pt-4">
            @if(session('success'))
                <div class="mb-4 rounded-xl bg-slate-100 border border-slate-200 p-4 flex items-start space-x-3 text-slate-800 shadow-xs" role="alert">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-slate-600 flex-shrink-0 mt-0.5"></i>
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
        <main class="flex-1 min-w-0 px-3 sm:px-8 py-4 sm:py-6">
            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="bg-white border-t border-slate-200 py-3.5 px-3 sm:px-8 text-center sm:flex sm:justify-between sm:items-center text-xs text-slate-400">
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
