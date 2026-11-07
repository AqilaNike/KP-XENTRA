@extends('layouts.app')

@section('title', 'Riwayat Pengeluaran Stok per Bulan')
@section('header_title', 'Riwayat Pengeluaran Stok per Bulan')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
        Rekapitulasi Audit
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Header Laporan & Action Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col xl:flex-row xl:items-center justify-between gap-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                Riwayat Pengeluaran Stok per Bulan
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
                Rekapitulasi barang keluar per periode, lengkap dengan tujuan dan admin pencatat.
            </p>
        </div>

        <!-- Tombol Aksi (Kanan Atas) & Dropdown Filter -->
        <div class="flex flex-wrap items-center gap-2.5">
            
            <!-- Form Filter Dropdown Bulan & Kategori -->
            <form action="{{ route('laporan.pengeluaran') }}" method="GET" id="filterForm" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="sort" value="{{ $sort }}">

                <!-- Dropdown Filter Bulan -->
                <div class="relative">
                    <select name="bulan" onchange="document.getElementById('filterForm').submit()"
                            class="bg-slate-50 border border-slate-300 text-slate-700 text-xs sm:text-sm font-semibold rounded-xl px-3 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all cursor-pointer">
                        <option value="November 2026" {{ $bulan === 'November 2026' ? 'selected' : '' }}>November 2026</option>
                        <option value="Mei 2026" {{ $bulan === 'Mei 2026' ? 'selected' : '' }}>Mei 2026</option>
                        <option value="April 2026" {{ $bulan === 'April 2026' ? 'selected' : '' }}>April 2026</option>
                        <option value="Maret 2026" {{ $bulan === 'Maret 2026' ? 'selected' : '' }}>Maret 2026</option>
                        <option value="Februari 2026" {{ $bulan === 'Februari 2026' ? 'selected' : '' }}>Februari 2026</option>
                        <option value="Januari 2026" {{ $bulan === 'Januari 2026' ? 'selected' : '' }}>Januari 2026</option>
                        <option value="Oktober 2026" {{ $bulan === 'Oktober 2026' ? 'selected' : '' }}>Oktober 2026</option>
                        <option value="all" {{ $bulan === 'all' ? 'selected' : '' }}>Semua Periode</option>
                    </select>
                </div>

                <!-- Dropdown Filter Kategori -->
                <div class="relative">
                    <select name="kategori" onchange="document.getElementById('filterForm').submit()"
                            class="bg-slate-50 border border-slate-300 text-slate-700 text-xs sm:text-sm font-semibold rounded-xl px-3 py-2 pr-8 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all cursor-pointer">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ $kategori === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

            <div class="h-7 w-px bg-slate-200 hidden sm:block mx-1"></div>

            <div class="flex items-center gap-2 whitespace-nowrap">
            <!-- Tombol Aksi: Download PDF (#DC2626) -->
            <a href="{{ route('riwayat-stok.export.pdf', ['jenis' => 'Keluar', 'start_date' => $exportStartDate, 'end_date' => $exportEndDate]) }}"
               class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl bg-[#DC2626] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-red-600/30 transition-all"
               title="Download PDF Laporan">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                <span>Download PDF</span>
            </a>

            <!-- Tombol Aksi: Ekspor Excel (Outline Hijau) -->
            <a href="{{ route('riwayat-stok.export.excel', ['jenis' => 'Keluar', 'start_date' => $exportStartDate, 'end_date' => $exportEndDate]) }}"
               class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100 bg-white font-semibold text-xs sm:text-sm shadow-xs transition-all"
               title="Ekspor Laporan ke Spreadsheet Excel">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-slate-600"></i>
                <span>Ekspor Excel</span>
            </a>

            <!-- Tombol Aksi: Cetak Laporan (Outline Abu-Abu) -->
            <button type="button" onclick="window.print()" 
                    class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50 bg-white font-semibold text-xs sm:text-sm shadow-xs transition-all"
                    title="Cetak Laporan Langsung">
                <i data-lucide="printer" class="w-4 h-4 text-gray-600"></i>
                <span>Cetak Laporan</span>
            </button>
            </div>

        </div>
    </div>

    <!-- Tab Navigasi Laporan (Deretan Tab Teks Horizontal) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-2 shadow-xs">
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            
            <!-- Tab 1: Ringkasan Stok Terkini -->
            <a href="{{ route('laporan.persediaan') }}" 
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all">
                Ringkasan Stok Terkini
            </a>

            <!-- Tab 2: History Pengeluaran per Bulan (Status Aktif: Tombol Kapsul Merah #DC2626) -->
            <a href="{{ route('laporan.pengeluaran') }}"
               class="bg-[#DC2626] text-[#FFFFFF] rounded-full px-5 py-2 font-bold text-xs sm:text-sm shadow-sm transition-all flex items-center space-x-1.5">
                <i data-lucide="history" class="w-4 h-4"></i>
                <span>History Pengeluaran per Bulan</span>
            </a>

            <!-- Tab 3: Laporan Stok Masuk -->
            <a href="{{ route('stok-masuk.index') }}" 
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all">
                Laporan Stok Masuk
            </a>

            <!-- Tab 4: Laporan Stok Menipis -->
            <a href="{{ route('laporan.persediaan', ['status' => 'Menipis']) }}" 
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-all">
                Laporan Stok Menipis
            </a>

        </div>
    </div>

    <!-- Area Tabel History Pengeluaran -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        
        <!-- Controls di Atas Tabel: Search Bar & Tombol Urutan (Sort: Terbaru) -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            
            <!-- Search Bar -->
            <form action="{{ route('laporan.pengeluaran') }}" method="GET" class="relative flex-1 max-w-md">
                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="kategori" value="{{ $kategori }}">
                <input type="hidden" name="sort" value="{{ $sort }}">

                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari transaksi, kode, nama barang, tujuan..."
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3.5 py-2 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
            </form>

            <!-- Tombol Urutan (Sort: Terbaru) & Counter Info -->
            <div class="flex items-center space-x-2.5">
                <span class="text-xs text-slate-400 hidden md:inline">
                    Menampilkan <strong>{{ $pengeluaranList->total() }}</strong> entri data
                </span>

                <a href="{{ route('laporan.pengeluaran', ['bulan' => $bulan, 'kategori' => $kategori, 'search' => $search, 'sort' => $sort === 'desc' ? 'asc' : 'desc']) }}"
                   class="inline-flex items-center space-x-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all shadow-2xs"
                   title="Ubah Urutan Transaksi">
                    <i data-lucide="arrow-down-up" class="w-3.5 h-3.5 text-slate-500"></i>
                    <span>Sort: {{ $sort === 'asc' ? 'Terlama' : 'Terbaru' }}</span>
                </a>

                @if($search || ($kategori && $kategori !== 'all') || ($bulan && $bulan !== 'November 2026'))
                    <a href="{{ route('laporan.pengeluaran') }}"
                       class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors" title="Reset Filter">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>

        </div>

        <!-- Tabel History Pengeluaran -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/90 text-slate-600 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-center" width="4%">NO</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">TANGGAL</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">JAM</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">KODE BARANG</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">NAMA BARANG</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">SPESIFIKASI</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">KATEGORI</th>
                        <th class="border border-gray-300 px-4 py-2 text-center text-[#DC2626]">QTY KELUAR</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">SATUAN</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">KETERANGAN / TUJUAN</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">ADMIN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pengeluaranList as $index => $item)
                        @php
                            $tanggalFormatted = $item->tanggal ? $item->tanggal->format('d/m/Y') : '-';
                            $jamFormatted = $item->tanggal ? $item->tanggal->format('H:i') . ' WIB' : '-';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- NO (Rata Tengah) -->
                            <td class="border border-gray-300 px-4 py-2 text-center font-medium text-slate-500 text-xs">
                                {{ $pengeluaranList->firstItem() + $index }}
                            </td>

                            <!-- TANGGAL (Rata Kiri) -->
                            <td class="border border-gray-300 px-4 py-2 text-left text-xs font-semibold text-slate-800 whitespace-nowrap">
                                {{ $tanggalFormatted }}
                            </td>

                            <!-- JAM (Rata Tengah) -->
                            <td class="border border-gray-300 px-4 py-2 text-center text-xs font-mono text-slate-600 whitespace-nowrap">
                                {{ $jamFormatted }}
                            </td>

                            <!-- KODE BARANG (Rata Kiri) -->
                            <td class="border border-gray-300 px-4 py-2 text-left font-mono font-bold text-xs text-slate-900 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-slate-100 border border-slate-200">{{ $item->kode_barang }}</span>
                            </td>

                            <!-- NAMA BARANG (Rata Kiri) -->
                            <td class="border border-gray-300 px-4 py-2 text-left font-bold text-slate-900 text-xs">
                                {{ $item->barang->nama_barang ?? '-' }}
                            </td>

                            <!-- SPESIFIKASI (Rata Kiri) -->
                            <td class="border border-gray-300 px-4 py-2 text-left text-[11px] text-slate-600">
                                {{ $item->barang->spesifikasi ?? '-' }}
                            </td>

                            <!-- KATEGORI (Rata Kiri) -->
                            <td class="border border-gray-300 px-4 py-2 text-left text-xs text-slate-600 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200/60 font-medium text-[11px]">
                                    {{ $item->barang->kategori ?? '-' }}
                                </span>
                            </td>

                            <!-- QTY KELUAR (Menonjol: Teks Berwarna Merah #DC2626, Tebal, Rata Tengah) -->
                            <td class="border border-gray-300 px-4 py-2 text-center whitespace-nowrap">
                                <span class="font-extrabold text-sm sm:text-base font-mono text-[#DC2626]">
                                    -{{ number_format($item->jumlah) }}
                                </span>
                            </td>

                            <!-- SATUAN (Rata Kiri) -->
                            <td class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-slate-600 whitespace-nowrap">
                                {{ $item->barang->satuan ?? 'Unit' }}
                            </td>

                            <!-- KETERANGAN / TUJUAN (Rata Kiri) -->
                            <td class="border border-gray-300 px-4 py-2 text-left text-xs text-slate-600 max-w-xs">
                                {{ $item->keterangan ?? '-' }}
                            </td>

                            <!-- ADMIN (Rata Kiri) -->
                            <td class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-slate-700 whitespace-nowrap">
                                {{ $item->user->name ?? 'Admin' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                <i data-lucide="package-search" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                Tidak ada catatan pengeluaran stok yang sesuai dengan filter periode atau kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <!-- Footer Tabel (Summary: Total Pengeluaran) -->
                <tfoot class="bg-slate-50 font-bold border-t-2 border-gray-400">
                    <tr>
                        <td colspan="7" class="border border-gray-300 px-4 py-3 text-right text-xs sm:text-sm font-bold text-gray-900 uppercase tracking-wide">
                            TOTAL PENGELUARAN ({{ strtoupper($bulan === 'all' ? 'SEMUA PERIODE' : $bulan) }}):
                        </td>
                        <td class="border border-gray-300 px-4 py-3 text-center whitespace-nowrap">
                            <span class="text-sm sm:text-base font-black font-mono text-[#DC2626]">
                                -{{ number_format($totalKeluar) }} Unit/Pcs
                            </span>
                        </td>
                        <td colspan="3" class="border border-gray-300 px-4 py-3 text-left text-xs font-semibold text-slate-500">
                            Total Transaksi: <strong class="text-slate-800 font-mono">{{ $totalTransaksi }}</strong> Mutasi
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($pengeluaranList->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $pengeluaranList->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
