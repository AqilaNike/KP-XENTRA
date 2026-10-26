<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi - Xentra Sistem Manajemen Stok</title>

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-pattern-dots {
            background-image: radial-gradient(#e5e7eb 1.2px, transparent 1.2px);
            background-size: 16px 16px;
        }
    </style>
</head>
<body class="h-full min-h-screen bg-gray-50 flex items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-x-hidden selection:bg-[#DC2626] selection:text-[#FFFFFF]">

    <!-- Aksen Latar Belakang -->
    <div class="absolute -top-28 -left-28 w-80 h-80 sm:w-96 sm:h-96 rounded-full bg-[#DC2626]/10 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-28 -right-28 w-80 h-80 sm:w-96 sm:h-96 rounded-full bg-[#D97706]/10 blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-lg bg-[#FFFFFF] rounded-2xl shadow-2xl overflow-hidden border border-gray-100 relative z-10 p-8 sm:p-10">

        <!-- Logo & Branding -->
        <div class="flex items-center justify-between pb-6 border-b border-gray-100">
            <div>
                <div class="flex items-center space-x-1.5">
                    <span class="text-2xl font-black tracking-tight text-gray-900">XENTRA</span>
                    <span class="w-2.5 h-2.5 rounded-full bg-[#D97706] inline-block shadow-sm"></span>
                </div>
                <div class="w-10 h-1 bg-[#D97706] rounded-full mt-1"></div>
                <p class="text-[11px] uppercase tracking-wider text-gray-500 font-medium mt-1">
                    CV Xentra Mesin Laundry Palembang
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-red-50 text-[#DC2626] flex items-center justify-center border border-red-100 shadow-xs">
                <i data-lucide="key-round" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Header -->
        <div class="mt-6 mb-6">
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">
                Reset Kata Sandi
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Atur ulang kata sandi akun sistem berdasarkan <strong class="text-gray-800">Username</strong> (misal: <span class="font-mono text-[#DC2626] font-bold">123456</span>).
            </p>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-start space-x-3 shadow-xs">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5"></i>
                <div class="font-medium leading-relaxed">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800 flex items-start space-x-3 shadow-xs">
                <i data-lucide="alert-octagon" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"></i>
                <div>
                    <span class="font-bold block mb-1">Gagal Memproses Reset:</span>
                    <ul class="list-disc list-inside space-y-0.5 text-red-700">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Form Reset Password -->
        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Username Input -->
            <div>
                <label for="username" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Username / ID Pengguna <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" 
                           id="username" 
                           name="username" 
                           value="{{ old('username', '123456') }}" 
                           required 
                           class="w-full bg-[#FFFFFF] border border-gray-300 rounded-xl px-4 py-2.5 text-sm font-mono text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:border-[#D97706] transition-all"
                           placeholder="Contoh: 123456">
                </div>
                <p class="text-[11px] text-gray-400 mt-1">Gunakan Username default <strong class="text-gray-700 font-mono">123456</strong> atau email akun Anda.</p>
            </div>

            <!-- Password Baru Input -->
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Kata Sandi Baru <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required 
                           class="w-full bg-[#FFFFFF] border border-gray-300 rounded-xl pl-4 pr-11 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:border-[#D97706] transition-all"
                           placeholder="Masukkan kata sandi baru (min. 4 karakter)...">
                    <button type="button" 
                            onclick="togglePassword('password', 'eyeIcon1')" 
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#DC2626] focus:outline-none">
                        <i data-lucide="eye" id="eyeIcon1" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- Konfirmasi Password Baru Input -->
            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Ulangi Kata Sandi Baru <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required 
                           class="w-full bg-[#FFFFFF] border border-gray-300 rounded-xl pl-4 pr-11 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:border-[#D97706] transition-all"
                           placeholder="Ketik ulang kata sandi baru...">
                    <button type="button" 
                            onclick="togglePassword('password_confirmation', 'eyeIcon2')" 
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#DC2626] focus:outline-none">
                        <i data-lucide="eye" id="eyeIcon2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="pt-3">
                <button type="submit" 
                        class="w-full bg-[#DC2626] hover:bg-[#D97706] text-[#FFFFFF] font-bold py-3 px-6 rounded-full shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center space-x-2 text-sm">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    <span>Simpan & Reset Kata Sandi</span>
                </button>
            </div>
        </form>

        <!-- Footer Links -->
        <div class="mt-8 pt-5 border-t border-gray-100 flex items-center justify-between text-xs">
            <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-[#DC2626] flex items-center space-x-1.5 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Login</span>
            </a>

            @if(auth()->check())
                <a href="{{ auth()->user()->role === 'Owner' ? route('owner.dashboard') : route('admin.dashboard') }}" class="font-semibold text-gray-600 hover:text-[#DC2626] flex items-center space-x-1.5 transition-colors">
                    <span>Ke Dashboard</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            @endif
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();
        });

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }
    </script>
</body>
</html>
