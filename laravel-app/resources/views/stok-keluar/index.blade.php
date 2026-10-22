@extends('layouts.app')

@section('title', 'Riwayat Stok Keluar')
@section('header_title', 'Pengeluaran Stok Barang (Outbound)')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
        Outbound Distribusi
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Unit Terdistribusi (Bulan Ini)</span>
            <span class="text-3xl font-extrabold text-amber-600 mt-1 block">-{{ number_format($totalKeluarBulanIni) }} Unit</span>
            <span class="text-xs text-slate-400 mt-1 block">Periode {{ date('F Y') }}</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Faktur Pengeluaran / Surat Jalan</span>
            <span class="text-3xl font-extrabold text-slate-800 mt-1 block">{{ $totalFakturBulanIni }} Transaksi</span>
            <span class="text-xs text-slate-400 mt-1 block">Terkirim ke Mitra & Pelanggan</span>
        </div>
        <div class="bg-gradient-to-tr from-amber-600 to-orange-700 rounded-2xl p-5 text-white shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-amber-200 uppercase tracking-wider block">Pencatatan Keluar</span>
                <span class="text-lg font-bold text-white mt-1 block">Kirim / Pasang Mesin?</span>
                <p class="text-xs text-amber-100 mt-0.5">Validasi kecukupan stok otomatis</p>
            </div>
            <a href="{{ route('stok-keluar.create') }}" class="px-4 py-2 bg-white text-amber-700 font-bold text-xs rounded-xl hover:bg-amber-50 shadow transition-all">
                Input Keluar
            </a>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            
            <form action="{{ route('stok-keluar.index') }}" method="GET" class="flex-1 grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="sm:col-span-2 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" 
                           placeholder="Cari No. Surat Jalan / Pelanggan / Barang..."
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition-all">
                </div>

                <div>
                    <input type="date" name="start_date" value="{{ $startDate }}" 
                           placeholder="Dari Tanggal"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white">
                </div>

                <div class="flex space-x-2">
                    <input type="date" name="end_date" value="{{ $endDate }}" 
                           placeholder="Sampai Tanggal"
                           class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white">
                    <button type="submit" class="px-3 py-2 bg-amber-600 hover:bg-amber-500 text-white rounded-xl text-xs font-semibold">
                        Filter
                    </button>
                    @if($search || $startDate || $endDate)
                        <a href="{{ route('stok-keluar.index') }}" title="Reset" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </form>

            <a href="{{ route('stok-keluar.create') }}" 
               class="inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-semibold text-xs sm:text-sm shadow-md shadow-amber-600/30 transition-all flex-shrink-0">
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                <span>Input Stok Keluar Baru</span>
            </a>
        </div>
    </div>

    <!-- Table of Outbound Transactions -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2">No. Transaksi</th>
                        <th class="border border-gray-300 px-4 py-2">Tanggal Keluar</th>
                        <th class="border border-gray-300 px-4 py-2">Pelanggan / Mitra</th>
                        <th class="border border-gray-300 px-4 py-2">Item & Rincian</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Total Unit</th>
                        <th class="border border-gray-300 px-4 py-2">Admin</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transaksi as $item)
                        @php
                            $totalQty = $item->details->sum('jumlah');
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="border border-gray-300 px-4 py-2 font-mono font-bold text-xs text-amber-700">
                                {{ $item->kode_keluar }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs font-medium text-slate-700">
                                {{ $item->tanggal_keluar ? $item->tanggal_keluar->format('d/m/Y') : '-' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="font-bold text-slate-800 text-xs">{{ $item->pelanggan->nama_pelanggan ?? $item->kode_pelanggan }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $item->kode_pelanggan }}</div>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="space-y-1">
                                    @foreach($item->details as $d)
                                        <div class="text-xs text-slate-700">
                                            &bull; <strong>{{ $d->barang->nama_barang ?? $d->kode_barang }}</strong> 
                                            <span class="text-slate-400 font-mono">({{ $d->jumlah }} {{ $d->barang->satuan ?? 'Unit' }})</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-extrabold bg-amber-100 text-amber-800 font-mono">
                                    -{{ $totalQty }} Unit
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs text-slate-600">
                                {{ $item->user->name ?? 'Admin' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <a href="{{ route('stok-keluar.show', $item->kode_keluar) }}" 
                                   class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-amber-100 text-slate-600 hover:text-amber-700 text-xs font-semibold transition-colors">
                                    <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                    <span>Faktur</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                Belum ada data pengeluaran stok yang tercatat.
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
