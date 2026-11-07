@extends('layouts.app')

@section('title', request('status') === 'Menipis' ? 'Laporan Barang Mendekati Batas Minimum' : 'Laporan Persediaan dan Valuasi Stok')
@section('header_title', request('status') === 'Menipis' ? 'Laporan Barang Mendekati Batas Minimum' : 'Laporan Persediaan dan Valuasi Stok')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
        {{ $isOwner ? 'Mode Eksekutif (Hanya Lihat)' : 'Audit Persediaan' }}
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Tab Navigasi Laporan (Deretan Tab Teks Horizontal) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-2 shadow-xs">
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            <!-- Tab 1: Ringkasan Stok Terkini -->
            @if(request('status') !== 'Menipis')
                <a href="{{ route('laporan.persediaan') }}" 
                   class="bg-slate-800 text-white rounded-full px-5 py-2 font-bold text-xs sm:text-sm shadow-sm transition-all flex items-center space-x-1.5">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                    <span>Ringkasan Stok Terkini</span>
                </a>
            @else
                <a href="{{ route('laporan.persediaan') }}" 
                   class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all flex items-center space-x-1.5">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                    <span>Ringkasan Stok Terkini</span>
                </a>
            @endif

            <!-- Tab 2: History Pengeluaran per Bulan -->
            <a href="{{ route('laporan.pengeluaran') }}"
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all flex items-center space-x-1.5">
                <i data-lucide="history" class="w-4 h-4"></i>
                <span>History Pengeluaran per Bulan</span>
            </a>

            <!-- Tab 3: Laporan Stok Masuk -->
            <a href="{{ route('stok-masuk.index') }}" 
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all flex items-center space-x-1.5">
                <i data-lucide="arrow-down-to-line" class="w-4 h-4"></i>
                <span>Laporan Stok Masuk</span>
            </a>

            <!-- Tab 4: Laporan Stok Menipis -->
            @if(request('status') === 'Menipis')
                <a href="{{ route('laporan.persediaan', ['status' => 'Menipis']) }}" 
                   class="bg-slate-800 text-white rounded-full px-5 py-2 font-bold text-xs sm:text-sm shadow-sm transition-all flex items-center space-x-1.5">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    <span>Laporan Stok Menipis</span>
                </a>
            @else
                <a href="{{ route('laporan.persediaan', ['status' => 'Menipis']) }}" 
                   class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all flex items-center space-x-1.5">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    <span>Laporan Stok Menipis</span>
                </a>
            @endif
        </div>
    </div>

    @if($isOwner)
        <div class="p-4 rounded-2xl bg-white border border-slate-200 text-slate-700 flex items-start space-x-3 shadow-xs">
            <i data-lucide="shield-check" class="w-5 h-5 text-slate-600 flex-shrink-0 mt-0.5"></i>
            <div class="text-xs">
                <span class="font-bold text-sm text-slate-800 block">Laporan Eksekutif untuk Pemilik (Bapak Hendra)</span>
                Data persediaan stok di bawah ini dihitung otomatis berdasarkan saldo mutasi fisik saat ini. Anda dapat mencetak dokumen PDF bertanda tangan resmi atau mengunduh lembar Excel.
            </div>
        </div>
    @endif

    <!-- 4 KPI Valuasi Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <!-- Card 1: Valuasi Persediaan Total -->
        <div class="bg-white rounded-2xl p-5 text-slate-800 shadow-xs border border-slate-200">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Valuasi Aset Stok</span>
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center">
                    <i data-lucide="coins" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight font-mono">
                    Rp {{ number_format($totalValuasi, 0, ',', '.') }}
                </span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Dihitung dari Stok Fisik &times; Harga Satuan</p>
        </div>

        <!-- Card 2: Total Unit Fisik -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Unit Fisik</span>
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                    <i data-lucide="boxes" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ number_format($totalUnit) }}</span>
                <span class="text-xs font-semibold text-slate-500 ml-1">Unit Barang</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Di Seluruh Gudang Palembang</p>
        </div>

        <!-- Card 3: Total Jenis Barang -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Katalog Barang Aktif</span>
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $totalItems }}</span>
                <span class="text-xs font-semibold text-slate-500 ml-1">Item SKU</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Terbagi dalam {{ $categories->count() }} Kategori</p>
        </div>

        <!-- Card 4: Kritis / Menipis -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Perhatian Minimum</span>
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center font-bold">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline space-x-2">
                <span class="text-3xl font-extrabold text-red-600 tracking-tight">{{ $criticalCount }}</span>
                <span class="text-xs font-semibold text-red-700">Kritis</span>
                <span class="text-slate-300">/</span>
                <span class="text-xl font-bold text-slate-800 tracking-tight">{{ $warningCount }}</span>
                <span class="text-xs font-semibold text-slate-700">Menipis</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-2">Perlu Pemesanan Ulang Segera</p>
        </div>
    </div>

    <!-- Filters and Print Actions Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            
            <form action="{{ route('laporan.persediaan') }}" method="GET" class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" 
                           placeholder="Cari kode / nama barang..."
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:bg-white transition-all">
                </div>

                <div>
                    <select name="kategori" onchange="this.form.submit()"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:bg-white transition-all">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ $kategori === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex space-x-2">
                    <select name="status" onchange="this.form.submit()"
                            class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:bg-white transition-all">
                        <option value="all">Semua Status Stok</option>
                        <option value="Aman" {{ $status === 'Aman' ? 'selected' : '' }}>Aman</option>
                        <option value="Menipis" {{ $status === 'Menipis' ? 'selected' : '' }}>Menipis</option>
                        <option value="Kritis" {{ $status === 'Kritis' ? 'selected' : '' }}>Kritis</option>
                    </select>
                    @if($search || ($kategori && $kategori !== 'all') || ($status && $status !== 'all'))
                        <a href="{{ route('laporan.persediaan') }}" title="Reset" class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Export Buttons -->
            <div class="flex items-center space-x-2 flex-shrink-0">
                <a href="{{ route('laporan.persediaan.excel', ['kategori' => $kategori, 'status' => $status]) }}" 
                   class="inline-flex items-center space-x-1.5 px-3 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-300 text-slate-700 font-semibold text-xs sm:text-sm transition-all">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                    <span>Ekspor Excel</span>
                </a>
                <a href="{{ route('laporan.persediaan.pdf', ['kategori' => $kategori, 'status' => $status]) }}" 
                   class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-300 text-slate-700 font-semibold text-xs sm:text-sm shadow-xs transition-all">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak PDF Resmi</span>
                </a>
            </div>

        </div>
    </div>

    <!-- Data Table of Inventory Valuation -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2" width="4%">No</th>
                        <th class="border border-gray-300 px-4 py-2">Kode</th>
                        <th class="border border-gray-300 px-4 py-2">Nama Barang & Komponen</th>
                        <th class="border border-gray-300 px-4 py-2">Kategori</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Stok Fisik</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Batas Min.</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Status</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Harga Satuan</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Estimasi Nilai Persediaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($allBarang as $idx => $b)
                        @php
                            $badge = $b->status_badge;
                            $badgeClass = match ($b->status_stok) {
                                'Kritis' => 'bg-red-100 text-red-700 border-red-200',
                                'Menipis' => 'bg-slate-100 text-slate-700 border-slate-200',
                                default => 'bg-white text-slate-700 border-slate-300',
                            };
                            $badgeDot = $b->status_stok === 'Kritis' ? 'bg-red-500' : 'bg-slate-500';
                            $estimasi = $b->stok * $b->harga;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="border border-gray-300 px-4 py-2 text-slate-400 text-xs">{{ $idx + 1 }}</td>
                            <td class="border border-gray-300 px-4 py-2 font-mono font-bold text-xs text-slate-800">
                                <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200">{{ $b->kode_barang }}</span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="font-bold text-slate-800">{{ $b->nama_barang }}</div>
                                <div class="text-[11px] text-slate-400">Satuan: {{ $b->satuan }}</div>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs text-slate-600">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200/60 font-medium">
                                    {{ $b->kategori }}
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="font-bold font-mono text-base text-slate-900">
                                    {{ $b->stok }}
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center font-mono text-xs text-slate-500">
                                {{ $b->batas_minimum }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="inline-flex items-center space-x-1.5 px-2 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                                    @if($b->status_stok !== 'Aman')
                                        <span class="w-1.5 h-1.5 rounded-full {{ $badgeDot }}"></span>
                                    @endif
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-right font-mono text-xs text-slate-700">
                                Rp {{ number_format($b->harga, 0, ',', '.') }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-right font-mono font-bold text-slate-900 text-xs sm:text-sm">
                                Rp {{ number_format($estimasi, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                Tidak ada data persediaan barang yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-50 font-bold border-t border-slate-200">
                    <tr>
                        <td colspan="4" class="border border-gray-300 px-4 py-2 text-right text-slate-700 uppercase text-xs">
                            Total Keseluruhan Valuasi Persediaan:
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center font-mono text-slate-900 text-sm">
                            {{ number_format($totalUnit) }}
                        </td>
                        <td colspan="3" class="border border-gray-300 px-4 py-2"></td>
                        <td class="border border-gray-300 px-4 py-2 text-right font-mono text-base font-extrabold text-slate-900">
                            Rp {{ number_format($totalValuasi, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>
@endsection
