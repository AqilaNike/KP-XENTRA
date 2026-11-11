# Sistem Informasi Manajemen Stok CV Xentra

Aplikasi Laravel untuk mengelola persediaan barang, transaksi stok masuk dan keluar, serta laporan dan audit trail CV Xentra Mesin Laundry Palembang.

## Teknologi

- Laravel 12 dan PHP 8.2+
- SQLite atau MySQL
- Blade, Tailwind CSS, Alpine.js, dan Chart.js
- Ekspor Excel/CSV dan PDF

## Menjalankan Aplikasi

Panduan setup dan penggunaan tersedia di [PANDUAN_PENGGUNAAN.md](PANDUAN_PENGGUNAAN.md). Jalankan aplikasi lokal melalui `JALANKAN_APLIKASI.bat`, atau dari terminal:

```powershell
& "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" artisan serve --port=8000
```

Waktu aplikasi menggunakan `Asia/Jakarta` (WIB), dan locale antarmuka menggunakan Bahasa Indonesia.

## Akun Demo Lokal

Akun berikut dibuat oleh `DatabaseSeeder` untuk demo lokal. Ganti kata sandi sebelum penggunaan nyata dan jangan gunakan kredensial demo di produksi.

| Peran | Username | Kata sandi awal |
| :--- | :--- | :--- |
| Admin Operasional | `123456` | `123456` |
| Owner / Pemilik | `654321` | `654321` |

## Hak Akses

- **Admin:** mengelola data barang, pemasok, pelanggan, dan transaksi stok.
- **Owner:** melihat dashboard dan laporan; dapat membaca laporan stok masuk, riwayat mutasi, serta log aktivitas, tetapi tidak dapat mengakses operasi Admin.
- Perubahan stok dicatat di riwayat mutasi. Barang yang diarsipkan menggunakan soft delete agar catatan transaksi dan audit tetap tersedia.

## Pengembangan

```powershell
php artisan test
```

Jangan membagikan file `.env` atau memasukkan kredensial database ke Git maupun arsip distribusi.
