@extends('layouts.app')

@section('title', 'Reset Kata Sandi')
@section('header_title', 'Reset Kata Sandi Pengguna')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-[#DC2626] border border-red-200">
        Keamanan Akun
    </span>
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        
        <div class="flex items-center space-x-3 pb-5 border-b border-slate-100">
            <div class="w-12 h-12 rounded-2xl bg-red-50 text-[#DC2626] flex items-center justify-center border border-red-100 shadow-xs">
                <i data-lucide="key-round" class="w-6 h-6"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-800">Ubah & Reset Kata Sandi</h2>
                <p class="text-xs text-slate-500">Kelola kata sandi akun sistem berdasarkan Username (misal: <strong class="text-slate-800 font-mono">123456</strong>)</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mt-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-start space-x-3 shadow-xs">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5"></i>
                <div class="font-medium leading-relaxed">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mt-5 p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 flex items-start space-x-3 shadow-xs">
                <i data-lucide="alert-octagon" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"></i>
                <div>
                    <span class="font-bold block mb-1">Gagal Menyimpan Perubahan:</span>
                    <ul class="list-disc list-inside space-y-0.5 text-red-700">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="mt-6 space-y-5">
            @csrf

            <!-- Username Input -->
            <div>
                <label for="username" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Username / ID Pengguna <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="username" 
                       name="username" 
                       value="{{ old('username', auth()->user()->username ?? '123456') }}" 
                       required 
                       class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm font-mono font-bold text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#D97706] focus:outline-none"
                       placeholder="Contoh: 123456">
                <p class="text-[11px] text-slate-400 mt-1">Username default sistem: <strong class="font-mono text-slate-700">123456</strong></p>
            </div>

            <!-- Password Baru Input -->
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Kata Sandi Baru <span class="text-red-500">*</span>
                </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required 
                       class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#D97706] focus:outline-none"
                       placeholder="Minimal 4 karakter...">
            </div>

            <!-- Konfirmasi Password Input -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Konfirmasi Kata Sandi Baru <span class="text-red-500">*</span>
                </label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       required 
                       class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-[#D97706] focus:outline-none"
                       placeholder="Ketik ulang kata sandi baru...">
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ auth()->user()->role === 'Owner' ? route('owner.dashboard') : route('admin.dashboard') }}" 
                   class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-600 hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-[#dc2626] hover:bg-red-700 text-white font-bold text-xs sm:text-sm shadow-md shadow-red-600/30 flex items-center space-x-2 transition-all">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Kata Sandi</span>
                </button>
            </div>
        </form>

    </div>

</div>
@endsection
