@extends('layouts.app')

@section('title', 'Input Stok Masuk')
@section('header_title', 'Form Penerimaan Stok Masuk (Inbound)')

@section('content')
@php
    $stokMasukBarangData = $barangList->mapWithKeys(fn ($b) => [
        $b->kode_barang => [
            'nama' => $b->nama_barang,
            'stok' => $b->stok,
            'satuan' => $b->satuan,
            'harga' => (float) $b->harga,
        ],
    ])->all();
@endphp
@push('scripts')
<script src="{{ asset('js/proof-camera.js') }}"></script>
<script>
    window.stokMasukBarangData = @js($stokMasukBarangData);
    window.stokMasukSelectedBarang = @js(request('kode_barang', ''));
</script>
@endpush
<div class="max-w-3xl mx-auto space-y-6" x-data="{
    selectedBarang: window.stokMasukSelectedBarang,
    currentStock: 0,
    unit: 'Unit',
    jumlah: 1,
    barangData: window.stokMasukBarangData,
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
                <div x-data="proofCamera()" class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <input type="file" name="bukti_invoice" id="bukti_invoice" accept="image/jpeg,image/png,image/jpg,image/webp"
                           x-ref="fileInput" @change="selectFile($event)" class="sr-only">
                    <video x-ref="cameraPreview" x-show="cameraOpen" autoplay playsinline muted
                           class="mb-3 max-h-80 w-full rounded-lg bg-black object-contain"></video>
                    <img x-show="!cameraOpen && previewUrl" :src="previewUrl" alt="Pratinjau bukti invoice"
                         class="mb-3 max-h-80 w-full rounded-lg bg-slate-900 object-contain">
                    <p x-show="selectedFileName" x-text="'File bukti: ' + selectedFileName"
                       class="mb-3 break-all text-xs font-semibold text-emerald-700"></p>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" x-show="!cameraOpen" @click="startCamera($refs.cameraPreview)"
                                class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                            <span x-text="previewUrl ? 'Ambil Ulang Foto' : 'Buka Kamera'"></span>
                        </button>
                        <button type="button" x-show="cameraOpen" @click="capturePhoto($refs.cameraPreview, $refs.fileInput)"
                                class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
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
