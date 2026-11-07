@extends('layouts.app')

@section('title', 'Riwayat Stok Masuk')
@section('header_title', 'Penerimaan Stok Masuk (Inbound)')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
        Inbound Logistik
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Tab Navigasi Laporan (Deretan Tab Teks Horizontal) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-2 shadow-xs">
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            <!-- Tab 1: Ringkasan Stok Terkini -->
            <a href="{{ route('laporan.persediaan') }}" 
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all flex items-center space-x-1.5">
                <i data-lucide="layers" class="w-4 h-4"></i>
                <span>Ringkasan Stok Terkini</span>
            </a>

            <!-- Tab 2: History Pengeluaran per Bulan -->
            <a href="{{ route('laporan.index') }}" 
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all flex items-center space-x-1.5">
                <i data-lucide="history" class="w-4 h-4"></i>
                <span>History Pengeluaran per Bulan</span>
            </a>

            <!-- Tab 3: Laporan Stok Masuk (Aktif) -->
            <a href="{{ route('stok-masuk.index') }}" 
               class="bg-[#DC2626] text-[#FFFFFF] rounded-full px-5 py-2 font-bold text-xs sm:text-sm shadow-sm transition-all flex items-center space-x-1.5">
                <i data-lucide="arrow-down-to-line" class="w-4 h-4"></i>
                <span>Laporan Stok Masuk</span>
            </a>

            <!-- Tab 4: Laporan Stok Menipis -->
            <a href="{{ route('laporan.persediaan', ['status' => 'Menipis']) }}" 
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all flex items-center space-x-1.5">
                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                <span>Laporan Stok Menipis</span>
            </a>
        </div>
    </div>

    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Unit Masuk (Bulan Ini)</span>
            <span class="text-3xl font-extrabold text-emerald-600 mt-1 block">+{{ number_format($totalMasukBulanIni) }} Unit</span>
            <span class="text-xs text-slate-400 mt-1 block">Periode {{ date('F Y') }}</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Transaksi Penerimaan</span>
            <span class="text-3xl font-extrabold text-slate-800 mt-1 block">{{ $totalTransaksiBulanIni }} Faktur Masuk</span>
            <span class="text-xs text-slate-400 mt-1 block">Dari Pemasok Resmi</span>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            
            <form action="{{ route('stok-masuk.index') }}" method="GET" class="flex-1 grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="sm:col-span-2 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" 
                           placeholder="Cari No. Faktur / Pemasok / Barang..."
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white transition-all">
                </div>

                <div>
                    <input type="date" name="start_date" value="{{ $startDate }}" 
                           placeholder="Dari Tanggal"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white">
                </div>

                <div class="flex space-x-2">
                    <input type="date" name="end_date" value="{{ $endDate }}" 
                           placeholder="Sampai Tanggal"
                           class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white">
                    <button type="submit" class="px-3 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-semibold" title="Filter">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                    </button>
                    @if($search || $startDate || $endDate)
                        <a href="{{ route('stok-masuk.index') }}" title="Reset" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </form>

            @if(auth()->user()->role === 'Admin')
                <a href="{{ route('stok-masuk.create') }}" 
                   class="inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs sm:text-sm shadow-md shadow-emerald-600/30 transition-all flex-shrink-0">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                    <span>Input Stok Masuk Baru</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Table of Inbound Transactions -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2">No. Transaksi</th>
                        <th class="border border-gray-300 px-4 py-2">Tanggal Masuk</th>
                        <th class="border border-gray-300 px-4 py-2">Pemasok</th>
                        <th class="border border-gray-300 px-4 py-2">Barang / Komponen</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Jumlah Masuk</th>
                        <th class="border border-gray-300 px-4 py-2">Admin</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transaksi as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="border border-gray-300 px-4 py-2 font-mono font-bold text-xs text-emerald-700">
                                {{ $item->kode_masuk }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs font-medium text-slate-700">
                                {{ $item->tanggal_masuk ? $item->tanggal_masuk->format('d/m/Y') : '-' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="font-bold text-slate-800 text-xs">{{ $item->pemasok->nama_pemasok ?? $item->kode_pemasok }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $item->kode_pemasok }}</div>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="font-bold text-slate-800">{{ $item->barang->nama_barang ?? $item->kode_barang }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $item->kode_barang }} &bull; {{ $item->barang->satuan ?? 'Unit' }}</div>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-800 font-mono">
                                    +{{ $item->jumlah }} {{ $item->barang->satuan ?? 'Unit' }}
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs text-slate-600">
                                {{ $item->user->name ?? 'Admin' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <a href="{{ route('stok-masuk.show', $item->kode_masuk) }}" 
                                   class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-100 text-slate-600 hover:text-emerald-700 text-xs font-semibold transition-colors">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                    <span>Bukti</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                Belum ada data transaksi stok masuk yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transaksi->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
