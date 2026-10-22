@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Kelola Akun & Hak Akses Pengguna')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
        {{ $users->count() }} Akun Sistem
    </span>
@endsection

@section('content')
<div class="space-y-6" x-data="{ createModal: false, editModal: false, activeUser: {} }">

    <!-- Role Explanation Banner -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="p-4 rounded-2xl bg-blue-50/80 border border-blue-200 text-blue-900 flex items-start space-x-3">
            <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center font-bold flex-shrink-0">
                <i data-lucide="shield" class="w-4 h-4"></i>
            </div>
            <div class="text-xs">
                <span class="font-bold text-sm text-blue-900 block">Role: Admin Operasional</span>
                Memiliki kewenangan penuh atas master data barang, transaksi stok masuk, pengeluaran stok, audit trail, serta ekspor/impor data.
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-purple-50/80 border border-purple-200 text-purple-900 flex items-start space-x-3">
            <div class="w-8 h-8 rounded-lg bg-purple-600 text-white flex items-center justify-center font-bold flex-shrink-0">
                <i data-lucide="crown" class="w-4 h-4"></i>
            </div>
            <div class="text-xs">
                <span class="font-bold text-sm text-purple-900 block">Role: Owner / Pemilik (Bapak Hendra)</span>
                Akses khusus eksekutif: Grafik performa mutasi, valuasi nilai persediaan aset (Rp), dan cetak laporan resmi dalam mode <em>Read-Only</em>.
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold text-slate-800">Daftar Akun Pengguna</h3>
            <p class="text-xs text-slate-500">Kelola kredensial dan peran akses RBAC.</p>
        </div>
        <button @click="createModal = true" 
                class="inline-flex items-center space-x-1.5 px-4 py-2.5 rounded-xl bg-[#dc2626] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm shadow-md shadow-blue-600/30 transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Akun Baru</span>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <table class="w-full text-left text-sm border-collapse border border-gray-400">
            <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                <tr>
                    <th class="border border-gray-300 px-4 py-2">Pengguna</th>
                    <th class="border border-gray-300 px-4 py-2">Alamat Email</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Peran (Role RBAC)</th>
                    <th class="border border-gray-300 px-4 py-2">Terdaftar Pada</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-full {{ $u->role === 'Admin' ? 'bg-blue-600' : 'bg-purple-600' }} text-white font-bold text-sm flex items-center justify-center">
                                    {{ substr($u->name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800">{{ $u->name }}</div>
                                    @if($u->id === auth()->id())
                                        <span class="text-[10px] text-emerald-600 font-bold bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">Sedang Login</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="border border-gray-300 px-4 py-2 font-mono text-xs text-slate-600">
                            {{ $u->email }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            @if($u->role === 'Admin')
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                    Admin Operasional
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                    Owner (Eksekutif)
                                </span>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-xs text-slate-500">
                            {{ $u->created_at ? $u->created_at->format('d/m/Y') : '-' }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <div class="inline-flex items-center space-x-1.5">
                                <button @click="activeUser = {
                                    id: {{ $u->id }},
                                    name: '{{ addslashes($u->name) }}',
                                    email: '{{ addslashes($u->email) }}',
                                    role: '{{ $u->role }}'
                                }; editModal = true" 
                                        class="p-1.5 rounded-lg bg-slate-100 hover:bg-amber-100 text-slate-600 hover:text-amber-600 transition-colors" title="Edit Akun">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $u->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-slate-100 hover:bg-red-100 text-slate-600 hover:text-red-600 transition-colors" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Tambah User -->
    <div x-show="createModal" @click.away="createModal = false" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-base">Tambah Akun Pengguna Baru</h3>
                <button @click="createModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form action="{{ route('users.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required placeholder="Budi Santoso / Hendra"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required placeholder="nama@xentra.com"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Peran (Role RBAC) <span class="text-red-500">*</span></label>
                    <select name="role" required
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="Admin">Admin Operasional</option>
                        <option value="Owner">Owner / Pemilik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-center justify-end space-x-2 pt-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-[#dc2626] hover:bg-red-700 text-white rounded-xl shadow-md">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit User -->
    <div x-show="editModal" @click.away="editModal = false" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-base">Edit Akun Pengguna</h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form :action="'{{ url('/users') }}/' + activeUser.id" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" x-model="activeUser.name" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" x-model="activeUser.email" required
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Peran (Role RBAC) <span class="text-red-500">*</span></label>
                    <select name="role" x-model="activeUser.role" required
                            class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="Admin">Admin Operasional</option>
                        <option value="Owner">Owner / Pemilik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password"
                           class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-blue-500">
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
