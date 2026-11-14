<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pemasok;
use App\Models\Pelanggan;
use App\Models\Barang;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use App\Models\DetailStokKeluar;
use App\Models\RiwayatStok;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed demo accounts for Admin and Owner
        $admin = User::create([
            'username' => '123456',
            'name' => 'Admin CV Xentra',
            'email' => 'admin@xentra.com',
            'password' => Hash::make('123456'),
            'role' => 'Admin',
        ]);

       User::create([
            'username' => '654321',
            'name' => 'Owner CV Xentra',
            'email' => 'owner@xentra.com',
            'password' => Hash::make('654321'),
            'role' => 'Owner',
        ]);
  

        // 2. Seed Pemasok
        $pemasokList = [
            [
                'kode_pemasok' => 'PMS-001',
                'nama_pemasok' => 'PT Indo Laundry Jaya',
                'kontak' => '0812-7890-1122',
                'alamat' => 'Jakarta Barat (Lead Time: 3 Hari)',
                'keterangan' => 'Distributor utama mesin cuci & pengering komersial garansi resmi 2 tahun.',
            ],
            [
                'kode_pemasok' => 'PMS-002',
                'nama_pemasok' => 'CV Sukses Mesin Nusantara',
                'kontak' => '0813-4455-6677',
                'alamat' => 'Surabaya, Jawa Timur (Lead Time: 4 Hari)',
                'keterangan' => 'Pemasok resmi unit Maytag & suku cadang transmisi.',
            ],
            [
                'kode_pemasok' => 'PMS-003',
                'nama_pemasok' => 'PT Kimia Prima Mandiri',
                'kontak' => '0811-9988-7766',
                'alamat' => 'Palembang Lokal (Ready Stock)',
                'keterangan' => 'Penyedia deterjen cair, softener, dan alkali kimia laundry lokal Palembang.',
            ],
            [
                'kode_pemasok' => 'PMS-004',
                'nama_pemasok' => 'PT Tri Teknik Selang',
                'kontak' => '0821-3322-1100',
                'alamat' => 'Tangerang, Banten (Lead Time: 5 Hari)',
                'keterangan' => 'Spesialis selang gas fleksibel industri, regulator tegangan tinggi.',
            ],
            [
                'kode_pemasok' => 'PMS-005',
                'nama_pemasok' => 'PT LG Electronics Indonesia',
                'kontak' => '021-2997-8888',
                'alamat' => 'Jakarta Pusat (Distributor Resmi)',
                'keterangan' => 'Principal LG Commercial Laundry Indonesia.',
            ],
        ];

        foreach ($pemasokList as $pms) {
            Pemasok::create($pms);
        }

        // 3. Seed Pelanggan
        $pelangganList = [
            [
                'kode_pelanggan' => 'UMUM',
                'nama_pelanggan' => 'Pelanggan Umum (Non-Member)',
                'kontak' => '-',
                'tanggal_join' => null,
                'alamat' => 'Pelanggan Umum / Non-Member',
                'status_member' => 'Non-member',
                'potongan_persen' => 0,
            ],
            [
                'kode_pelanggan' => 'PLG-001',
                'nama_pelanggan' => 'Laundry Express Demang Lebar',
                'kontak' => '0852-6789-0011',
                'tanggal_join' => '2024-02-15',
                'alamat' => 'Jl. Demang Lebar Daun No. 12, Palembang',
                'status_member' => 'Member',
                'potongan_persen' => 0,
            ],
            [
                'kode_pelanggan' => 'PLG-002',
                'nama_pelanggan' => 'Koin Laundry Plaju Palembang',
                'kontak' => '0819-2233-4455',
                'tanggal_join' => '2024-03-01',
                'alamat' => 'Jl. DI Panjaitan, Plaju, Palembang',
                'status_member' => 'Member',
                'potongan_persen' => 0,
            ],
            [
                'kode_pelanggan' => 'PLG-003',
                'nama_pelanggan' => 'Hotel Santika Premiere Palembang',
                'kontak' => '0711-567890',
                'tanggal_join' => '2024-03-10',
                'alamat' => 'Jl. Mayjen HM Ryacudu, Palembang',
                'status_member' => 'Member',
                'potongan_persen' => 0,
            ],
            [
                'kode_pelanggan' => 'PLG-004',
                'nama_pelanggan' => 'Mitra Klin Sukarami',
                'kontak' => '0813-7788-9900',
                'tanggal_join' => '2024-04-05',
                'alamat' => 'Jl. Kol. H. Burlian Km 9, Palembang',
                'status_member' => 'Member',
                'potongan_persen' => 0,
            ],
        ];

        foreach ($pelangganList as $plg) {
            Pelanggan::create($plg);
        }

        // 4. Seed Data Master Barang
        $barangList = [
            [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Huebsch Front Load Washer 15kg',
                'kategori' => 'Mesin Cuci Commercial',
                'spesifikasi' => '15.0 Kg • 950W/220V • 683×704×1027 mm • Inverter Heavy Duty',
                'satuan' => 'Unit',
                'harga' => 68500000,
                'stok' => 12,
                'batas_minimum' => 3,
            ],
            [
                'kode_barang' => 'BRG-002',
                'nama_barang' => 'Dryer Gas Speed Queen 10.5kg',
                'kategori' => 'Mesin Pengering Gas',
                'spesifikasi' => '10.5 Kg • Gas LPG • Motor 450W • Waktu Kering 35 Menit',
                'satuan' => 'Unit',
                'harga' => 34000000,
                'stok' => 17,
                'batas_minimum' => 4,
            ],
            [
                'kode_barang' => 'BRG-003',
                'nama_barang' => 'Solenoid Valve Triple 220V CEME',
                'kategori' => 'Suku Cadang (Spareparts)',
                'spesifikasi' => 'Triple 180° • 220V AC • Drat 3/4" • 50Hz Original Italy',
                'satuan' => 'Pcs',
                'harga' => 1450000,
                'stok' => 2,
                'batas_minimum' => 10, // Kritis
            ],
            [
                'kode_barang' => 'BRG-004',
                'nama_barang' => 'Pompa Drain Mesin Cuci Universal Askoll',
                'kategori' => 'Suku Cadang (Spareparts)',
                'spesifikasi' => 'Daya 30W • 20 L/min • 220V AC • Terminal 2 Pin',
                'satuan' => 'Pcs',
                'harga' => 520000,
                'stok' => 15,
                'batas_minimum' => 5, // Aman
            ],
            [
                'kode_barang' => 'BRG-005',
                'nama_barang' => 'Xentra Pro Liquid Detergent 20L',
                'kategori' => 'Chemical & Detergent',
                'spesifikasi' => 'Jerigen 20L • Low Foam Konsentrat • Anti-Bakterial pH 8.0',
                'satuan' => 'Jerigen',
                'harga' => 480000,
                'stok' => 42,
                'batas_minimum' => 15, // Aman
            ],
            [
                'kode_barang' => 'BRG-006',
                'nama_barang' => 'Selang Gas Industri 50M Roll',
                'kategori' => 'Aksesoris & Perlengkapan',
                'spesifikasi' => '50 Meter • ID 3/8" • 50 Bar Kawat Baja SNI',
                'satuan' => 'Roll',
                'harga' => 1250000,
                'stok' => 6,
                'batas_minimum' => 2, // Aman
            ],
            [
                'kode_barang' => 'BRG-007',
                'nama_barang' => 'Xentra Double Blower Heavy Dryer 50kg',
                'kategori' => 'Mesin Pengering Gas',
                'spesifikasi' => '50 Kg • Burner Riello Gas LPG • Radial Airflow 380V',
                'satuan' => 'Unit',
                'harga' => 95000000,
                'stok' => 3,
                'batas_minimum' => 3, // Menipis
            ],
            [
                'kode_barang' => 'BRG-008',
                'nama_barang' => 'Delta VFD-M 5.5kW Inverter Motor Control',
                'kategori' => 'Drive & Electrical',
                'spesifikasi' => '3-Phase 380V 5.5kW • Modul Pengatur Frekuensi Putaran Spin',
                'satuan' => 'Pcs',
                'harga' => 5250000,
                'stok' => 2,
                'batas_minimum' => 5, // Kritis
            ],
            [
                'kode_barang' => 'BRG-009',
                'nama_barang' => 'Bearing Heavy Duty SKF Explorer 6312-2RS1',
                'kategori' => 'Suku Cadang (Spareparts)',
                'spesifikasi' => 'Seal Ganda Tahan Air & Panas • As Drum Heavy Duty',
                'satuan' => 'Pcs',
                'harga' => 385000,
                'stok' => 27,
                'batas_minimum' => 15, // Aman
            ],
            [
                'kode_barang' => 'BRG-010',
                'nama_barang' => 'V-Belt Mesin Cuci Commercial Speed Queen',
                'kategori' => 'Suku Cadang (Spareparts)',
                'spesifikasi' => 'Profil V Anti-Slip • Panjang 1240 mm Heavy Transmission',
                'satuan' => 'Pcs',
                'harga' => 275000,
                'stok' => 3,
                'batas_minimum' => 10, // Kritis
            ],
            [
                'kode_barang' => 'BRG-011',
                'nama_barang' => 'LG Giant C Pro Washer 13kg Inverter',
                'kategori' => 'Mesin Cuci Commercial',
                'spesifikasi' => '13.0 Kg • Inverter Direct Drive • Drum Miring 10 Derajat',
                'satuan' => 'Unit',
                'harga' => 28500000,
                'stok' => 5,
                'batas_minimum' => 3, // Aman
            ],
            [
                'kode_barang' => 'BRG-012',
                'nama_barang' => 'Motor Drain Samsung WF Commercial',
                'kategori' => 'Suku Cadang (Spareparts)',
                'spesifikasi' => 'Motor Katup Buang 220V 50Hz 35W Shaded Pole',
                'satuan' => 'Pcs',
                'harga' => 420000,
                'stok' => 2,
                'batas_minimum' => 10, // Kritis
            ],
        ];

        foreach ($barangList as $brg) {
            Barang::create($brg);
        }

        // 5. Seed Transaksi Stok Masuk & Riwayat
        $stokMasukData = [
            [
                'kode_masuk' => 'MSK-2026-001',
                'kode_barang' => 'BRG-001',
                'kode_pemasok' => 'PMS-001',
                'kode_user' => $admin->id,
                'tanggal_masuk' => Carbon::now()->subDays(10)->toDateString(),
                'jumlah' => 6,
                'keterangan' => 'Penerimaan Batch 1 Mesin Cuci Huebsch (PO-2026-081)',
                'stok_awal' => 7,
            ],
            [
                'kode_masuk' => 'MSK-2026-002',
                'kode_barang' => 'BRG-002',
                'kode_pemasok' => 'PMS-001',
                'kode_user' => $admin->id,
                'tanggal_masuk' => Carbon::now()->subDays(8)->toDateString(),
                'jumlah' => 6,
                'keterangan' => 'Pengadaan Dryer Gas Speed Queen (PO-2026-082)',
                'stok_awal' => 12,
            ],
            [
                'kode_masuk' => 'MSK-2026-003',
                'kode_barang' => 'BRG-005',
                'kode_pemasok' => 'PMS-003',
                'kode_user' => $admin->id,
                'tanggal_masuk' => Carbon::now()->subDays(4)->toDateString(),
                'jumlah' => 20,
                'keterangan' => 'Restock Rutin Deterjen Cair 20L (PO-2026-089)',
                'stok_awal' => 22,
            ],
        ];

        $i = 1;
        foreach ($stokMasukData as $sm) {
            StokMasuk::create([
                'kode_masuk' => $sm['kode_masuk'],
                'kode_barang' => $sm['kode_barang'],
                'kode_pemasok' => $sm['kode_pemasok'],
                'kode_user' => $sm['kode_user'],
                'tanggal_masuk' => $sm['tanggal_masuk'],
                'jumlah' => $sm['jumlah'],
                'keterangan' => $sm['keterangan'],
            ]);

            RiwayatStok::create([
                'kode_riwayat' => 'RWY-' . str_pad($i++, 4, '0', STR_PAD_LEFT),
                'kode_barang' => $sm['kode_barang'],
                'kode_user' => $admin->id,
                'jenis_transaksi' => 'Masuk',
                'jumlah' => $sm['jumlah'],
                'stok_sebelum' => $sm['stok_awal'],
                'stok_sesudah' => $sm['stok_awal'] + $sm['jumlah'],
                'tanggal' => Carbon::parse($sm['tanggal_masuk'])->setTime(10, 30),
                'keterangan' => $sm['keterangan'],
            ]);
        }

        // 6. Seed Transaksi Stok Keluar & Detail & Riwayat
        $stokKeluarData = [
            [
                'kode_keluar' => 'KLR-2026-001',
                'kode_pelanggan' => 'PLG-001',
                'kode_user' => $admin->id,
                'tanggal_keluar' => Carbon::now()->subDays(3)->toDateString(),
                'keterangan' => 'Instalasi Baru Mitra Demang Lebar (SJ-2026-091)',
                'barang' => [
                    ['kode_barang' => 'BRG-001', 'jumlah' => 1, 'stok_awal' => 13],
                    ['kode_barang' => 'BRG-002', 'jumlah' => 1, 'stok_awal' => 18],
                ],
            ],
            [
                'kode_keluar' => 'KLR-2026-002',
                'kode_pelanggan' => 'PLG-003',
                'kode_user' => $admin->id,
                'tanggal_keluar' => Carbon::now()->subDays(1)->toDateString(),
                'keterangan' => 'Penggantian Part Servis Berkala Hotel Santika (WO-SRV-408)',
                'barang' => [
                    ['kode_barang' => 'BRG-003', 'jumlah' => 2, 'stok_awal' => 4],
                ],
            ],
        ];

        $detailIdx = 1;
        foreach ($stokKeluarData as $sk) {
            $subtotal = collect($sk['barang'])->sum(function ($item) {
                $barang = Barang::where('kode_barang', $item['kode_barang'])->firstOrFail();
                return $item['jumlah'] * (float) $barang->harga;
            });
            $jerigenQuantity = collect($sk['barang'])->sum(function ($item) {
                $barang = Barang::where('kode_barang', $item['kode_barang'])->firstOrFail();
                return strcasecmp(trim((string) $barang->satuan), 'Jerigen') === 0
                    ? $item['jumlah']
                    : 0;
            });
            $pelanggan = Pelanggan::where('kode_pelanggan', $sk['kode_pelanggan'])->firstOrFail();
            $discount = $pelanggan->status_member === 'Member'
                ? $jerigenQuantity * Pelanggan::MEMBER_DISCOUNT_PER_JERIGEN
                : 0;

            $keluar = StokKeluar::create([
                'kode_keluar' => $sk['kode_keluar'],
                'kode_pelanggan' => $sk['kode_pelanggan'],
                'kode_user' => $sk['kode_user'],
                'tanggal_keluar' => $sk['tanggal_keluar'],
                'keterangan' => $sk['keterangan'],
                'subtotal' => $subtotal,
                'potongan_persen' => 0,
                'potongan' => $discount,
                'total' => $subtotal - $discount,
            ]);

            foreach ($sk['barang'] as $item) {
                DetailStokKeluar::create([
                    'kode_detail' => 'DTL-' . str_pad($detailIdx++, 4, '0', STR_PAD_LEFT),
                    'kode_keluar' => $keluar->kode_keluar,
                    'kode_barang' => $item['kode_barang'],
                    'jumlah' => $item['jumlah'],
                ]);

                RiwayatStok::create([
                    'kode_riwayat' => 'RWY-' . str_pad($i++, 4, '0', STR_PAD_LEFT),
                    'kode_barang' => $item['kode_barang'],
                    'kode_user' => $admin->id,
                    'jenis_transaksi' => 'Keluar',
                    'jumlah' => $item['jumlah'],
                    'stok_sebelum' => $item['stok_awal'],
                    'stok_sesudah' => $item['stok_awal'] - $item['jumlah'],
                    'tanggal' => Carbon::parse($sk['tanggal_keluar'])->setTime(14, 15),
                    'keterangan' => $sk['keterangan'],
                ]);
            }
        }

        // 7. Seed Riwayat Pengeluaran Tambahan Periode Mei 2026 (Audit Rekapitulasi - Total 695 Unit)
        $meiLogs = [
            ['kode_riwayat' => 'LOG-20260502-019', 'kode_barang' => 'BRG-005', 'jenis_transaksi' => 'Keluar', 'jumlah' => 250, 'stok_sebelum' => 300, 'stok_sesudah' => 50, 'tanggal' => '2026-05-02 09:15:00', 'keterangan' => 'Pengiriman Pasokan Bulanan Mitra Hotel Santika Premiere Palembang'],
            ['kode_riwayat' => 'LOG-20260507-024', 'kode_barang' => 'BRG-009', 'jenis_transaksi' => 'Keluar', 'jumlah' => 40, 'stok_sebelum' => 70, 'stok_sesudah' => 30, 'tanggal' => '2026-05-07 11:30:00', 'keterangan' => 'Pergantian Sparepart Servis Rutin 10 Mesin Koin Laundry Plaju'],
            ['kode_riwayat' => 'LOG-20260512-031', 'kode_barang' => 'BRG-006', 'jenis_transaksi' => 'Keluar', 'jumlah' => 15, 'stok_sebelum' => 22, 'stok_sesudah' => 7, 'tanggal' => '2026-05-12 14:00:00', 'keterangan' => 'Proyek Instalasi Jalur Distribusi Gas LPG Laundry Demang Lebar'],
            ['kode_riwayat' => 'LOG-20260516-042', 'kode_barang' => 'BRG-004', 'jenis_transaksi' => 'Keluar', 'jumlah' => 35, 'stok_sebelum' => 52, 'stok_sesudah' => 17, 'tanggal' => '2026-05-16 10:45:00', 'keterangan' => 'Penggantian Katup & Pompa Pembuangan Mitra Sukarami'],
            ['kode_riwayat' => 'LOG-20260521-055', 'kode_barang' => 'BRG-003', 'jenis_transaksi' => 'Keluar', 'jumlah' => 50, 'stok_sebelum' => 55, 'stok_sesudah' => 5, 'tanggal' => '2026-05-21 13:20:00', 'keterangan' => 'Distribusi Valve Inlet Spareparts Gudang Palembang'],
            ['kode_riwayat' => 'LOG-20260524-063', 'kode_barang' => 'BRG-010', 'jenis_transaksi' => 'Keluar', 'jumlah' => 60, 'stok_sebelum' => 68, 'stok_sesudah' => 8, 'tanggal' => '2026-05-24 15:10:00', 'keterangan' => 'Restock Sabuk V-Belt Teknisi Servis Lapangan CV Xentra'],
            ['kode_riwayat' => 'LOG-20260527-077', 'kode_barang' => 'BRG-005', 'jenis_transaksi' => 'Keluar', 'jumlah' => 240, 'stok_sebelum' => 290, 'stok_sesudah' => 50, 'tanggal' => '2026-05-27 16:30:00', 'keterangan' => 'Pengiriman Chemical Detergent Jerigen Batch 2 Mitra Klin Sukarami'],
            ['kode_riwayat' => 'LOG-20260529-088', 'kode_barang' => 'BRG-001', 'jenis_transaksi' => 'Keluar', 'jumlah' => 3, 'stok_sebelum' => 16, 'stok_sesudah' => 13, 'tanggal' => '2026-05-29 11:00:00', 'keterangan' => 'Pengiriman & Setting Mesin Cuci Huebsch Komersial 15kg Baru'],
            ['kode_riwayat' => 'LOG-20260530-092', 'kode_barang' => 'BRG-002', 'jenis_transaksi' => 'Keluar', 'jumlah' => 2, 'stok_sebelum' => 21, 'stok_sesudah' => 19, 'tanggal' => '2026-05-30 14:40:00', 'keterangan' => 'Pengiriman & Uji Coba Dryer Gas Speed Queen 10.5kg Mitra Demang'],
        ];

        foreach ($meiLogs as $mlog) {
            RiwayatStok::firstOrCreate(
                ['kode_riwayat' => $mlog['kode_riwayat']],
                array_merge($mlog, ['kode_user' => $admin->id])
            );
        }
    }
}
