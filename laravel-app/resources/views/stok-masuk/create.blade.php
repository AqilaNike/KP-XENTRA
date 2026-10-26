@extends('layouts.app')

@section('title', 'Input Stok Masuk')
@section('header_title', 'Form Penerimaan Stok Masuk (Inbound)')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{
    selectedBarang: '{{ request('kode_barang', '') }}',
    currentStock: 0,
    unit: 'Unit',
    jumlah: 1,
    barangData: {
        @foreach($barangList as $b)
            '{{ $b->kode_barang }}': {
                nama: '{{ addslashes($b->nama_barang) }}',
                stok: {{ $b->stok }},
                satuan: '{{ $b->satuan }}',
                harga: {{ $b->harga }}
            },
        @endforeach
    },
    init() {
        if (this.selectedBarang && this.barangData[this.selectedBarang]) {
            this.updateSelected();
        }
    },
    updateSelected() {
        const item = this.barangData[this.selectedBarang];
        if (item) {
            this.currentStock = item.stok;
            this.unit = item.satuan;
        } else {
            this.currentStock = 0;
            this.unit = 'Unit';
        }
    }
}">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('stok-masuk.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-600 hover:text-emerald-600">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Riwayat Stok Masuk</span>
        </a>
        <span class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">
            {{ $kodeMasuk }}
        </span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <form action="{{ route('stok-masuk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                <!-- Kode Masuk (Auto) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        No. Transaksi Masuk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="kode_masuk" value="{{ old('kode_masuk', $kodeMasuk) }}" required readonly
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-mono font-bold text-emerald-800 focus:outline-none cursor-not-allowed">
                </div>

                <!-- Tanggal Masuk -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Tanggal Penerimaan <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <!-- Pilih Pemasok -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Pemasok / Supplier <span class="text-red-500">*</span>
                </label>
                <select name="kode_pemasok" required
                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">-- Pilih Pemasok Resmi --</option>
                    @foreach($pemasokList as $p)
                        <option value="{{ $p->kode_pemasok }}" {{ old('kode_pemasok') == $p->kode_pemasok ? 'selected' : '' }}>
                            [{{ $p->kode_pemasok }}] {{ $p->nama_pemasok }} - {{ $p->alamat ?? 'Palembang' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Pilih Barang -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Pilih Barang / Sparepart <span class="text-red-500">*</span>
                </label>
                <select name="kode_barang" x-model="selectedBarang" @change="updateSelected()" required
                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">-- Pilih Barang dari Master Data --</option>
                    @foreach($barangList as $b)
                        <option value="{{ $b->kode_barang }}">
                            [{{ $b->kode_barang }}] {{ $b->nama_barang }} (Stok Saat Ini: {{ $b->stok }} {{ $b->satuan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Live Calculation Stock Badge -->
            <div x-show="selectedBarang" x-cloak class="p-4 rounded-xl bg-emerald-50/60 border border-emerald-200">
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-500 block">Stok Saat Ini</span>
                        <span class="text-lg font-bold text-slate-700 font-mono" x-text="currentStock + ' ' + unit"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-emerald-600 block">Jumlah Masuk</span>
                        <span class="text-lg font-bold text-emerald-600 font-mono" x-text="'+' + (jumlah || 0) + ' ' + unit"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-blue-600 block">Estimasi Stok Akhir</span>
                        <span class="text-lg font-black text-blue-700 font-mono" x-text="(parseInt(currentStock) + parseInt(jumlah || 0)) + ' ' + unit"></span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Jumlah -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Jumlah Masuk <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="jumlah" x-model="jumlah" value="{{ old('jumlah', 1) }}" min="1" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-base font-mono font-bold text-emerald-700 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <!-- Keterangan / No. Surat Jalan -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Keterangan / No. Surat Jalan
                    </label>
                    <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                           placeholder="Contoh: SJ-2026/XEN/091 - Invoice Pabrikan">
                </div>
            </div>

            <!-- Field Unggah Foto Bukti Invoice -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Unggah Bukti Invoice / Surat Penerimaan
                </label>
                <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-5 bg-gray-50 hover:bg-gray-100 transition-all text-center cursor-pointer group"
                     x-data="{ invoiceFile: '', previewUrl: '' }">
                    <input type="file" 
                           name="bukti_invoice" 
                           id="bukti_invoice"
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           @change="
                               const f = $event.target.files[0];
                               if(f) {
                                   if(f.size > 10 * 1024 * 1024) {
                                       alert('Ukuran file melebihi 10 MB!');
                                       $event.target.value = '';
                                       invoiceFile = '';
                                       previewUrl = '';
                                       return;
                                   }
                                   invoiceFile = f.name + ' (' + (f.size / (1024*1024)).toFixed(2) + ' MB)';
                                   previewUrl = URL.createObjectURL(f);
                               } else {
                                   invoiceFile = '';
                                   previewUrl = '';
                               }
                           "
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="flex flex-col items-center justify-center space-y-2 py-1">
                        <template x-if="!previewUrl">
                            <div class="w-12 h-12 rounded-full bg-slate-200/80 text-slate-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                                <i data-lucide="camera" class="w-6 h-6"></i>
                            </div>
                        </template>
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="Preview Bukti" class="h-28 w-auto object-contain rounded-lg border border-slate-300 shadow-xs mb-1">
                        </template>
                        <div>
                            <p class="text-xs font-semibold text-slate-700">
                                Klik untuk mengunggah foto bukti invoice (JPG / PNG / WEBP)
                            </p>
                            <p class="text-[11px] text-slate-400 mt-0.5" x-show="!invoiceFile">
                                Format: JPG, PNG, WEBP (Kapasitas Maksimal hingga 10 MB)
                            </p>
                            <p class="text-xs font-bold text-emerald-700 font-mono mt-1" x-show="invoiceFile" x-text="'File terpilih: ' + invoiceFile"></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('stok-masuk.index') }}" 
                   class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold shadow-md shadow-emerald-600/30 flex items-center space-x-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan & Tambah Stok</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
