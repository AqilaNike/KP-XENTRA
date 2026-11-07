@extends('layouts.app')

@section('title', 'Riwayat Mutasi Stok (Audit Trail)')
@section('header_title', 'Audit Trail Log Mutasi Persediaan')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-[#DC2626] border border-red-200">
        {{ $logs->total() }} Log Audit Terverifikasi
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Summary Metric Counters -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Log Mutasi</span>
            <span class="text-2xl font-extrabold text-slate-800 mt-1 block">{{ $totalMutasi }} Catatan</span>
        </div>
        <div class="bg-white rounded-xl p-4 border border-emerald-200 bg-emerald-50/30 shadow-xs">
            <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider block">Mutasi Masuk</span>
            <span class="text-2xl font-extrabold text-emerald-600 mt-1 block">{{ $totalMasukCount }} Transaksi</span>
        </div>
        <div class="bg-white rounded-xl p-4 border border-amber-200 bg-amber-50/30 shadow-xs">
            <span class="text-xs font-bold text-amber-700 uppercase tracking-wider block">Mutasi Keluar</span>
            <span class="text-2xl font-extrabold text-amber-600 mt-1 block">{{ $totalKeluarCount }} Transaksi</span>
        </div>
        <div class="bg-white rounded-xl p-4 border border-slate-200 bg-slate-50/50 shadow-xs">
            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block">Penyesuaian Manual</span>
            <span class="text-2xl font-extrabold text-slate-800 mt-1 block">{{ $totalPenyesuaianCount }} Penyesuaian</span>
        </div>
    </div>

    <!-- Filters & Export Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs space-y-3">
        <form action="{{ route('riwayat-stok.index') }}" method="GET" class="space-y-3">
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                <!-- Search -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" 
                           placeholder="Cari No. Log, Kode, Nama Barang, atau Keterangan..."
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
                </div>

                <!-- Export Buttons -->
                <div class="flex items-center space-x-2 shrink-0">
                    <a href="{{ route('riwayat-stok.export.excel', ['jenis' => $jenis, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
                       class="inline-flex items-center space-x-1.5 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 font-semibold text-xs transition-all">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                        <span>Ekspor Excel</span>
                    </a>
                    <a href="{{ route('riwayat-stok.export.pdf', ['jenis' => $jenis, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
                       class="inline-flex items-center space-x-1.5 px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 font-semibold text-xs transition-all">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Cetak PDF</span>
                    </a>
                </div>
            </div>

            <!-- Filter Controls Row -->
            <div class="flex flex-wrap items-center gap-2 pt-1">
                <!-- Jenis Transaksi Filter -->
                <div class="w-full sm:w-48">
                    <select name="jenis" onchange="this.form.submit()"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
                        <option value="all">Semua Tipe Transaksi</option>
                        <option value="Masuk" {{ $jenis === 'Masuk' ? 'selected' : '' }}>Masuk (+)</option>
                        <option value="Keluar" {{ $jenis === 'Keluar' ? 'selected' : '' }}>Keluar (-)</option>
                        <option value="Penyesuaian" {{ $jenis === 'Penyesuaian' ? 'selected' : '' }}>Penyesuaian</option>
                    </select>
                </div>

                <!-- Barang Filter -->
                <div class="w-full sm:w-56">
                    <select name="kode_barang" onchange="this.form.submit()"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
                        <option value="all">Semua Barang</option>
                        @foreach($barangList as $b)
                            <option value="{{ $b->kode_barang }}" {{ $barangFilter === $b->kode_barang ? 'selected' : '' }}>
                                [{{ $b->kode_barang }}] {{ $b->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Date Range -->
                <div class="flex items-center gap-1.5 w-full sm:w-auto">
                    <input type="date" name="start_date" value="{{ $startDate }}" title="Dari Tanggal"
                           class="bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white">
                    <span class="text-slate-400 text-xs">s/d</span>
                    <input type="date" name="end_date" value="{{ $endDate }}" title="Sampai Tanggal"
                           class="bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white">
                </div>

                <!-- Action Filter Icon & Reset Buttons -->
                <div class="flex items-center gap-1.5 ml-auto sm:ml-0">
                    <button type="submit" title="Terapkan Filter" class="p-2.5 bg-[#DC2626] hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-xs flex items-center justify-center transition-colors">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                    </button>
                    @if($search || ($jenis && $jenis !== 'all') || ($barangFilter && $barangFilter !== 'all') || $startDate || $endDate)
                        <a href="{{ route('riwayat-stok.index') }}" title="Reset Filter" class="p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2">No. Log & Waktu</th>
                        <th class="border border-gray-300 px-4 py-2">Barang / Komponen</th>
                        <th class="border border-gray-300 px-4 py-2">Tipe Mutasi</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Perubahan</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Stok Sebelum &rarr; Sesudah</th>
                        <th class="border border-gray-300 px-4 py-2">Admin</th>
                        <th class="border border-gray-300 px-4 py-2">Keterangan / Referensi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="font-mono font-bold text-xs text-[#DC2626]">{{ $log->kode_riwayat }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $log->tanggal ? $log->tanggal->format('d/m/Y H:i:s') : '-' }}</div>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="font-bold text-slate-800">{{ $log->barang->nama_barang ?? $log->kode_barang }}</div>
                                <div class="text-xs text-slate-400 font-mono">{{ $log->kode_barang }} &bull; {{ $log->barang->satuan ?? 'Unit' }}</div>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                @if($log->jenis_transaksi === 'Masuk')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        <i data-lucide="arrow-down-left" class="w-3 h-3 mr-1"></i> Masuk
                                    </span>
                                @elseif($log->jenis_transaksi === 'Keluar')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        <i data-lucide="arrow-up-right" class="w-3 h-3 mr-1"></i> Keluar
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                                        <i data-lucide="refresh-cw" class="w-3 h-3 mr-1"></i> Penyesuaian
                                    </span>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center font-mono font-extrabold {{ $log->jenis_transaksi === 'Masuk' ? 'text-emerald-600' : ($log->jenis_transaksi === 'Keluar' ? 'text-amber-600' : 'text-slate-700') }}">
                                {{ $log->jenis_transaksi === 'Keluar' ? '-' : '+' }}{{ $log->jumlah }} {{ $log->barang->satuan ?? 'Unit' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center font-mono text-xs">
                                <span class="text-slate-400">{{ $log->stok_sebelum }}</span>
                                <span class="text-slate-300 mx-1">&rarr;</span>
                                <span class="font-bold text-slate-800 text-sm">{{ $log->stok_sesudah }}</span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs font-medium text-slate-700">
                                {{ $log->user->name ?? 'Admin' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs text-slate-600 max-w-sm truncate">
                                {{ $log->keterangan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                <i data-lucide="file-x" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                Tidak ada log audit trail yang memenuhi kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
