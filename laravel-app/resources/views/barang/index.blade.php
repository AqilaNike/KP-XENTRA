@extends('layouts.app')

@section('title', 'Data Barang')
@section('header_title', 'Data Barang')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
        {{ $allBarang->count() }} Data Ditemukan
    </span>
@endsection

@section('content')
<div class="space-y-6" x-data="{ importModal: false }">

    <!-- Top Stats Counter -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Master Barang</span>
            <span class="text-2xl font-extrabold text-slate-800 mt-1 block">{{ $totalItems }} Item</span>
        </div>
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Stok Fisik</span>
            <span class="text-2xl font-extrabold text-indigo-600 mt-1 block">{{ number_format($totalStock) }} Unit</span>
        </div>
        <div class="bg-white rounded-xl p-4 border border-amber-200 bg-amber-50/30 shadow-xs">
            <span class="text-xs font-bold text-amber-700 uppercase tracking-wider block">Stok Menipis</span>
            <span class="text-2xl font-extrabold text-amber-600 mt-1 block">{{ $warningCount }} Item</span>
        </div>
        <div class="bg-white rounded-xl p-4 border border-red-200 bg-red-50/30 shadow-xs">
            <span class="text-xs font-bold text-red-700 uppercase tracking-wider block">Stok Kritis</span>
            <span class="text-2xl font-extrabold text-red-600 mt-1 block">{{ $criticalCount }} Item</span>
        </div>
    </div>

    <!-- Filter & Action Controls -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
        <!-- Baris 1: Filter Form (Search, Kategori, Status, Tombol Ikon Filter) -->
        <form action="{{ route('barang.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <!-- Search Input -->
            <div class="lg:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" name="search" value="{{ $search }}" 
                       placeholder="Cari kode / nama barang..."
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3.5 py-2 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
            </div>

            <!-- Category Filter -->
            <div class="lg:col-span-3">
                <select name="kategori" onchange="this.form.submit()"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all cursor-pointer">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $kategori === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter & Tombol Ikon Filter -->
            <div class="lg:col-span-4 flex items-center space-x-2">
                <select name="status" onchange="this.form.submit()"
                        class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all cursor-pointer">
                    <option value="all">Semua Status Stok</option>
                    <option value="Aman" {{ $status === 'Aman' ? 'selected' : '' }}>Aman (Hijau)</option>
                    <option value="Menipis" {{ $status === 'Menipis' ? 'selected' : '' }}>Menipis (Kuning)</option>
                    <option value="Kritis" {{ $status === 'Kritis' ? 'selected' : '' }}>Kritis (Merah)</option>
                </select>

                <!-- Tombol Ikon Filter -->
                <button type="submit" class="p-2.5 rounded-xl bg-[#dc2626] hover:bg-red-700 text-white transition-all shadow-xs flex-shrink-0" title="Terapkan Filter">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                </button>

                @if($search || ($kategori && $kategori !== 'all') || ($status && $status !== 'all'))
                    <a href="{{ route('barang.index') }}" title="Reset Filter" class="p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center flex-shrink-0 transition-colors">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Baris 2: Action Buttons (Tertata rapi tidak numpuk) -->
        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="text-xs text-slate-500 font-medium">
                Total item: <strong class="text-slate-800">{{ $allBarang->count() }}</strong> barang terdata
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('barang.create') }}" 
                   class="inline-flex items-center space-x-1.5 px-4 py-2 rounded-xl bg-[#dc2626] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-red-600/30 transition-all flex-shrink-0">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Tambah Barang</span>
                </a>
                
                <a href="{{ route('barang.export.excel', ['kategori' => $kategori, 'status' => $status]) }}" 
                   class="inline-flex items-center space-x-1.5 px-3 py-2 rounded-xl border border-emerald-600 text-emerald-700 hover:bg-emerald-50 bg-white font-semibold text-xs sm:text-sm transition-all flex-shrink-0" title="Ekspor ke Excel">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                    <span>Excel</span>
                </a>

                <a href="{{ route('barang.export.pdf', ['kategori' => $kategori, 'status' => $status]) }}" 
                   class="inline-flex items-center space-x-1.5 px-3 py-2 rounded-xl border border-rose-600 text-rose-700 hover:bg-rose-50 bg-white font-semibold text-xs sm:text-sm transition-all flex-shrink-0" title="Cetak PDF">
                    <i data-lucide="printer" class="w-4 h-4 text-rose-600"></i>
                    <span>PDF</span>
                </a>

                <button @click="importModal = true" 
                        class="inline-flex items-center space-x-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 font-semibold text-xs sm:text-sm transition-all flex-shrink-0" title="Impor Data CSV">
                    <i data-lucide="upload" class="w-4 h-4"></i>
                    <span>Impor CSV</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Data Master Barang Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left">Kode</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Nama Barang & Spesifikasi</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Kategori</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Satuan</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Harga Satuan (Rp)</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Stok Fisik</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Batas Min.</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Status Stok</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($allBarang as $b)
                        @php
                            $badge = $b->status_badge;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="border border-gray-300 px-4 py-2 text-left font-mono font-bold text-xs text-slate-800 whitespace-nowrap">
                                {{ $b->kode_barang }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-left">
                                <div class="font-bold text-slate-800">{{ $b->nama_barang }}</div>
                                @if($b->spesifikasi)
                                    <div class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $b->spesifikasi }}</div>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-left">
                                <span class="px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200/60">
                                    {{ $b->kategori }}
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-left text-slate-600 text-xs">
                                {{ $b->satuan }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center font-mono font-semibold text-slate-800">
                                Rp {{ number_format($b->harga, 0, ',', '.') }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="font-bold text-base font-mono {{ $b->status_stok === 'Kritis' ? 'text-red-600' : ($b->status_stok === 'Menipis' ? 'text-amber-600' : 'text-slate-800') }}">
                                    {{ $b->stok }}
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center text-xs font-mono text-slate-500">
                                {{ $b->batas_minimum }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <span class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-xs font-bold border {{ $badge['class'] }}">
                                    <span class="w-2 h-2 rounded-full {{ $badge['dot'] }} {{ $b->status_stok === 'Kritis' ? 'animate-ping' : '' }}"></span>
                                    <span>{{ $badge['label'] }}</span>
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <div class="inline-flex items-center justify-center space-x-1.5">
                                    <a href="{{ route('barang.show', $b->kode_barang) }}" 
                                       title="Lihat Detail & Mutasi"
                                       class="p-1.5 rounded-lg bg-slate-100 hover:bg-blue-100 text-slate-600 hover:text-blue-600 transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('barang.edit', $b->kode_barang) }}" 
                                       title="Edit Barang"
                                       class="p-1.5 rounded-lg bg-slate-100 hover:bg-amber-100 text-slate-600 hover:text-amber-600 transition-colors">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('barang.destroy', $b->kode_barang) }}" method="POST"
                                          onsubmit="return confirm('Arsipkan barang ini? Riwayat transaksi dan mutasinya akan tetap tersimpan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Arsipkan Barang"
                                                class="p-1.5 rounded-lg bg-slate-100 hover:bg-red-100 text-slate-600 hover:text-red-600 transition-colors">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                <i data-lucide="package-x" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                Tidak ada data barang yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Impor CSV / Excel -->
    <div x-show="importModal" @click.away="importModal = false" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center space-x-2 text-slate-800 font-bold">
                    <i data-lucide="upload-cloud" class="w-5 h-5 text-blue-600"></i>
                    <span>Impor Data Master Barang (CSV)</span>
                </div>
                <button @click="importModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form action="{{ route('barang.import') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <p class="text-xs text-slate-500 leading-relaxed">
                    Unggah file CSV (maks. 5 MB) dengan urutan kolom berikut. Perubahan stok dicatat di riwayat mutasi: <br>
                    <code class="bg-slate-100 text-slate-700 px-1 py-0.5 rounded text-[11px]">kode_barang, nama_barang, kategori, satuan, harga, stok, batas_minimum</code>
                </p>

                <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-blue-500 transition-colors">
                    <input type="file" name="file_import" accept=".csv, .txt" required
                           class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <button type="button" @click="importModal = false" 
                            class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 rounded-xl text-xs font-semibold bg-blue-600 hover:bg-blue-500 text-white shadow-md shadow-blue-600/30">
                        Mulai Unggah
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
