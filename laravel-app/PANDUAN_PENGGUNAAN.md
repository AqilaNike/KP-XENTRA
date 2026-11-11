# Sistem Informasi Manajemen Stok Barang - CV Xentra Mesin Laundry Palembang

Aplikasi Web ini dibangun berdasarkan kebutuhan spesifikasi teknis dan perancangan **Laporan Kerja Praktik (KP)** untuk CV Xentra Mesin Laundry Palembang.

---

## 🛠️ Tech Stack & Library

1. **Framework Backend**: Laravel (PHP 8.2+)
2. **Database**: Dual-ready (SQLite siap pakai tanpa setup + MySQL XAMPP)
3. **Frontend & Tampilan**: Blade Templating + Tailwind CSS (Responsive Modern)
4. **Ikon & Visual**: Lucide Icons + Google Fonts (Plus Jakarta Sans & JetBrains Mono)
5. **Grafik & Visualisasi**: Chart.js (Grafik komparasi Inbound vs Outbound untuk Owner)
6. **Ekspor & Cetak**:
    - `barryvdh/laravel-dompdf` (Cetak PDF Faktur, Katalog, dan Laporan Persediaan Bertanda Tangan Resmi)
    - `maatwebsite/excel` (Ekspor dan Impor data spreadsheet Excel/CSV)

---

## 👥 Hak Akses & Peran Pengguna (Strict RBAC)

Aplikasi memiliki **Role-Based Access Control (RBAC)** ketat yang dikawal oleh `RoleMiddleware`:

| Fitur / Modul                                      | Admin Operasional (`Budi Santoso`) |    Pemilik / Owner (`Bapak Hendra`)    |
| :------------------------------------------------- | :--------------------------------: | :------------------------------------: |
| **Login & Pilihan Shift Kerja**                    |               ✅ Ya                |                 ✅ Ya                  |
| **Dashboard Operasional (Urgent Parts, Restock)**  |           ✅ Akses Penuh           |          ❌ Diblokir Otomatis          |
| **Master Data (Barang, Pemasok, Pelanggan, User)** |           ✅ CRUD Penuh            |          ❌ Diblokir Otomatis          |
| **Stok Masuk (Penerimaan dari Supplier)**          |       ✅ Input & Tambah Stok       |          ✅ Lihat Laporan (Read-Only)          |
| **Stok Keluar (Pengeluaran & Validasi Stok)**      |      ✅ Input & Kurangi Stok       |          ❌ Diblokir Otomatis          |
| **Riwayat Mutasi (Audit Trail Log)**               |    ✅ Lihat, Filter, PDF, Excel    |          ✅ Lihat, Filter, PDF, Excel          |
| **Pemantauan Eksekutif & Chart.js**                |        ❌ Diblokir Otomatis        |             ✅ Akses Penuh             |
| **Laporan Persediaan & Valuasi Persediaan**        |    ✅ Lihat, Cetak PDF & Excel     | ✅ Mode _Read-Only_, Cetak PDF & Excel |

> 🔒 **Keamanan Navigasi**: Akun Owner hanya mendapat akses baca pada laporan stok masuk, riwayat mutasi, dan laporan persediaan; akses master data serta input transaksi tetap khusus Admin. Jika Owner membuka URL Admin, sistem mengarahkannya ke `/owner/dashboard`; akses Admin ke `/owner/dashboard` juga ditolak.

---

## 🚀 Cara Menjalankan Aplikasi di VS Code

### Cara 1: Menggunakan Tombol Pintas VS Code (Paling Cepat)

1. Buka folder `laravel-app` di VS Code.
2. Tekan tombol **`Ctrl + Shift + B`** pada keyboard.
3. Pilih **`Jalankan Laravel Server (CV Xentra)`**.
4. Buka browser ke alamat: **`http://127.0.0.1:8000`**.

### Cara 2: Menggunakan Terminal VS Code

1. Buka Terminal di VS Code (`Ctrl + ~`).
2. Masuk ke folder `laravel-app`:
    ```bash
    cd laravel-app
    ```
3. Jalankan server Laravel:
    ```powershell
    & "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" artisan serve --port=8000
    ```
   Jika PHP Anda berada di lokasi lain, sesuaikan path ke `php.exe` atau gunakan file batch.
4. Buka browser: **`http://127.0.0.1:8000`**.

### Cara 3: Menggunakan File Batch (Klik Ganda)

- Cukup klik 2x file **`JALANKAN_LARAVEL.bat`** di folder utama atau **`JALANKAN_APLIKASI.bat`** di folder `laravel-app`.
- Browser akan terbuka otomatis ke halaman login.

---

## 🔑 Akun Demo Lokal

Halaman login menggunakan username dan kata sandi; tidak ada tombol **1-Klik Demo Login**. Jika akun awal dibuat melalui `DatabaseSeeder`, kredensial demo lokalnya adalah:

| Peran | Username | Kata sandi awal |
| :--- | :--- | :--- |
| Admin Operasional | `123456` | `123456` |
| Owner / Pemilik | `654321` | `654321` |

Akun tersebut hanya untuk demo lokal. Ganti kata sandi sebelum penggunaan nyata dan jangan gunakan kredensial demo di lingkungan produksi.

## 🔐 Konfigurasi dan Kredensial

- Jangan membagikan atau mengunggah file `.env`, termasuk di dalam arsip ZIP. Jangan menyimpan URL database atau kredensial rahasia di komentar file yang dapat ikut dibagikan.
- Jika kredensial database pernah terekspos, segera rotasi kata sandinya melalui penyedia database, lalu perbarui konfigurasi aplikasi secara aman.
- Untuk deployment, atur `APP_ENV=production` dan `APP_DEBUG=false` melalui konfigurasi environment deployment. Pertahankan konfigurasi lokal untuk demo di komputer sendiri.
- Reset kata sandi melalui username tidak tersedia. Setelah berhasil masuk, ubah kata sandi sendiri melalui menu **Pengaturan Akun**; jika tidak dapat masuk, hubungi pengelola sistem.
- Waktu aplikasi mengikuti `Asia/Jakarta` (WIB), dan nama bulan menggunakan locale Indonesia.
- Data barang yang dihapus dari daftar aktif diarsipkan (soft delete). Riwayat transaksi dan mutasi tetap tersimpan.

## 📥 Impor Data Barang

Fitur impor hanya menerima file CSV berukuran maksimal 5 MB dengan header dan urutan kolom `kode_barang, nama_barang, kategori, satuan, harga, stok, batas_minimum`. Seluruh baris divalidasi sebelum perubahan disimpan. Perubahan saldo barang yang diimpor dicatat sebagai saldo awal atau penyesuaian pada riwayat stok.

---

## 📊 Struktur Tabel & Database

- `users`: data login, email, role (`Admin`, `Owner`).
- `pemasok`: master supplier mesin & sparepart.
- `pelanggan`: mitra laundry dan pelanggan komersial Palembang.
- `barang`: master barang, harga satuan, stok fisik, batas minimum, kategori, spesifikasi.
- `stok_masuk`: transaksi penerimaan barang dari pemasok.
- `stok_keluar`: faktur pengeluaran barang ke mitra laundry.
- `detail_stok_keluar`: rincian item barang yang dikeluarkan per faktur.
- `riwayat_stok`: buku besar audit trail mutasi (perubahan saldo sebelum & sesudah, user operator, tanggal transaksi).
