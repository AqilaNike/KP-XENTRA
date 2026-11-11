@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('header_title', 'Data Pelanggan & Mitra Laundry')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
        {{ $pelangganList->total() }} Pelanggan / Mitra Terdata
    </span>
@endsection

@section('content')
@php
    $pelangganEditData = $pelangganList->getCollection()->mapWithKeys(fn ($p) => [
        $p->id => [
            'kode' => $p->kode_pelanggan,
            'nama' => $p->nama_pelanggan,
            'kontak' => $p->kontak,
            'tanggal_join' => $p->tanggal_join ? $p->tanggal_join->format('Y-m-d') : '',
            'alamat' => $p->alamat,
            'status_member' => $p->status_member,
            'potongan_persen' => (float) $p->potongan_persen,
        ],
    ])->all();
@endphp
@push('scripts')
<script>
    window.pelangganEditData = @js($pelangganEditData);
</script>
@endpush
<div class="space-y-6" x-data="{
    createModal: false,
    editModal: false,
    activePelanggan: {},
    newStatusMember: 'Non-member',
    openPelanggan(id) {
        this.activePelanggan = window.pelangganEditData[id];
        this.editModal = true;
    }
}">

    <!-- Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('pelanggan.index') }}" method="GET" class="relative flex-1 max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                <i data-lucide="search" class="w-4 h-4"></i>
            </div>
            <input type="text" name="search" value="{{ $search }}" 
                   placeholder="Cari kode, nama pelanggan, kontak, alamat..."
                   class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all">
        </form>

        <button @click="createModal = true" 
                class="inline-flex items-center space-x-1.5 px-4 py-2.5 rounded-xl bg-[#dc2626] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-red-600/30 transition-all flex-shrink-0">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pelanggan Baru</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2">Kode Pelanggan</th>
                        <th class="border border-gray-300 px-4 py-2">Nama Pelanggan / Usaha</th>
                        <th class="border border-gray-300 px-4 py-2">Kontak / HP</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Status</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Tanggal Join</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Potongan (%)</th>
                        <th class="border border-gray-300 px-4 py-2">Alamat Outlet / Workshop</th>
                        <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pelangganList as $p)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="border border-gray-300 px-4 py-2 font-mono font-bold text-xs text-slate-800">
                                {{ $p->kode_pelanggan }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 font-bold text-slate-800">
                                {{ $p->nama_pelanggan }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs font-mono text-slate-600">
                                {{ $p->kontak ?? '-' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center text-xs">
                                {{ $p->status_member }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center text-xs font-mono text-slate-700 whitespace-nowrap">
                                {{ $p->tanggal_join ? $p->tanggal_join->format('d/m/Y') : '-' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center text-xs font-mono text-slate-700">
                                {{ number_format((float) $p->potongan_persen, 2) }}%
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-xs text-slate-600 max-w-xs truncate">
                                {{ $p->alamat ?? '-' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                <div class="inline-flex items-center space-x-1.5">
                                    <button @click="openPelanggan({{ $p->id }})"
                                            class="p-1.5 rounded-lg bg-slate-100 hover:bg-amber-100 text-slate-600 hover:text-amber-600 transition-colors" title="Edit">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('pelanggan.destroy', $p->kode_pelanggan) }}" method="POST"
                                          onsubmit="return confirm('Hapus data pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-slate-100 hover:bg-red-100 text-slate-600 hover:text-red-600 transition-colors" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                Tidak ada data pelanggan yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pelangganList->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $pelangganList->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Tambah Pelanggan -->
    <div x-show="createModal" @click.away="createModal = false" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-base">Tambah Pelanggan Baru</h3>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form action="{{ route('pelanggan.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kode Pelanggan</label>
                    <input type="text" name="kode_pelanggan" value="{{ $suggestedCode }}" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm font-mono font-bold text-slate-800 uppercase">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Pelanggan / Usaha <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pelanggan" required placeholder="Contoh: Fresh Laundry Palembang"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kontak / Telepon</label>
                    <input type="text" name="kontak" placeholder="0813-xxxx-xxxx"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Status Pelanggan</label>
                    <select name="status_member" x-model="newStatusMember" required
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800">
                        <option value="Non-member">Non-member</option>
                        <option value="Member">Member</option>
                    </select>
                </div>
                <div x-show="newStatusMember === 'Member'">
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Tanggal Join</label>
                    <input type="date" name="tanggal_join" value="{{ date('Y-m-d') }}"
                           :required="newStatusMember === 'Member'" :disabled="newStatusMember !== 'Member'"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-slate-400">
                </div>
                <div x-show="newStatusMember === 'Member'">
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Potongan (%)</label>
                    <input type="number" name="potongan_persen" value="10" min="0" max="100" step="0.01"
                           :required="newStatusMember === 'Member'" :disabled="newStatusMember !== 'Member'"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Outlet / Domisili</label>
                    <textarea name="alamat" rows="2" placeholder="Jl. Jenderal Sudirman No. 12, Palembang"
                              class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-[#dc2626] hover:bg-red-700 text-white rounded-xl shadow-md">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Pelanggan -->
    <div x-show="editModal" @click.away="editModal = false" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-base">Edit Pelanggan</h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form :action="'{{ url('/pelanggan') }}/' + activePelanggan.kode" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-400 mb-1">Kode Pelanggan (Terkunci)</label>
                    <input type="text" :value="activePelanggan.kode" disabled
                           class="w-full bg-slate-100 border border-slate-200 rounded-xl px-3 py-2 text-sm font-mono font-bold text-slate-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Pelanggan <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_pelanggan" x-model="activePelanggan.nama" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kontak / Telepon</label>
                    <input type="text" name="kontak" x-model="activePelanggan.kontak"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Status Pelanggan</label>
                    <select name="status_member" x-model="activePelanggan.status_member" required
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800">
                        <option value="Non-member">Non-member</option>
                        <option value="Member">Member</option>
                    </select>
                </div>
                <div x-show="activePelanggan.status_member === 'Member'">
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Tanggal Join</label>
                    <input type="date" name="tanggal_join" x-model="activePelanggan.tanggal_join"
                           :required="activePelanggan.status_member === 'Member'" :disabled="activePelanggan.status_member !== 'Member'"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800">
                </div>
                <div x-show="activePelanggan.status_member === 'Member'">
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Potongan (%)</label>
                    <input type="number" name="potongan_persen" x-model="activePelanggan.potongan_persen" min="0" max="100" step="0.01"
                           :required="activePelanggan.status_member === 'Member'" :disabled="activePelanggan.status_member !== 'Member'"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Outlet / Domisili</label>
                    <textarea name="alamat" rows="2" x-model="activePelanggan.alamat"
                              class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <button type="button" @click="editModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-blue-600 hover:bg-blue-500 text-white rounded-xl shadow-md">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
