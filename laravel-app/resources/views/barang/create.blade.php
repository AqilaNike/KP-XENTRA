@extends('layouts.app')

@section('title', 'Tambah Master Barang Baru')
@section('header_title', 'Tambah Master Barang Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <a href="{{ route('barang.index') }}" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-600 hover:text-blue-600">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Master Data</span>
        </a>
        <span class="text-xs text-slate-400">Form Pendaftaran Barang CV Xentra</span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <form action="{{ route('barang.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                <!-- Kode Barang (Auto) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kode Barang <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', $suggestedCode) }}" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-mono font-bold text-blue-700 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none uppercase"
                           placeholder="BRG-001">
                    <p class="text-[11px] text-slate-400 mt-1">Dibuat otomatis oleh sistem, dapat disesuaikan jika perlu.</p>
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Kategori Barang <span class="text-red-500">*</span>
                    </label>
                    <input list="category-options" name="kategori" value="{{ old('kategori') }}" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                           placeholder="Pilih atau ketik kategori baru...">
                    <datalist id="category-options">
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}"></option>
                        @endforeach
                        <option value="Mesin Cuci Komersial"></option>
                        <option value="Mesin Pengering"></option>
                        <option value="Suku Cadang & Sparepart"></option>
                        <option value="Deterjen & Kimia Laundry"></option>
                    </datalist>
                </div>
            </div>

            <!-- Nama Barang -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Nama Barang & Komponen <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required
                       class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="Contoh: Mesin Cuci Maytag MDG20PN Front Load 10.5 Kg">
            </div>

            <!-- Spesifikasi -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Spesifikasi Teknis
                </label>
                <textarea name="spesifikasi" rows="2"
                          class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                          placeholder="Kapasitas, voltase, daya listrik, atau nomor part pabrikan...">{{ old('spesifikasi') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Satuan -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Satuan <span class="text-red-500">*</span>
                    </label>
                    <select name="satuan" required
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="Unit" {{ old('satuan') == 'Unit' ? 'selected' : '' }}>Unit</option>
                        <option value="Pcs" {{ old('satuan') == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                        <option value="Set" {{ old('satuan') == 'Set' ? 'selected' : '' }}>Set</option>
                        <option value="Liter" {{ old('satuan') == 'Liter' ? 'selected' : '' }}>Liter</option>
                        <option value="Jerigen" {{ old('satuan') == 'Jerigen' ? 'selected' : '' }}>Jerigen</option>
                        <option value="Roll" {{ old('satuan') == 'Roll' ? 'selected' : '' }}>Roll</option>
                    </select>
                </div>

                <!-- Harga Satuan -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Harga Satuan (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" step="0.01" name="harga" value="{{ old('harga', 0) }}" min="0" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-mono text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- Stok Awal -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Stok Fisik Awal <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-mono text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- Batas Minimum -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Batas Minimum <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="batas_minimum" value="{{ old('batas_minimum', 5) }}" min="0" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm font-mono text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('barang.index') }}" 
                   class="px-5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold shadow-md shadow-blue-600/30 flex items-center space-x-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Master Barang</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
