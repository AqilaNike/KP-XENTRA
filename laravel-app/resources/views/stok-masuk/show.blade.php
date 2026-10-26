@extends('layouts.app')

@section('title', 'Bukti Penerimaan: ' . $masuk->kode_masuk)
@section('header_title', 'Bukti Penerimaan Stok Masuk')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('stok-masuk.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-600 hover:text-emerald-600">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Riwayat</span>
        </a>
        <button onclick="window.print()" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
            <i data-lucide="printer" class="w-3.5 h-3.5"></i>
            <span>Cetak Bukti</span>
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
        <!-- Header Receipt -->
        <div class="text-center border-b border-slate-200 pb-5">
            <h2 class="text-base font-extrabold text-slate-800 tracking-tight">CV XENTRA MESIN LAUNDRY PALEMBANG</h2>
            <p class="text-xs text-slate-500 mt-0.5">Surat Bukti Penerimaan Barang Masuk (Goods Receipt)</p>
            <div class="mt-3 inline-block font-mono text-sm font-bold px-3 py-1 bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-lg">
                {{ $masuk->kode_masuk }}
            </div>
        </div>

        <!-- Meta Details -->
        <div class="grid grid-cols-2 gap-4 text-xs">
            <div>
                <span class="text-slate-400 block">Pemasok / Supplier:</span>
                <span class="font-bold text-slate-800 text-sm block">{{ $masuk->pemasok->nama_pemasok ?? $masuk->kode_pemasok }}</span>
                <span class="text-slate-500 font-mono">{{ $masuk->kode_pemasok }} &bull; {{ $masuk->pemasok->kontak ?? '-' }}</span>
            </div>
            <div class="text-right">
                <span class="text-slate-400 block">Tanggal Penerimaan:</span>
                <span class="font-bold text-slate-800 text-sm block">{{ $masuk->tanggal_masuk ? $masuk->tanggal_masuk->format('d F Y') : '-' }}</span>
                <span class="text-slate-500">Admin: {{ $masuk->user->name ?? 'Admin' }}</span>
            </div>
        </div>

        <!-- Item Detail Table -->
        <div class="border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-left text-xs border-collapse border border-gray-400">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2">Kode Barang</th>
                        <th class="border border-gray-300 px-4 py-2">Nama Barang & Komponen</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Satuan</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Jumlah Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-gray-300 px-4 py-2 font-mono font-bold text-blue-700">{{ $masuk->kode_barang }}</td>
                        <td class="border border-gray-300 px-4 py-2 font-semibold text-slate-800">{{ $masuk->barang->nama_barang ?? '-' }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-center text-slate-600">{{ $masuk->barang->satuan ?? 'Unit' }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-right font-mono font-bold text-emerald-700 text-sm">
                            +{{ $masuk->jumlah }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Keterangan -->
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs">
            <span class="font-bold text-slate-700 block mb-1">Keterangan / Catatan Dokumen:</span>
            <p class="text-slate-600">{{ $masuk->keterangan ?? 'Tidak ada catatan tambahan.' }}</p>
        </div>

        <!-- Foto Bukti Transaksi / Invoice Fisik -->
        <div class="p-4 rounded-xl border border-slate-200 bg-white" x-data="{ zoomModal: false }">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center space-x-1.5">
                    <i data-lucide="image" class="w-4 h-4 text-emerald-600"></i>
                    <span>Lampiran Foto Bukti Invoice Fisik</span>
                </span>
                @if($masuk->bukti_invoice)
                    <button type="button" @click="zoomModal = true" class="text-[11px] font-semibold text-emerald-700 hover:underline print:hidden flex items-center space-x-1">
                        <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i>
                        <span>Perbesar Foto</span>
                    </button>
                @endif
            </div>

            @if($masuk->bukti_invoice)
                <div class="mt-2 flex flex-col items-center">
                    <img src="{{ asset($masuk->bukti_invoice) }}" 
                         alt="Bukti Invoice {{ $masuk->kode_masuk }}" 
                         @click="zoomModal = true"
                         class="max-h-80 w-auto object-contain rounded-xl border border-slate-200 shadow-xs cursor-pointer hover:opacity-95 transition-all print:max-h-64">
                    <span class="text-[11px] text-slate-400 mt-1.5 print:hidden">Klik foto untuk melihat ukuran penuh</span>
                </div>

                <!-- Modal Zoom Foto -->
                <div x-show="zoomModal" @click.away="zoomModal = false" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm print:hidden">
                    <div class="relative max-w-3xl max-h-[90vh] bg-white rounded-2xl p-3 shadow-2xl overflow-hidden flex flex-col items-center">
                        <button @click="zoomModal = false" class="absolute top-3 right-3 p-1.5 rounded-full bg-slate-900/60 text-white hover:bg-slate-900 transition-colors">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                        <img src="{{ asset($masuk->bukti_invoice) }}" 
                             alt="Bukti Invoice Penuh" 
                             class="max-h-[80vh] w-auto object-contain rounded-lg">
                        <p class="text-xs text-slate-500 mt-2 font-mono">Lampiran: {{ $masuk->kode_masuk }}</p>
                    </div>
                </div>
            @else
                <div class="py-6 text-center text-xs text-slate-400 bg-slate-50/60 rounded-lg border border-dashed border-slate-200">
                    <i data-lucide="image-off" class="w-6 h-6 mx-auto text-slate-300 mb-1"></i>
                    <span>Tidak ada lampiran foto bukti fisik yang diunggah untuk transaksi ini.</span>
                </div>
            @endif
        </div>

        <!-- Signatures -->
        <div class="pt-6 border-t border-slate-200 grid grid-cols-2 text-center text-xs">
            <div>
                <p class="text-slate-400">Pemasok / Pengirim,</p>
                <br><br><br>
                <p class="font-bold text-slate-800">( {{ $masuk->pemasok->nama_pemasok ?? 'Kurir' }} )</p>
            </div>
            <div>
                <p class="text-slate-400">Petugas Gudang CV Xentra,</p>
                <br><br><br>
                <p class="font-bold text-slate-800">( {{ $masuk->user->name ?? 'Budi Santoso' }} )</p>
            </div>
        </div>
    </div>

</div>
@endsection
