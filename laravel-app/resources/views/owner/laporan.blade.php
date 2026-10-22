@extends('layouts.app')

@section('title', 'Laporan Transaksi (Masuk & Keluar)')
@section('header_title', 'Laporan Transaksi (Masuk & Keluar)')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
        Hak Pantau Owner
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Catatan Transaksi</span>
            <span class="text-3xl font-extrabold text-slate-800 mt-1 block">{{ $transaksi->total() }}</span>
            <span class="text-xs text-slate-400 mt-1 block">Seluruh Transaksi Terarsip</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider block">Total Unit Masuk (Inbound)</span>
            <span class="text-3xl font-extrabold text-emerald-600 mt-1 block">+{{ number_format($totalMasuk) }} Unit</span>
            <span class="text-xs text-slate-400 mt-1 block">Pasokan Gudang</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-amber-600 uppercase tracking-wider block">Total Unit Keluar (Outbound)</span>
            <span class="text-3xl font-extrabold text-amber-600 mt-1 block">-{{ number_format($totalKeluar) }} Unit</span>
            <span class="text-xs text-slate-400 mt-1 block">Pengiriman Pelanggan</span>
        </div>
    </div>

    <!-- Filter & Action Controls -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            
            <!-- Filter Form: Tanggal & Jenis Transaksi -->
            <form action="{{ route('owner.laporan') }}" method="GET" class="flex-1 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                <!-- Start Date -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                        Dari Tanggal:
                    </label>
                    <input type="date" name="start_date" value="{{ $startDate }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:bg-white transition-all">
                </div>

                <!-- End Date -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                        Sampai Tanggal:
                    </label>
                    <input type="date" name="end_date" value="{{ $endDate }}"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:bg-white transition-all">
                </div>

                <!-- Jenis Transaksi Dropdown -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">
                        Jenis Transaksi:
                    </label>
                    <select name="jenis" 
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:bg-white transition-all">
                        <option value="all" {{ $jenis === 'all' ? 'selected' : '' }}>Semua</option>
                        <option value="Masuk" {{ $jenis === 'Masuk' ? 'selected' : '' }}>Stok Masuk</option>
                        <option value="Keluar" {{ $jenis === 'Keluar' ? 'selected' : '' }}>Stok Keluar</option>
                    </select>
                </div>

                <!-- Action Button Filter & Reset -->
                <div class="flex items-center space-x-2">
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs sm:text-sm rounded-xl transition-all shadow-xs flex items-center justify-center space-x-1.5">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                        <span>Filter</span>
                    </button>
                    @if($startDate || $endDate || ($jenis && $jenis !== 'all'))
                        <a href="{{ route('owner.laporan') }}" title="Reset Filter" 
                           class="p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Export Buttons: Cetak PDF (Merah #DC2626) & Ekspor Excel (Hijau) -->
            <div class="flex items-center space-x-2 pt-2 lg:pt-0">
                <!-- Tombol Cetak PDF -->
                <a href="{{ route('riwayat-stok.export.pdf', ['jenis' => $jenis, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
                   class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl bg-[#DC2626] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-red-600/30 transition-all"
                   title="Cetak Dokumen PDF Laporan Transaksi">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    <span>Cetak PDF</span>
                </a>

                <!-- Tombol Ekspor Excel -->
                <a href="{{ route('riwayat-stok.export.excel', ['jenis' => $jenis, 'start_date' => $startDate, 'end_date' => $endDate]) }}" 
                   class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-emerald-600/30 transition-all"
                   title="Unduh Lembar Kerja Excel">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                    <span>Ekspor Excel</span>
                </a>
            </div>

        </div>
    </div>

    <!-- Data Table Rekapitulasi Laporan Transaksi -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left">Tanggal</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Jenis Transaksi</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">No. Transaksi</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Nama Barang</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Jumlah</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transaksi as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="border border-gray-300 px-4 py-2 text-left text-xs font-medium text-slate-600">
                                {{ $item->tanggal ? $item->tanggal->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-left">
                                @if($item->jenis_transaksi === 'Masuk')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        <i data-lucide="arrow-down-left" class="w-3 h-3 mr-1"></i> Stok Masuk
                                    </span>
                                @elseif($item->jenis_transaksi === 'Keluar')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        <i data-lucide="arrow-up-right" class="w-3 h-3 mr-1"></i> Stok Keluar
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        <i data-lucide="refresh-cw" class="w-3 h-3 mr-1"></i> Penyesuaian
                                    </span>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-left font-mono font-bold text-xs text-blue-700">
                                {{ $item->kode_riwayat }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-left">
                                <div class="font-bold text-slate-800">{{ $item->barang->nama_barang ?? $item->kode_barang }}</div>
                                <div class="text-[11px] text-slate-400 font-mono">{{ $item->kode_barang }} &bull; {{ $item->barang->satuan ?? 'Unit' }}</div>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center font-mono font-extrabold {{ $item->jenis_transaksi === 'Masuk' ? 'text-emerald-600' : ($item->jenis_transaksi === 'Keluar' ? 'text-amber-600' : 'text-blue-600') }}">
                                {{ $item->jenis_transaksi === 'Keluar' ? '-' : '+' }}{{ $item->jumlah }} {{ $item->barang->satuan ?? 'Unit' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-left text-xs text-slate-600 max-w-xs truncate">
                                {{ $item->keterangan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                <i data-lucide="file-x" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                Tidak ada data transaksi mutasi yang sesuai dengan periode filter.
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
