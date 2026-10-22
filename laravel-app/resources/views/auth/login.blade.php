<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Xentra Sistem Manajemen Stok</title>

    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Subtle dot pattern for the branding/illustration panel */
        .bg-pattern-dots {
            background-image: radial-gradient(#e5e7eb 1.2px, transparent 1.2px);
            background-size: 16px 16px;
        }
    </style>
</head>
<body class="h-full min-h-screen bg-gray-50 flex items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-x-hidden selection:bg-[#DC2626] selection:text-[#FFFFFF]">

    <!-- Aksen Bentuk Abstrak di Sudut Layar (Merah #DC2626 Transparan) -->
    <div class="absolute -top-28 -left-28 w-80 h-80 sm:w-96 sm:h-96 rounded-full bg-[#DC2626]/10 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-28 -right-28 w-80 h-80 sm:w-96 sm:h-96 rounded-full bg-[#DC2626]/10 blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -right-20 w-64 h-64 rounded-full bg-[#D97706]/10 blur-2xl pointer-events-none"></div>

    <!-- Central Card (Split-Card di Tengah Layar) -->
    <div class="w-full max-w-4xl lg:max-w-5xl bg-[#FFFFFF] rounded-2xl shadow-2xl overflow-hidden border border-gray-100 relative z-10 grid grid-cols-1 md:grid-cols-2">

        <!-- SISI KIRI: Branding & Ilustrasi Manajemen Stok -->
        <div class="bg-[#FFFFFF] bg-pattern-dots p-8 sm:p-10 lg:p-12 flex flex-col justify-between border-b md:border-b-0 md:border-r border-gray-100 relative">
            
            <!-- Pojok Kiri Atas: Logo XENTRA dengan aksen titik & garis bawah #D97706 -->
            <div>
                <div class="flex items-center space-x-1.5">
                    <span class="text-2xl sm:text-3xl font-black tracking-tight text-gray-900">
                        XENTRA
                    </span>
                    <!-- Aksen Titik Kuning Keemasan #D97706 -->
                    <span class="w-2.5 h-2.5 rounded-full bg-[#D97706] inline-block shadow-sm"></span>
                </div>
                <!-- Aksen Garis Bawah Kuning Keemasan #D97706 -->
                <div class="w-12 h-1 bg-[#D97706] rounded-full mt-1.5"></div>
                <p class="text-xs uppercase tracking-wider text-gray-500 font-medium mt-1">
                    CV Xentra Mesin Laundry
                </p>
            </div>

            <!-- Tengah: Area Placeholder Box dengan Ilustrasi SVG Manajemen Stok -->
            <div class="my-8 sm:my-10 flex flex-col items-center justify-center">
                <div class="w-full max-w-sm p-6 sm:p-7 rounded-2xl bg-gradient-to-br from-gray-50 to-[#FFFFFF] border border-gray-200/90 shadow-sm relative group">
                    
                    <!-- Badge Aksen Sudut Placeholder (#DC2626 & #D97706) -->
                    <div class="absolute -top-2.5 -right-2 px-2.5 py-0.5 rounded-full bg-[#DC2626] text-[#FFFFFF] text-[10px] font-bold tracking-wider shadow-sm">
                        INVENTORY
                    </div>
                    <div class="absolute -bottom-2.5 -left-2 px-2.5 py-0.5 rounded-full bg-[#D97706] text-[#FFFFFF] text-[10px] font-semibold shadow-sm">
                        REAL-TIME
                    </div>

                    <!-- Ilustrasi SVG Manajemen Stok (Aksen #DC2626 & #D97706) -->
                    <div class="w-full h-44 sm:h-48 flex items-center justify-center">
                        <svg class="w-full h-full" viewBox="0 0 280 180" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Background Floor Shadow -->
                            <ellipse cx="140" cy="160" rx="100" ry="12" fill="#e5e7eb" opacity="0.6" />
                            
                            <!-- Warehouse Shelf Left -->
                            <rect x="35" y="45" width="6" height="110" rx="3" fill="#4b5563" />
                            <rect x="85" y="45" width="6" height="110" rx="3" fill="#4b5563" />
                            <rect x="35" y="80" width="56" height="4" rx="2" fill="#9ca3af" />
                            <rect x="35" y="115" width="56" height="4" rx="2" fill="#9ca3af" />
                            <rect x="35" y="150" width="56" height="4" rx="2" fill="#9ca3af" />

                            <!-- Box on Shelf 1 (#D97706 - Kuning Keemasan) -->
                            <rect x="45" y="60" width="36" height="20" rx="3" fill="#D97706" />
                            <path d="M45 70 H81" stroke="#FFFFFF" stroke-width="1.5" stroke-dasharray="2 2" opacity="0.8" />
                            <circle cx="63" cy="70" r="3" fill="#FFFFFF" />

                            <!-- Box on Shelf 2 (#DC2626 - Merah) -->
                            <rect x="43" y="95" width="40" height="20" rx="3" fill="#DC2626" />
                            <path d="M43 105 H83" stroke="#FFFFFF" stroke-width="1.5" stroke-dasharray="2 2" opacity="0.8" />
                            <circle cx="63" cy="105" r="3" fill="#FFFFFF" />

                            <!-- Central Stock Audit Clipboard -->
                            <rect x="110" y="35" width="65" height="90" rx="6" fill="#FFFFFF" stroke="#e5e7eb" stroke-width="2" />
                            <rect x="128" y="30" width="28" height="10" rx="3" fill="#DC2626" />
                            <circle cx="123" cy="55" r="4" fill="#D97706" />
                            <rect x="133" y="53" width="32" height="4" rx="2" fill="#4b5563" />
                            <circle cx="123" cy="73" r="4" fill="#DC2626" />
                            <rect x="133" y="71" width="32" height="4" rx="2" fill="#4b5563" />
                            <circle cx="123" cy="91" r="4" fill="#D97706" />
                            <rect x="133" y="89" width="32" height="4" rx="2" fill="#4b5563" />
                            <rect x="121" y="107" width="44" height="4" rx="2" fill="#d1d5db" />

                            <!-- Stacked Crates Right (Pallet / Delivery) -->
                            <rect x="195" y="148" width="55" height="6" rx="2" fill="#78716c" />
                            <rect x="198" y="154" width="8" height="4" fill="#57534e" />
                            <rect x="218" y="154" width="8" height="4" fill="#57534e" />
                            <rect x="238" y="154" width="8" height="4" fill="#57534e" />
                            
                            <!-- Bottom Box Right (#DC2626 - Merah) -->
                            <rect x="198" y="112" width="48" height="36" rx="4" fill="#DC2626" />
                            <path d="M198 130 H246" stroke="#FFFFFF" stroke-width="1.5" stroke-dasharray="2 2" opacity="0.7" />
                            <rect x="214" y="122" width="16" height="16" rx="2" fill="#b91c1c" />

                            <!-- Top Box Right (#D97706 - Kuning Keemasan) -->
                            <rect x="204" y="78" width="36" height="34" rx="4" fill="#D97706" />
                            <path d="M204 95 H240" stroke="#FFFFFF" stroke-width="1.5" stroke-dasharray="2 2" opacity="0.7" />
                            <rect x="216" y="87" width="12" height="16" rx="2" fill="#b45309" />

                            <!-- Floating Inventory Sparkles / Node Dots -->
                            <circle cx="102" cy="28" r="3.5" fill="#DC2626" />
                            <circle cx="185" cy="22" r="3" fill="#D97706" />
                            <path d="M102 28 L110 38" stroke="#DC2626" stroke-width="1" stroke-dasharray="2 2" />
                            <path d="M185 22 L172 38" stroke="#D97706" stroke-width="1" stroke-dasharray="2 2" />
                        </svg>
                    </div>
                </div>

                <p class="text-xs text-gray-500 text-center mt-4 font-medium tracking-wide">
                    Efisiensi dan Akurasi Manajemen Stok Barang
                </p>
            </div>

            <!-- Footer Sisi Kiri: Informasi Singkat -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                <span>CV Xentra Mesin Laundry &copy; {{ date('Y') }}</span>
                <span class="font-mono text-[11px] font-semibold text-gray-500">v1.0.0</span>
            </div>

        </div>

        <!-- SISI KANAN: Area Form Login -->
        <div class="p-8 sm:p-10 lg:p-12 flex flex-col justify-between bg-[#FFFFFF]">
            
            <!-- Pojok Kanan Atas: Butuh bantuan? Kontak Admin (#DC2626) -->
            <div class="flex justify-end items-center">
                <p class="text-xs text-gray-500">
                    Butuh bantuan? 
                    <a href="mailto:admin@xentra.com" class="font-semibold text-[#DC2626] hover:underline transition-colors">
                        Kontak Admin
                    </a>
                </p>
            </div>

            <!-- Bagian Form Utama -->
            <div class="my-auto py-2">
                
                <!-- Header Form: Judul Besar & Sub-Judul -->
                <div class="mb-5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                        Selamat Datang di Xentra!
                    </h1>
                    <p class="text-sm sm:text-base font-semibold text-[#D97706] mt-1">
                        Sistem Manajemen Stok
                    </p>
                </div>

                <!-- Toggle Pemilih Role (Admin / Owner): Segmented Control / Pill -->
                <div class="mb-5 bg-gray-100 rounded-full p-1 grid grid-cols-2 gap-1 select-none" id="roleToggleContainer">
                    <!-- Tab Admin (Default Aktif) -->
                    <button type="button" 
                            id="tabRoleAdmin" 
                            onclick="setRoleTab('Admin')" 
                            class="bg-[#FFFFFF] rounded-full shadow-sm font-bold text-[#DC2626] py-2 text-center text-xs sm:text-sm transition-all duration-200">
                        Admin
                    </button>
                    <!-- Tab Owner (Default Tidak Aktif) -->
                    <button type="button" 
                            id="tabRoleOwner" 
                            onclick="setRoleTab('Owner')" 
                            class="bg-transparent text-gray-500 font-medium py-2 text-center text-xs sm:text-sm transition-all duration-200 hover:text-gray-900">
                        Owner
                    </button>
                </div>

                <!-- Notifikasi / Alert Sesi (Merah / Kuning Keemasan, Tanpa Warna Biru) -->
                @if(session('info'))
                    <div class="mb-4 p-3 rounded-xl bg-[#D97706]/10 border border-[#D97706]/30 text-xs text-[#D97706] flex items-center space-x-2">
                        <i data-lucide="info" class="w-4 h-4 flex-shrink-0"></i>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-3 rounded-xl bg-[#DC2626]/10 border border-[#DC2626]/30 text-xs text-[#DC2626] flex items-center space-x-2">
                        <i data-lucide="alert-octagon" class="w-4 h-4 flex-shrink-0"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-3 rounded-xl bg-[#DC2626]/10 border border-[#DC2626]/30 text-xs text-[#DC2626] flex items-center space-x-2">
                        <i data-lucide="alert-triangle" class="w-4 h-4 flex-shrink-0"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <!-- Form Login -->
                <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <!-- Hidden Role & Shift Default -->
                    <input type="hidden" name="role" id="hiddenRoleInput" value="Admin">
                    <input type="hidden" name="shift" value="Shift Pagi (08:00 - 17:00 WIB)">

                    <!-- Field: Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Email
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', 'admin@xentra.com') }}" 
                               required 
                               class="w-full bg-[#FFFFFF] border border-gray-300 rounded-xl px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:border-[#D97706] transition-all"
                               placeholder="nama@xentra.com">
                    </div>

                    <!-- Field: Kata Sandi -->
                    <div>
                        <label for="password" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   value="password" 
                                   required 
                                   class="w-full bg-[#FFFFFF] border border-gray-300 rounded-xl pl-4 pr-11 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#D97706] focus:border-[#D97706] transition-all"
                                   placeholder="Masukkan kata sandi...">
                            
                            <!-- Ikon Mata di Ujung Kanan Input Kata Sandi -->
                            <button type="button" 
                                    id="togglePasswordBtn" 
                                    onclick="togglePasswordVisibility()" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-[#DC2626] focus:outline-none transition-colors"
                                    title="Tampilkan / Sembunyikan Kata Sandi">
                                <i data-lucide="eye" id="eyeIcon" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Opsi Tambahan: Ingat Saya & Lupa Kata Sandi -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center space-x-2 cursor-pointer text-gray-600 hover:text-gray-900 select-none">
                            <input type="checkbox" 
                                   name="remember" 
                                   class="w-4 h-4 rounded border-gray-300 accent-[#DC2626] text-[#DC2626] focus:ring-[#D97706]">
                            <span>Ingat Saya</span>
                        </label>

                        <a href="javascript:void(0)" 
                           onclick="alert('Silakan hubungi administrator di admin@xentra.com untuk mengatur ulang kata sandi Anda.');" 
                           class="text-xs font-semibold text-gray-500 hover:text-[#DC2626] hover:underline transition-colors">
                            Lupa Kata Sandi?
                        </a>
                    </div>

                    <!-- Tombol Login Kapsul (rounded-full, bg-[#DC2626], hover:bg-[#D97706]) -->
                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full bg-[#DC2626] hover:bg-[#D97706] text-[#FFFFFF] font-bold py-3 px-6 rounded-full shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center space-x-2 text-sm sm:text-base">
                            <span>Masuk</span>
                        </button>
                    </div>

                </form>

            </div>

            <!-- Footer Form: Masuk Menggunakan + 3 Tombol Lingkaran Kecil -->
            <div class="pt-5 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400 mb-3 font-medium">
                    Masuk menggunakan
                </p>
                <div class="flex items-center justify-center space-x-4">
                    
                    <!-- Tombol Lingkaran 1: Border #DC2626 -->
                    <button type="button" 
                            title="Single Sign-On (SSO)" 
                            class="w-10 h-10 rounded-full border border-[#DC2626] text-[#DC2626] hover:bg-[#DC2626]/10 flex items-center justify-center transition-all shadow-xs">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </button>

                    <!-- Tombol Lingkaran 2: Border #D97706 -->
                    <button type="button" 
                            title="Kunci Akses Keamanan" 
                            class="w-10 h-10 rounded-full border border-[#D97706] text-[#D97706] hover:bg-[#D97706]/10 flex items-center justify-center transition-all shadow-xs">
                        <i data-lucide="key" class="w-4 h-4"></i>
                    </button>

                    <!-- Tombol Lingkaran 3: Border #DC2626 -->
                    <button type="button" 
                            title="Akses ID Karyawan" 
                            class="w-10 h-10 rounded-full border border-[#DC2626] text-[#DC2626] hover:bg-[#DC2626]/10 flex items-center justify-center transition-all shadow-xs">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                    </button>

                </div>
            </div>

        </div>

    </div>

    <!-- Script Interaktif (Toggle Password & Segmented Role Pill) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();
        });

        // Toggle Password Visibility
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                passwordInput.type = 'password';
                eyeIcon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }

        // Toggle Segmented Control Role (Admin vs Owner)
        function setRoleTab(role) {
            const tabAdmin = document.getElementById('tabRoleAdmin');
            const tabOwner = document.getElementById('tabRoleOwner');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const hiddenRoleInput = document.getElementById('hiddenRoleInput');

            hiddenRoleInput.value = role;

            if (role === 'Admin') {
                // Tab Admin Aktif
                tabAdmin.className = "bg-[#FFFFFF] rounded-full shadow-sm font-bold text-[#DC2626] py-2 text-center text-xs sm:text-sm transition-all duration-200";
                tabOwner.className = "bg-transparent text-gray-500 font-medium py-2 text-center text-xs sm:text-sm transition-all duration-200 hover:text-gray-900";

                emailInput.value = 'admin@xentra.com';
                passwordInput.value = 'password';
            } else {
                // Tab Owner Aktif
                tabOwner.className = "bg-[#FFFFFF] rounded-full shadow-sm font-bold text-[#DC2626] py-2 text-center text-xs sm:text-sm transition-all duration-200";
                tabAdmin.className = "bg-transparent text-gray-500 font-medium py-2 text-center text-xs sm:text-sm transition-all duration-200 hover:text-gray-900";

                emailInput.value = 'owner@xentra.com';
                passwordInput.value = 'password';
            }
        }
    </script>
</body>
</html>
