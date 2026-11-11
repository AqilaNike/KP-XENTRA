@extends('layouts.app')

@section('title', 'Data Pemasok')
@section('header_title', 'Data Master Pemasok / Supplier')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
        {{ $pemasokList->total() }} Pemasok Terdaftar
    </span>
@endsection

@section('content')
@php
    $pemasokEditData = $pemasokList->getCollection()->mapWithKeys(fn ($p) => [
        $p->id => [
            'kode' => $p->kode_pemasok,
            'nama' => $p->nama_pemasok,
            'kontak' => $p->kontak,
            'alamat' => $p->alamat,
            'keterangan' => $p->keterangan ?? '',
        ],
    ])->all();
@endphp
@push('scripts')
<script>
    window.pemasokEditData = @js($pemasokEditData);
</script>
@endpush
<div class="space-y-6" x-data="{
    createModal: false,
    editModal: false,
    activePemasok: {},
    openPemasok(id) {
        this.activePemasok = window.pemasokEditData[id];
        this.editModal = true;
    }
}">

    <!-- Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('pemasok.index') }}" method="GET" class="relative flex-1 max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <i data-lucide="search" class="w-4 h-4"></i>
            </div>
            <input type="text" name="search" value="{{ $search }}" 
                   placeholder="Cari kode, nama pemasok, kontak..."
                   class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:bg-white transition-all">
        </form>

        <button @click="createModal = true" 
                class="inline-flex items-center space-x-1.5 px-4 py-2.5 rounded-xl bg-[#dc2626] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-red-600/30 transition-all flex-shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Pemasok Baru</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2">Kode Pemasok</th>
                        <th class="border border-gray-300 px-4 py-2">Nama Perusahaan / Pemasok</th>
                        <th class="border border-gray-300 px-4 py-2">Kontak / Telepon</th>
                        <th class="border border-gray-300 px-4 py-2">Alamat Gudang / Kantor</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Total Pengiriman</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pemasokList as $p)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="border border-gray-300 px-4 py-2 font-mono font-bold text-xs text-slate-800">
                                {{ $p->kode_pemasok }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 font-bold text-slate-800">
                                {{ $p->nama_pemasok }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs font-mono text-slate-600">
                                {{ $p->kontak ?? '-' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs text-slate-600 max-w-xs truncate">
                                {{ $p->alamat ?? '-' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center font-mono text-xs">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 font-bold text-slate-700">
                                    {{ $p->stok_masuk_count }} Faktur
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <div class="inline-flex items-center space-x-1.5">
                                    <button @click="openPemasok({{ $p->id }})"
                                            class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-800 transition-colors" title="Edit">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('pemasok.destroy', $p->kode_pemasok) }}" method="POST"
                                          onsubmit="return confirm('Hapus data pemasok ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-800 transition-colors" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                Tidak ada data pemasok yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pemasokList->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $pemasokList->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Pemasok -->
    <div x-show="createModal" @click.away="createModal = false" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-base">Tambah Pemasok Baru</h3>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form action="{{ route('pemasok.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kode Pemasok</label>
                    <input type="text" name="kode_pemasok" value="{{ $suggestedCode }}" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm font-mono font-bold text-slate-800 uppercase">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Pemasok / Perusahaan <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pemasok" required placeholder="PT / CV Supplier"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-400">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kontak / Telepon</label>
                    <input type="text" name="kontak" placeholder="0812-xxxx-xxxx / (021) xxx"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-400">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Kantor / Gudang</label>
                    <textarea name="alamat" rows="2" placeholder="Kota / Alamat lengkap"
                              class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-400"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Keterangan / Catatan Pemasok</label>
                    <textarea name="keterangan" rows="2" placeholder="Informasi tempo pembayaran, garansi, lead time..."
                              class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-400"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-slate-800 hover:bg-slate-700 text-white rounded-xl shadow-md">Simpan Pemasok</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Pemasok -->
    <div x-show="editModal" @click.away="editModal = false" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-base">Edit Pemasok</h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form :action="'{{ url('/pemasok') }}/' + activePemasok.kode" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Kode Pemasok (Terkunci)</label>
                    <input type="text" :value="activePemasok.kode" disabled
                           class="w-full bg-slate-100 border border-slate-200 rounded-xl px-3 py-2 text-sm font-mono font-bold text-slate-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Pemasok <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pemasok" x-model="activePemasok.nama" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-400">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kontak / Telepon</label>
                    <input type="text" name="kontak" x-model="activePemasok.kontak"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-400">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Kantor / Gudang</label>
                    <textarea name="alamat" rows="2" x-model="activePemasok.alamat"
                              class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-400"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Keterangan / Catatan Pemasok</label>
                    <textarea name="keterangan" rows="2" x-model="activePemasok.keterangan" placeholder="Informasi tempo pembayaran, garansi, lead time..."
                              class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-400"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-slate-800 hover:bg-slate-700 text-white rounded-xl shadow-md">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
