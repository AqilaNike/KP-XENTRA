@extends('layouts.app')

@section('title', 'Pengaturan Akun')
@section('header_title', 'Pengaturan Akun Pribadi')

{{-- Menghapus button role di header sesuai instruksi --}}

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center space-x-3 shadow-xs">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 flex-shrink-0"></i>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-[#DC2626] space-y-1 shadow-xs">
            <div class="flex items-center space-x-2 font-bold text-sm">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                <span>Terdapat kesalahan pengisian data:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 pl-6">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Kartu Pengaturan Akun -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        
        <!-- Header Kartu -->
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 rounded-full bg-[#DC2626]/10 border border-[#DC2626]/20 flex items-center justify-center text-[#DC2626] font-bold text-xl flex-shrink-0">
                    {{ strtoupper(substr($user->name ?? $user->username, 0, 1)) }}
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">{{ $user->name ?? $user->username }}</h3>
                    <p class="text-xs text-slate-500 font-mono">Username: {{ $user->username }} &bull; Peran: {{ $user->role }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $user->role === 'Owner' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-red-50 text-[#DC2626] border border-red-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $user->role === 'Owner' ? 'bg-amber-500' : 'bg-[#DC2626]' }} mr-1.5"></span>
                    {{ $user->role === 'Owner' ? 'Owner / Pemilik' : 'Admin Operasional' }}
                </span>
            </div>
        </div>

        <!-- Form Edit Akun Pribadi -->
        <form action="{{ route('users.update', $user->id) }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Input Username -->
                <div>
                    <label for="username" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                        Username <span class="text-[#DC2626]">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required
                               placeholder="Masukkan username Anda"
                               class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Digunakan sebagai kredensial saat masuk ke dalam sistem.</p>
                </div>

                <!-- Input Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="badge-check" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               placeholder="Masukkan nama lengkap Anda"
                               class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Nama yang ditampilkan pada log mutasi dan audit trail.</p>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-6">
                <h4 class="text-sm font-bold text-gray-900 mb-1">Perbarui Kata Sandi</h4>
                <p class="text-xs text-slate-500 mb-4">Kosongkan kolom kata sandi jika tidak ingin mengubahnya. Untuk mengganti kata sandi, masukkan kata sandi lama dan kata sandi baru.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Input Password Lama -->
                    <div>
                        <label for="current_password" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                            Kata Sandi Lama
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="key-round" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="current_password" name="current_password"
                                   autocomplete="current-password"
                                   placeholder="Wajib saat mengganti kata sandi"
                                   class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
                        </div>
                    </div>

                    <!-- Input Password Baru -->
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                            Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="password" name="password"
                                   autocomplete="new-password"
                                   placeholder="Minimal 6 karakter"
                                   class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
                        </div>
                    </div>

                    <!-- Input Konfirmasi Password Baru -->
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-2">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   autocomplete="new-password"
                                   placeholder="Ulangi kata sandi baru"
                                   class="w-full bg-gray-50 border border-gray-300 rounded-xl pl-10 pr-4 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:bg-white transition-all">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi Simpan -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" 
                        class="rounded-full bg-[#DC2626] hover:bg-[#D97706] text-white font-bold text-sm px-8 py-3 transition-colors shadow-sm flex items-center space-x-2">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Perubahan Akun</span>
                </button>
            </div>
        </form>

    </div>

</div>
@endsection
