@extends('layouts.app')

@section('title', 'Detail: ' . $barang->nama_barang)
@section('header_title', 'Detail Master Barang & Mutasi')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('barang.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-600 hover:text-blue-600">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Master Data</span>
        </a>
        <div class="flex items-center space-x-2">
            <a href="{{ route('barang.edit', $barang->kode_barang) }}" class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold hover:bg-amber-100">
                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                <span>Edit Barang</span>
            </a>
            <a href="{{ route('stok-masuk.create', ['kode_barang' => $barang->kode_barang]) }}" class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-500 shadow-xs">
                <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                <span>Restock Masuk</span>
            </a>
        </div>
    </div>

    <!-- Barang Overview Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
            <div class="flex-1">
                <div class="flex items-center space-x-3 mb-2">
                    <span class="font-mono text-sm font-extrabold px-3 py-1 rounded-lg bg-red-50 text-red-700 border border-red-200">
                        {{ $barang->kode_barang }}
                    </span>
                    <span class="text-xs px-2.5 py-1 rounded-full font-bold {{ $barang->status_badge['class'] }}">
                        {{ $barang->status_badge['label'] }}
                    </span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800">{{ $barang->nama_barang }}</h2>
                <p class="text-sm text-slate-500 mt-1">Kategori: <strong>{{ $barang->kategori }}</strong></p>
                
                @if($barang->spesifikasi)
                    <div class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200/60 text-xs text-slate-700 leading-relaxed">
                        <span class="font-bold block text-slate-800 mb-1">Spesifikasi Teknis:</span>
                        {{ $barang->spesifikasi }}
                    </div>
                @endif
            </div>

            <!-- Stock Metrics Matrix -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 w-full lg:w-auto">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Stok Fisik</span>
                    <span class="text-2xl font-black text-slate-800 mt-0.5 block">{{ $barang->stok }}</span>
                    <span class="text-xs text-slate-500">{{ $barang->satuan }}</span>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Batas Min.</span>
                    <span class="text-2xl font-black text-slate-600 mt-0.5 block">{{ $barang->batas_minimum }}</span>
                    <span class="text-xs text-slate-500">{{ $barang->satuan }}</span>
                </div>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-center col-span-2 sm:col-span-1">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Harga Satuan</span>
                    <span class="text-base font-bold text-slate-800 mt-1 block">Rp {{ number_format($barang->harga, 0, ',', '.') }}</span>
                    <span class="text-[11px] text-slate-500">per {{ $barang->satuan }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Transaksi Barang Ini -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">Riwayat Mutasi Terakhir untuk [{{ $barang->kode_barang }}]</h3>
            <span class="text-xs text-slate-400">15 Mutasi Terkini</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2">Tanggal & Jam</th>
                        <th class="border border-gray-300 px-4 py-2">No. Log</th>
                        <th class="border border-gray-300 px-4 py-2">Jenis Transaksi</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Perubahan</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Stok Sebelum &rarr; Sesudah</th>
                        <th class="border border-gray-300 px-4 py-2">Admin</th>
                        <th class="border border-gray-300 px-4 py-2">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($riwayat as $log)
                        <tr class="hover:bg-slate-50/60 text-xs">
                            <td class="border border-gray-300 px-4 py-2 font-medium text-slate-600">
                                {{ $log->tanggal ? $log->tanggal->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 font-mono font-bold text-slate-700">
                                {{ $log->kode_riwayat }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                @if($log->jenis_transaksi === 'Masuk')
                                    <span class="px-2 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800">Masuk</span>
                                @elseif($log->jenis_transaksi === 'Keluar')
                                    <span class="px-2 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800">Keluar</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full font-bold bg-blue-100 text-blue-800">Penyesuaian</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center font-bold font-mono {{ $log->jenis_transaksi === 'Masuk' ? 'text-emerald-600' : ($log->jenis_transaksi === 'Keluar' ? 'text-amber-600' : 'text-blue-600') }}">
                                {{ $log->jenis_transaksi === 'Keluar' ? '-' : '+' }}{{ $log->jumlah }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center font-mono">
                                {{ $log->stok_sebelum }} &rarr; <strong>{{ $log->stok_sesudah }}</strong>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-slate-600">
                                {{ $log->user->name ?? 'Admin' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-slate-500">
                                {{ $log->keterangan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="border border-gray-300 px-4 py-8 text-center text-slate-400">
                                Belum ada catatan riwayat mutasi untuk barang ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
