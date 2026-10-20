# 🧺 Xentra Mesin Laundry Palembang — Sistem Manajemen Inventaris Gudang

Aplikasi web modern untuk manajemen inventaris mesin cuci komersial, dryer industri, suku cadang/spareparts, dan bahan kimia laundry **CV Xentra Mesin Laundry Palembang**. Aplikasi ini dibuat berdasarkan desain antarmuka lengkap (Dashboard Operasional, Katalog Master Data Barang, Laporan Persediaan Stok, Pemantauan Owner, dan Riwayat Mutasi Stok).

---

## 🚀 Cara Menjalankan di Visual Studio Code (VS Code)

### Cara 1: Menggunakan Terminal di VS Code (Paling Cepat)
1. Buka folder proyek ini di VS Code:
   - Pilih menu **File** > **Open Folder...** lalu pilih folder `D:\KP\KP XENTRA`.
2. Buka Terminal terintegrasi di VS Code dengan menekan tombol **Ctrl + `** (Backtick) atau melalui menu **Terminal** > **New Terminal**.
3. Jalankan perintah:
   ```bash
   npm run dev
   ```
4. Klik tautan lokal yang muncul (biasanya `http://localhost:5173`) atau buka browser Anda dan kunjungi `http://localhost:5173`.

---

### Cara 2: Menggunakan Fitur "Run Task" VS Code
1. Di VS Code, tekan tombol pintasan:
   - **Ctrl + Shift + B**
   - Atau buka menu **Terminal** > **Run Task...** lalu pilih **"Mulai Aplikasi Xentra (Dev Server)"**.
2. Aplikasi akan otomatis berjalan di panel terminal VS Code.

---

### Cara 3: Menggunakan Run & Debug (F5)
1. Tekan tombol **F5** pada keyboard atau buka menu **Run** > **Start Debugging**.
2. Pilih **"Buka Xentra Mesin Laundry (Chrome)"** atau **"Buka Xentra Mesin Laundry (Edge)"**.
3. VS Code akan otomatis menyalakan server dan membuka browser untuk Anda.

---

### Cara 4: Menggunakan File `run.bat`
Cukup klik ganda (double-click) file **`run.bat`** di File Explorer. Browser akan terbuka otomatis dan server aplikasi langsung menyala.

---

## 🌟 Modul & Halaman yang Tersedia

Aplikasi ini mencakup seluruh halaman yang ada pada desain:

| Menu Navigasi | Deskripsi Halaman |
| :--- | :--- |
| **Dashboard** | Ringkasan operasional shift pagi Palembang, 4 kartu metrik utama (Total Jenis, Total Stok Fisik, Stok Masuk, Stok Keluar), 4 Kartu Peringatan Batas Minimum Stok dengan progress bar warna, dan tabel Aktivitas Stok Terbaru dengan pagination. |
| **Data Barang** | Katalog master inventaris lengkap dengan thumbnail foto mesin/part, filter kategori, status stok (Normal, Menipis, Kritis), pencarian instan, tambah barang baru, edit, hapus, detail teknis, dan ekspor ke file Excel asli (`.xlsx`). |
| **Stok Masuk (Inbound)** | Pencatatan penerimaan barang dari pabrikan/pemasok (PT Indo Laundry Jaya, CV Sukses Mesin Nusantara, dll.), verifikasi nomor PO, dan pencatatan otomatis ke kartu stok. |
| **Stok Keluar (Outbound)** | Pencatatan penyaluran unit ke mitra laundry (Laundry Express Demang Lebar, Koin Laundry Plaju, Hotel Santika) dan suku cadang untuk teknisi servis. |
| **Riwayat Stok** | Audit trail mutasi terperinci lengkap dengan filter cepat (*Hari Ini, 7 Hari, Bulan Ini*), rentang tanggal, filter jenis mutasi, filter admin, tombol **Cetak Lembar Audit**, dan **Ekspor Excel / CSV**. |
| **Laporan** | Laporan resmi persediaan stok (*DOC/XTR-PLB/INV/2025/05*) dengan kalkulasi valuasi aset (Nilai Satuan & Estimasi Total Rp 1,45+ Miliar), tab ringkasan, tombol **Cetak Laporan**, **Ekspor PDF**, dan **Download Excel**. |
| **Pemantauan Owner** | Tampilan eksekutif khusus **Bapak Hendra (Owner)** dengan badge *"Hanya Lihat"*, grafik batang interaktif mutasi per bulan (Jan - Mei 2025), 5 Barang Mutasi Tertinggi, peringatan batas minimum, dan log transaksi 24 jam terakhir. |
| **Pengaturan** | Konfigurasi profil cabang Palembang (Jl. Demang Lebar Daun No. 45), pengaturan ambang batas minimum stok default, unduh file backup JSON, dan reset ke data awal. |

---

## 💡 Fitur Unggulan

- **Sistem Hak Akses Peran (RBAC)**:
  - **Admin Operasional (Budi Santoso)**: Memiliki hak akses penuh ke seluruh modul operasional gudang (Dashboard, Data Master, Stok Masuk, Stok Keluar, Riwayat Stok, Laporan, Pengaturan, Tambah/Edit Barang, dan Pencatatan Transaksi).
  - **Owner (Bapak Hendra)**: Hanya memiliki hak akses pantau eksekutif ke menu **Pemantauan Owner** dan **Laporan Persediaan Stok** (*Mode Hanya Lihat / Read-Only*). Menu operasional gudang lainnya (Dashboard, Data Master, Stok Masuk, Stok Keluar, Riwayat, dan Pengaturan) secara otomatis **dikunci dengan tanda gembok 🔒** dan dinonaktifkan untuk mencegah perubahan data tanpa otorisasi.
- **Role Switcher Praktis**: Klik avatar profil di pojok kanan atas untuk beralih antara peran **Budi Santoso (Admin Operasional)** dan **Bapak Hendra (Owner)** secara instan.
- **Pencarian Global (Ctrl + K)**: Tekan `Ctrl + K` kapan saja untuk langsung mencari barang, kode, atau dokumen di seluruh gudang.
- **Transaksi Real-Time Interaktif**: Klik tombol merah **"+ Input Transaksi"** untuk mencatat barang masuk atau keluar; stok, riwayat, dan laporan akan ter-update seketika disertai animasi konfeti dan notifikasi toast.
- **Ekspor Excel Asli**: Seluruh tombol unduh Excel mengekspor file `.xlsx` sebenarnya yang dapat dibuka langsung di Microsoft Excel.
- **Penyimpanan Lokal (Persistence)**: Semua data barang baru dan transaksi yang Anda masukkan tersimpan otomatis di browser (`localStorage`), sehingga tidak akan hilang saat halaman di-refresh.
- **Siap Cetak (Print-Ready)**: Layout Cetak Lembar Audit dan Cetak Laporan diformat khusus tanpa sidebar/tombol saat dicetak atau disimpan ke PDF.

---

## 🛠️ Teknologi yang Digunakan
- **React 19** + **TypeScript**
- **Vite 8** (Sangat cepat dalam pengembangan)
- **Tailwind CSS 3** (Styling presisi pixel-perfect sesuai desain)
- **Lucide React** (Ikon antarmuka modern)
- **SheetJS (xlsx)** (Ekspor spreadsheet Excel)
- **Canvas Confetti** (Efek animasi interaktif)

---

*CV Xentra Mesin Laundry Palembang — Sistem Manajemen Pergudangan & Inventaris Terpadu*
