@extends('layouts.app')

@section('title', 'Dashboard Admin Operasional')
@section('header_title', 'Dashboard Operasional Stok')

@section('header_badge')
    <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
        Admin Operasional
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Quick Action Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-blue-950 to-indigo-900 rounded-2xl p-5 sm:p-6 text-white shadow-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border border-blue-800/40">
        <div>
            <div class="flex items-center space-x-2 text-cyan-400 text-xs font-bold uppercase tracking-wider mb-1">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
                <span>Sistem Kontrol Gudang &bull; CV Xentra Mesin Laundry</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white">Selamat Datang, {{ auth()->user()->name }}!</h2>
            <p class="text-sm text-slate-300 mt-1 max-w-xl">
                Kelola aliran mutasi stok barang masuk, stok keluar instalasi mesin, serta verifikasi peringatan batas minimum stok secara real-time.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
            <a href="{{ route('stok-masuk.create') }}" 
               class="flex-1 md:flex-none inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm shadow-md shadow-emerald-700/30 transition-all">
                <i data-lucide="arrow-down-left" class="w-4 h-4"></i>
                <span>Input Stok Masuk</span>
            </a>
            <a href="{{ route('stok-keluar.create') }}" 
               class="flex-1 md:flex-none inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-semibold text-sm shadow-md shadow-amber-700/30 transition-all">
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                <span>Input Stok Keluar</span>
            </a>
            <a href="{{ route('barang.create') }}" 
               class="flex-1 md:flex-none inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm shadow-md shadow-blue-700/30 transition-all">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Barang Baru</span>
            </a>
        </div>
    </div>

    <!-- 4 KPI Top Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- Card 1: Total Jenis Barang -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Master Barang</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <i data-lucide="package" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline space-x-2">
                <span class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ number_format($totalJenisBarang) }}</span>
                <span class="text-xs font-semibold text-slate-500">Item Terdaftar</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span class="text-emerald-600 font-semibold flex items-center">
                    <i data-lucide="check" class="w-3.5 h-3.5 mr-0.5"></i> Terindeks
                </span>
                <a href="{{ route('barang.index') }}" class="text-blue-600 hover:underline font-medium">Buka Katalog &rarr;</a>
            </div>
        </div>

        <!-- Card 2: Total Stok Fisik -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Stok Fisik Unit</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                    <i data-lucide="boxes" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline space-x-2">
                <span class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ number_format($totalStokFisik) }}</span>
                <span class="text-xs font-semibold text-slate-500">Unit di Gudang</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Gudang Utama Palembang</span>
                <a href="{{ route('laporan.persediaan') }}" class="text-indigo-600 hover:underline font-medium">Laporan &rarr;</a>
            </div>
        </div>

        <!-- Card 3: Stok Masuk Bulan Ini -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Stok Masuk (Bulan Ini)</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <i data-lucide="arrow-down-left" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline space-x-2">
                <span class="text-3xl font-extrabold text-emerald-600 tracking-tight">+{{ number_format($stokMasukBulanIni) }}</span>
                <span class="text-xs font-semibold text-slate-500">Unit Masuk</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span class="text-slate-500">{{ date('F Y') }}</span>
                <a href="{{ route('stok-masuk.index') }}" class="text-emerald-600 hover:underline font-medium">Lihat Log &rarr;</a>
            </div>
        </div>

        <!-- Card 4: Stok Keluar Bulan Ini -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Stok Keluar (Bulan Ini)</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                    <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline space-x-2">
                <span class="text-3xl font-extrabold text-amber-600 tracking-tight">-{{ number_format($stokKeluarBulanIni) }}</span>
                <span class="text-xs font-semibold text-slate-500">Unit Terkirim</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Distribusi & Proyek</span>
                <a href="{{ route('stok-keluar.index') }}" class="text-amber-600 hover:underline font-medium">Lihat Log &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Peringatan Batas Minimum Stok (Urgent Parts Alert) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-5 border-b border-slate-100 gap-2">
            <div>
                <div class="flex items-center space-x-2 text-red-600">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    <h3 class="text-base font-bold text-slate-800">Peringatan Batas Minimum Stok (Urgent Parts)</h3>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Daftar suku cadang dan mesin laundry dengan sisa stok mendekati atau di bawah batas minimum pengamanan.
                </p>
            </div>
            <a href="{{ route('barang.index', ['status' => 'Kritis']) }}" 
               class="text-xs font-semibold text-blue-600 hover:text-blue-700 inline-flex items-center space-x-1">
                <span>Lihat Semua Peringatan</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        @if($urgentParts->isEmpty())
            <div class="py-10 text-center">
                <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 mx-auto flex items-center justify-center mb-2">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
                <h4 class="text-sm font-semibold text-slate-800">Kondisi Persediaan Aman</h4>
                <p class="text-xs text-slate-500 mt-1">Seluruh suku cadang dan unit mesin berada di atas batas minimum.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($urgentParts as $item)
                    @php
                        $percentage = $item->batas_minimum > 0 ? min(100, round(($item->stok / $item->batas_minimum) * 100)) : 100;
                        $isCritical = $item->status_stok === 'Kritis';
                    @endphp
                    <div class="p-4 rounded-xl border {{ $isCritical ? 'bg-red-50/40 border-red-200' : 'bg-amber-50/40 border-amber-200' }} flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[11px] font-mono font-bold text-slate-500 uppercase">{{ $item->kode_barang }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isCritical ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-amber-100 text-amber-700 border border-amber-200' }}">
                                    {{ $item->status_stok }}
                                </span>
                            </div>
                            <h4 class="font-bold text-sm text-slate-800 line-clamp-1" title="{{ $item->nama_barang }}">{{ $item->nama_barang }}</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $item->kategori }}</p>

                            <!-- Progress Bar -->
                            <div class="mt-4">
                                <div class="flex justify-between text-xs font-semibold mb-1">
                                    <span class="{{ $isCritical ? 'text-red-700' : 'text-amber-700' }}">Sisa: {{ $item->stok }} {{ $item->satuan }}</span>
                                    <span class="text-slate-400">Min: {{ $item->batas_minimum }}</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                    <div class="h-2 rounded-full {{ $isCritical ? 'bg-red-500' : 'bg-amber-500' }}" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-200/60 flex items-center justify-between">
                            <span class="text-[11px] text-slate-500 font-medium">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                            <a href="{{ route('stok-masuk.create', ['kode_barang' => $item->kode_barang]) }}" 
                               class="inline-flex items-center space-x-1 text-xs font-bold px-2.5 py-1 rounded-lg {{ $isCritical ? 'bg-red-600 hover:bg-red-700 text-white' : 'bg-amber-600 hover:bg-amber-700 text-white' }} shadow-xs transition-colors">
                                <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                                <span>Restock</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Aktivitas Mutasi Stok Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-5 py-4 sm:px-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-800">Aktivitas Mutasi Stok Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Catatan audit riwayat transaksi pergudangan secara real-time.</p>
            </div>
            <a href="{{ route('riwayat-stok.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 inline-flex items-center space-x-1">
                <span>Lihat Seluruh Riwayat</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4 sm:px-6">Waktu & Ref</th>
                        <th class="py-3 px-4">Nama Barang</th>
                        <th class="py-3 px-4">Tipe Mutasi</th>
                        <th class="py-3 px-4 text-center">Jumlah</th>
                        <th class="py-3 px-4 text-center">Stok Sebelum &rarr; Sesudah</th>
                        <th class="py-3 px-4">Operator</th>
                        <th class="py-3 px-4 sm:px-6">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($aktivitasTerbaru as $log)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="font-mono text-xs font-semibold text-slate-700">{{ $log->kode_riwayat }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $log->tanggal ? $log->tanggal->format('d/m/Y H:i') : '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-800">{{ $log->barang->nama_barang ?? $log->kode_barang }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $log->kode_barang }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($log->jenis_transaksi === 'Masuk')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        <i data-lucide="arrow-down-left" class="w-3 h-3 mr-1"></i> Masuk
                                    </span>
                                @elseif($log->jenis_transaksi === 'Keluar')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        <i data-lucide="arrow-up-right" class="w-3 h-3 mr-1"></i> Keluar
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        <i data-lucide="refresh-cw" class="w-3 h-3 mr-1"></i> Penyesuaian
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold font-mono {{ $log->jenis_transaksi === 'Masuk' ? 'text-emerald-600' : ($log->jenis_transaksi === 'Keluar' ? 'text-amber-600' : 'text-blue-600') }}">
                                {{ $log->jenis_transaksi === 'Keluar' ? '-' : '+' }}{{ $log->jumlah }}
                            </td>
                            <td class="py-3.5 px-4 text-center text-xs font-mono">
                                <span class="text-slate-400">{{ $log->stok_sebelum }}</span>
                                <span class="text-slate-400 mx-1">&rarr;</span>
                                <span class="font-bold text-slate-800">{{ $log->stok_sesudah }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-medium text-slate-600">
                                {{ $log->user->name ?? 'Admin' }}
                            </td>
                            <td class="py-3.5 px-4 sm:px-6 text-xs text-slate-500 max-w-xs truncate">
                                {{ $log->keterangan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-xs text-slate-400">
                                Belum ada riwayat mutasi stok tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
