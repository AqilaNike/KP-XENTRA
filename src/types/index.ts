export type KategoriBarang =
  | 'Mesin Cuci Commercial'
  | 'Mesin Pengering Gas'
  | 'Suku Cadang (Spareparts)'
  | 'Chemical & Detergent'
  | 'Aksesoris & Perlengkapan'
  | 'Drive & Electrical';

export type StatusStok = 'Normal' | 'Menipis' | 'Kritis';

export type SatuanBarang = 'Unit' | 'Pcs' | 'Roll' | 'Jerigen' | 'Pail' | 'Set' | 'Drg';

export interface Barang {
  id: string; // e.g. BRG-001
  nama: string;
  merek: string;
  kategori: KategoriBarang;
  subKategori?: string;
  spesifikasi: string;
  dimensi?: string;
  pemasokUtama: string;
  asalPemasok?: string;
  stokAktual: number;
  stokAwal: number;
  batasMin: number;
  satuan: SatuanBarang;
  statusStok: StatusStok;
  nilaiSatuan: number; // Rupiah
  foto: string;
  totalMasukBulanIni: number;
  totalKeluarBulanIni: number;
  deskripsiLengkap?: string;
}

export type JenisTransaksi = 'Stok Masuk' | 'Stok Keluar';

export interface TransaksiStok {
  id: string; // e.g. TRX-2025-0810
  tanggal: string; // ISO date or "24 Mei 2025"
  waktu: string; // "14:20 WIB" or "14:20:18 WIB"
  barangId: string;
  barangNama: string;
  barangKategori?: string;
  jenisTransaksi: JenisTransaksi;
  jumlah: number;
  satuan: SatuanBarang;
  stokAwal: number;
  stokAkhir: number;
  penerimaPemasok: string; // e.g. "PT Indoteknik Laundry JKT" or "Laundry Express Demang Lebar"
  keterangan: string; // e.g. "Restock supplier pusat (PO-2025-081)"
  noReferensi?: string;
  admin: string; // e.g. "Budi Santoso", "Rian Hidayat"
  adminInisial: string; // "BS", "RH"
}

export interface UserProfile {
  id: string;
  nama: string;
  username?: string;
  role: 'Admin Operasional' | 'Owner';
  cabang: string;
  inisial: string;
  foto?: string;
  shift?: string;
}

export interface NotificationItem {
  id: string;
  title: string;
  message: string;
  time: string;
  type: 'alert' | 'info' | 'success';
  read: boolean;
}

export interface BulananStat {
  bulan: string; // "Jan", "Feb", "Mar", "Apr", "Mei"
  masuk: number;
  keluar: number;
}
