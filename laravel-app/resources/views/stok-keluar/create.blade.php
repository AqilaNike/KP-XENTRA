@extends('layouts.app')

@section('title', 'Input Stok Keluar')
@section('header_title', 'Form Pengeluaran Stok Barang (Outbound)')

@section('content')
@php
    $stokKeluarBarangData = $barangList->mapWithKeys(fn ($b) => [
        $b->kode_barang => [
            'nama' => $b->nama_barang,
            'stok' => $b->stok,
            'satuan' => $b->satuan,
        ],
    ])->all();
@endphp
@push('scripts')
<script src="{{ asset('js/proof-camera.js') }}"></script>
<script>
    window.stokKeluarBarangData = @js($stokKeluarBarangData);
</script>
@endpush
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    pelanggan: '',
    items: [
        { kode_barang: '', jumlah: 1 }
    ],
    barangCatalog: window.stokKeluarBarangData,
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
                <select name="kode_pelanggan" x-model="pelanggan" required
                        class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-amber-500 focus:outline-none">
                    <option value="">-- Pilih Pelanggan / Mitra CV Xentra --</option>
                    <option value="UMUM" {{ old('kode_pelanggan') == 'UMUM' ? 'selected' : '' }}>
                        [UMUM] Pelanggan Umum (Non-Member)
                    </option>
                    @foreach($pelangganList as $p)
                        <option value="{{ $p->kode_pelanggan }}" {{ old('kode_pelanggan') == $p->kode_pelanggan ? 'selected' : '' }}>
                            [{{ $p->kode_pelanggan }}] {{ $p->nama_pelanggan }} &bull; {{ $p->alamat ?? 'Palembang' }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1.5 text-xs text-slate-500">Pilih opsi <strong>[UMUM] Pelanggan Umum (Non-Member)</strong> untuk transaksi pelanggan umum / non-member.</p>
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
                <div x-data="proofCamera()" class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <input type="file" name="foto_bukti" id="foto_bukti" accept="image/jpeg,image/png,image/jpg,image/webp"
                           x-ref="fileInput" @change="selectFile($event)" class="sr-only">
                    <video x-ref="cameraPreview" x-show="cameraOpen" autoplay playsinline muted
                           class="mb-3 max-h-80 w-full rounded-lg bg-black object-contain"></video>
                    <img x-show="!cameraOpen && previewUrl" :src="previewUrl" alt="Pratinjau bukti surat jalan"
                         class="mb-3 max-h-80 w-full rounded-lg bg-slate-900 object-contain">
                    <p x-show="selectedFileName" x-text="'File bukti: ' + selectedFileName"
                       class="mb-3 break-all text-xs font-semibold text-amber-700"></p>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" x-show="!cameraOpen" @click="startCamera($refs.cameraPreview)"
                                class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                            <span x-text="previewUrl ? 'Ambil Ulang Foto' : 'Buka Kamera'"></span>
                        </button>
                        <button type="button" x-show="cameraOpen" @click="capturePhoto($refs.cameraPreview, $refs.fileInput)"
                                class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                            Ambil Foto
                        </button>
                        <button type="button" x-show="cameraOpen" @click="switchCamera($refs.cameraPreview)"
                                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            Ganti Kamera Depan/Belakang
                        </button>
                        <button type="button" x-show="cameraOpen" @click="stopCamera()"
                                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            Tutup Kamera
                        </button>
                        <button type="button" @click="$refs.fileInput.click()"
                                class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            Pilih File
                        </button>
                        <button type="button" x-show="selectedFileName" @click="clearSelection($refs.fileInput)"
                                class="rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">
                            Hapus Foto
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-slate-500">Arahkan kamera ke bukti, lalu ambil foto. Maksimal 10 MB.</p>
                    <p x-show="cameraError" x-text="cameraError" role="alert"
                       class="mt-2 rounded-lg bg-red-50 p-2 text-sm text-red-700"></p>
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
