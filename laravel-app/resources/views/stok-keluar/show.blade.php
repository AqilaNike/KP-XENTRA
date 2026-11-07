@extends('layouts.app')

@section('title', 'Faktur Pengeluaran: ' . $keluar->kode_keluar)
@section('header_title', 'Faktur Pengeluaran / Surat Jalan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('stok-keluar.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-600 hover:text-amber-600">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Riwayat Pengeluaran</span>
        </a>
        <button onclick="window.print()" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
            <i data-lucide="printer" class="w-3.5 h-3.5"></i>
            <span>Cetak Surat Jalan</span>
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
        <!-- Header -->
        <div class="text-center border-b border-slate-200 pb-5">
            <h2 class="text-base font-extrabold text-slate-800 tracking-tight">CV XENTRA MESIN LAUNDRY PALEMBANG</h2>
            <p class="text-xs text-slate-500 mt-0.5">Surat Jalan & Pengeluaran Stok Barang (Delivery Order)</p>
            <div class="mt-3 inline-block font-mono text-sm font-bold px-3 py-1 bg-amber-50 text-amber-800 border border-amber-200 rounded-lg">
                {{ $keluar->kode_keluar }}
            </div>
        </div>

        <!-- Meta Details -->
        <div class="grid grid-cols-2 gap-4 text-xs">
            <div>
                <span class="text-slate-400 block">Tujuan Pengiriman / Pelanggan:</span>
                <span class="font-bold text-slate-800 text-sm block">{{ $keluar->pelanggan->nama_pelanggan ?? $keluar->kode_pelanggan }}</span>
                <span class="text-slate-500 font-mono">{{ $keluar->kode_pelanggan }} &bull; {{ $keluar->pelanggan->kontak ?? '-' }}</span>
                <p class="text-slate-600 mt-1">{{ $keluar->pelanggan->alamat ?? 'Palembang' }}</p>
            </div>
            <div class="text-right">
                <span class="text-slate-400 block">Tanggal Pengeluaran:</span>
                <span class="font-bold text-slate-800 text-sm block">{{ $keluar->tanggal_keluar ? $keluar->tanggal_keluar->format('d F Y') : '-' }}</span>
                <span class="text-slate-500">Admin Penginput: {{ $keluar->user->name ?? 'Admin' }}</span>
            </div>
        </div>

        <!-- Detail Items Table -->
        <div class="border border-slate-200 rounded-xl overflow-hidden">
            <table class="w-full text-left text-xs border-collapse border border-gray-400">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2" width="5%">No</th>
                        <th class="border border-gray-300 px-4 py-2">Kode Barang</th>
                        <th class="border border-gray-300 px-4 py-2">Nama Barang & Komponen</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Satuan</th>
                        <th class="border border-gray-300 px-4 py-2 text-right">Jumlah Dikeluarkan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($keluar->details as $idx => $d)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2 text-slate-400">{{ $idx + 1 }}</td>
                            <td class="border border-gray-300 px-4 py-2 font-mono font-bold text-blue-700">{{ $d->kode_barang }}</td>
                            <td class="border border-gray-300 px-4 py-2 font-semibold text-slate-800">{{ $d->barang->nama_barang ?? '-' }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-center text-slate-600">{{ $d->barang->satuan ?? 'Unit' }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-right font-mono font-bold text-amber-700 text-sm">
                                -{{ $d->jumlah }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 font-bold">
                    <tr>
                        <td colspan="4" class="border border-gray-300 px-4 py-2 text-right text-slate-600">Total Unit Terkirim:</td>
                        <td class="border border-gray-300 px-4 py-2 text-right font-mono text-amber-800 text-sm">
                            {{ $keluar->details->sum('jumlah') }} Unit
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="border border-gray-300 px-4 py-2 text-right text-slate-600">Subtotal:</td>
                        <td class="border border-gray-300 px-4 py-2 text-right font-mono text-slate-800">
                            Rp {{ number_format((float) $keluar->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="border border-gray-300 px-4 py-2 text-right text-slate-600">
                            Potongan ({{ number_format((float) $keluar->potongan_persen, 2) }}%):
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-right font-mono text-slate-800">
                            - Rp {{ number_format((float) $keluar->potongan, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="4" class="border border-gray-300 px-4 py-2 text-right text-slate-900">Total Tagihan:</td>
                        <td class="border border-gray-300 px-4 py-2 text-right font-mono text-slate-900">
                            Rp {{ number_format((float) $keluar->total, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Keterangan -->
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs">
            <span class="font-bold text-slate-700 block mb-1">Keterangan / Referensi Pengiriman:</span>
            <p class="text-slate-600">{{ $keluar->keterangan ?? 'Tidak ada catatan khusus.' }}</p>
        </div>

        <!-- Foto Bukti Pengeluaran / Surat Jalan -->
        <div class="p-4 rounded-xl border border-slate-200 bg-white" x-data="{ zoomModal: false }">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center space-x-1.5">
                    <i data-lucide="image" class="w-4 h-4 text-amber-600"></i>
                    <span>Lampiran Foto Bukti Serah Terima / Surat Jalan</span>
                </span>
                @if($keluar->foto_bukti)
                    <button type="button" @click="zoomModal = true" class="text-[11px] font-semibold text-amber-700 hover:underline print:hidden flex items-center space-x-1">
                        <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i>
                        <span>Perbesar Foto</span>
                    </button>
                @endif
            </div>

            @if($keluar->foto_bukti)
                <div class="mt-2 flex flex-col items-center">
                    <img src="{{ asset($keluar->foto_bukti) }}" 
                         alt="Bukti Surat Jalan {{ $keluar->kode_keluar }}" 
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
                        <img src="{{ asset($keluar->foto_bukti) }}" 
                             alt="Bukti Pengeluaran Penuh" 
                             class="max-h-[80vh] w-auto object-contain rounded-lg">
                        <p class="text-xs text-slate-500 mt-2 font-mono">Lampiran: {{ $keluar->kode_keluar }}</p>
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
        <div class="pt-6 border-t border-slate-200 grid grid-cols-3 text-center text-xs">
            <div>
                <p class="text-slate-400">Penerima Barang,</p>
                <br><br><br>
                <p class="font-bold text-slate-800">( {{ $keluar->pelanggan->nama_pelanggan ?? 'Pelanggan' }} )</p>
            </div>
            <div>
                <p class="text-slate-400">Sopir / Teknisi Pengantar,</p>
                <br><br><br>
                <p class="font-bold text-slate-800">( .............................. )</p>
            </div>
            <div>
                <p class="text-slate-400">Admin Gudang CV Xentra,</p>
                <br><br><br>
                <p class="font-bold text-slate-800">( {{ $keluar->user->name ?? 'Budi Santoso' }} )</p>
            </div>
        </div>
    </div>

</div>
@endsection
