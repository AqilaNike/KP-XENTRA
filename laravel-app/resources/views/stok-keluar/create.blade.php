@extends('layouts.app')

@section('title', 'Input Stok Keluar')
@section('header_title', 'Form Pengeluaran Stok Barang (Outbound)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    pelanggan: '',
    tanggal: '{{ date('Y-m-d') }}',
    items: [
        { kode_barang: '', jumlah: 1 }
    ],
    barangCatalog: {
        @foreach($barangList as $b)
            '{{ $b->kode_barang }}': {
                nama: '{{ addslashes($b->nama_barang) }}',
                stok: {{ $b->stok }},
                satuan: '{{ $b->satuan }}',
                harga: {{ $b->harga }}
            },
        @endforeach
    },
    addItem() {
        this.items.push({ kode_barang: '', jumlah: 1 });
    },
    removeItem(index) {
        if (this.items.length > 1) {
            this.items.splice(index, 1);
        }
    },
    getItemStock(kode) {
        return this.barangCatalog[kode] ? this.barangCatalog[kode].stok : 0;
    },
    getItemUnit(kode) {
        return this.barangCatalog[kode] ? this.barangCatalog[kode].satuan : 'Unit';
    },
    isInsufficient(item) {
        if (!item.kode_barang) return false;
        const available = this.getItemStock(item.kode_barang);
        return item.jumlah > available;
    },
    hasAnyError() {
        return this.items.some(item => this.isInsufficient(item) || !item.kode_barang || item.jumlah <= 0);
    }
}">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('stok-keluar.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-600 hover:text-amber-600">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Riwayat Pengeluaran</span>
        </a>
        <span class="text-xs font-mono font-bold text-amber-800 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200">
            {{ $kodeKeluar }}
        </span>
    </div>

    <!-- Alert Box if Insufficient -->
    <div x-show="items.some(item => isInsufficient(item))" x-cloak
         class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-start space-x-3 shadow-xs">
        <i data-lucide="alert-octagon" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"></i>
        <div>
            <h4 class="font-bold text-sm text-red-700">Peringatan: Stok Barang Tidak Mencukupi!</h4>
            <p class="text-xs text-red-600 mt-0.5">
                Jumlah pengeluaran yang dimasukkan melebihi sisa fisik stok di gudang. Silakan kurangi jumlah atau lakukan stok masuk terlebih dahulu.
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <form action="{{ route('stok-keluar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                <!-- Kode Keluar (Auto) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        No. Transaksi Keluar <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="kode_keluar" value="{{ old('kode_keluar', $kodeKeluar) }}" required readonly
                           class="w-full bg-slate-100 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-mono font-bold text-amber-800 focus:outline-none cursor-not-allowed">
                </div>

                <!-- Tanggal Keluar -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Tanggal Pengeluaran <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_keluar" value="{{ old('tanggal_keluar', date('Y-m-d')) }}" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 focus:outline-none">
                </div>
            </div>

            <!-- Pilih Pelanggan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Pelanggan / Mitra Laundry / Lokasi Instalasi <span class="text-red-500">*</span>
                </label>
                <select name="kode_pelanggan" required
                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 focus:outline-none">
                    <option value="">-- Pilih Pelanggan / Mitra CV Xentra --</option>
                    @foreach($pelangganList as $p)
                        <option value="{{ $p->kode_pelanggan }}" {{ old('kode_pelanggan') == $p->kode_pelanggan ? 'selected' : '' }}>
                            [{{ $p->kode_pelanggan }}] {{ $p->nama_pelanggan }} &bull; {{ $p->alamat ?? 'Palembang' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Keterangan / Referensi Proyek -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Keterangan Proyek / No. Surat Jalan / Teknisi
                </label>
                <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                       class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 focus:outline-none"
                       placeholder="Contoh: Instalasi 3 Unit Washer & Dryer Laundry Express KM 9">
            </div>

            <!-- Field Unggah Foto Bukti Surat Jalan / Serah Terima -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Unggah Bukti Surat Jalan / Tanda Terima (Opsional)
                </label>
                <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-5 bg-gray-50 hover:bg-gray-100 transition-all text-center cursor-pointer group"
                     x-data="{ keluarFile: '', previewUrl: '' }">
                    <input type="file" 
                           name="foto_bukti" 
                           id="foto_bukti"
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           @change="
                               const f = $event.target.files[0];
                               if(f) {
                                   if(f.size > 10 * 1024 * 1024) {
                                       alert('Ukuran file melebihi 10 MB!');
                                       $event.target.value = '';
                                       keluarFile = '';
                                       previewUrl = '';
                                       return;
                                   }
                                   keluarFile = f.name + ' (' + (f.size / (1024*1024)).toFixed(2) + ' MB)';
                                   previewUrl = URL.createObjectURL(f);
                               } else {
                                   keluarFile = '';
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
                                Klik untuk mengunggah foto bukti serah terima / surat jalan (JPG / PNG / WEBP)
                            </p>
                            <p class="text-[11px] text-slate-400 mt-0.5" x-show="!keluarFile">
                                Format: JPG, PNG, WEBP (Kapasitas Maksimal hingga 10 MB)
                            </p>
                            <p class="text-xs font-bold text-amber-700 font-mono mt-1" x-show="keluarFile" x-text="'File terpilih: ' + keluarFile"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rincian Item Barang Keluar -->
            <div class="space-y-3 pt-2">
                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center space-x-2">
                        <i data-lucide="boxes" class="w-4 h-4 text-amber-600"></i>
                        <span>Daftar Barang yang Dikeluarkan</span>
                    </h3>
                    <button type="button" @click="addItem()" 
                            class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold hover:bg-amber-100 transition-colors">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Item</span>
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-4 rounded-xl border transition-all"
                             :class="isInsufficient(item) ? 'bg-red-50/50 border-red-300 ring-1 ring-red-300' : 'bg-slate-50 border-slate-200'">
                            
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
                                
                                <!-- Pilih Barang -->
                                <div class="sm:col-span-7">
                                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">
                                        Pilih Barang <span class="text-red-500">*</span>
                                    </label>
                                    <select :name="'items[' + index + '][kode_barang]'" x-model="item.kode_barang" required
                                            class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-500">
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barangList as $b)
                                            <option value="{{ $b->kode_barang }}">
                                                [{{ $b->kode_barang }}] {{ $b->nama_barang }} (Tersedia: {{ $b->stok }} {{ $b->satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                    
                                    <!-- Stock Status Pill -->
                                    <div x-show="item.kode_barang" class="mt-1 flex items-center space-x-2 text-xs">
                                        <span class="text-slate-500">Stok Gudang:</span>
                                        <span class="font-mono font-bold" 
                                              :class="getItemStock(item.kode_barang) === 0 ? 'text-red-600' : 'text-slate-800'"
                                              x-text="getItemStock(item.kode_barang) + ' ' + getItemUnit(item.kode_barang)"></span>
                                    </div>
                                </div>

                                <!-- Jumlah Keluar -->
                                <div class="sm:col-span-4">
                                    <label class="block text-[11px] font-bold uppercase text-slate-500 mb-1">
                                        Jumlah Keluar <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="number" :name="'items[' + index + '][jumlah]'" x-model.number="item.jumlah" min="1" required
                                               class="w-full bg-white border rounded-xl px-3 py-2 text-sm font-mono font-bold focus:outline-none focus:ring-2"
                                               :class="isInsufficient(item) ? 'border-red-400 text-red-700 focus:ring-red-500 bg-red-50' : 'border-slate-300 text-slate-800 focus:ring-amber-500'">
                                    </div>

                                    <!-- Warning Message if exceeds stock -->
                                    <div x-show="isInsufficient(item)" class="text-[11px] font-bold text-red-600 mt-1 flex items-center space-x-1">
                                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                                        <span>Stok kurang! Max: <span x-text="getItemStock(item.kode_barang)"></span></span>
                                    </div>
                                    <div x-show="!isInsufficient(item) && item.kode_barang" class="text-[10px] text-slate-400 mt-1">
                                        Sisa: <strong class="text-slate-600 font-mono" x-text="(getItemStock(item.kode_barang) - (item.jumlah || 0)) + ' ' + getItemUnit(item.kode_barang)"></strong>
                                    </div>
                                </div>

                                <!-- Action Remove -->
                                <div class="sm:col-span-1 pt-6 text-right sm:text-center">
                                    <button type="button" @click="removeItem(index)" x-show="items.length > 1"
                                            class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Baris">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Submit Section -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <div class="text-xs text-slate-500">
                    <span class="font-bold text-amber-700">Validasi RBAC:</span> Stok akan diverifikasi dan dikurangi secara atomik.
                </div>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('stok-keluar.index') }}" 
                       class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit" :disabled="hasAnyError()"
                            class="px-6 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-500 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-bold shadow-md shadow-amber-600/30 flex items-center space-x-2 transition-all">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Proses Pengeluaran Stok</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>
@endsection
