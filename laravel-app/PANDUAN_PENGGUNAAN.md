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
| **Stok Masuk (Penerimaan dari Supplier)**          |       ✅ Input & Tambah Stok       |          ❌ Diblokir Otomatis          |
| **Stok Keluar (Pengeluaran & Validasi Stok)**      |      ✅ Input & Kurangi Stok       |          ❌ Diblokir Otomatis          |
| **Riwayat Mutasi (Audit Trail Log)**               |    ✅ Lihat, Filter, PDF, Excel    |          ❌ Diblokir Otomatis          |
| **Pemantauan Eksekutif & Chart.js**                |        ❌ Diblokir Otomatis        |             ✅ Akses Penuh             |
| **Laporan Persediaan & Valuasi Persediaan**        |    ✅ Lihat, Cetak PDF & Excel     | ✅ Mode _Read-Only_, Cetak PDF & Excel |

> 🔒 **Keamanan Navigasi**: Jika akun Owner mencoba membuka URL operasional (misal: `/barang` atau `/stok-masuk`), sistem akan langsung memblokir dan mengarahkan kembali ke `/owner/dashboard` dengan notifikasi peringatan. Begitu juga sebaliknya, jika Admin mencoba mengakses `/owner/dashboard`, sistem akan menolaknya.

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
    ```bash
    C:\xampp\php\php.exe artisan serve --port=8000
    ```
4. Buka browser: **`http://127.0.0.1:8000`**.

### Cara 3: Menggunakan File Batch (Klik Ganda)

- Cukup klik 2x file **`JALANKAN_LARAVEL.bat`** di folder utama atau **`JALANKAN_APLIKASI.bat`** di folder `laravel-app`.
- Browser akan terbuka otomatis ke halaman login.

---

## 🔑 Kredensial Akun Pengujian (1-Click Demo Login)

Pada halaman login terdapat tombol akses cepat **1-Klik**:

1. **Admin Operasional**:
    - Email: `admin@xentra.com`
    - Password: `password`
    - Peran: Input barang, mutasi masuk, mutasi keluar, ekspor/impor.
2. **Owner / Pemilik**:
    - Email: `owner@xentra.com`
    - Password: `password`
    - Peran: Monitoring eksekutif, grafik bulanan, valuasi aset persediaan (Rp), dan cetak laporan.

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
