import * as XLSX from 'xlsx';
import type { Barang, TransaksiStok } from '../types';

export const exportBarangToExcel = (items: Barang[], fileName = 'Katalog_Data_Barang_Xentra.xlsx') => {
  const exportData = items.map((item, idx) => ({
    'No': idx + 1,
    'Kode Barang': item.id,
    'Nama Barang': item.nama,
    'Merek': item.merek,
    'Kategori': item.kategori,
    'Spesifikasi': item.spesifikasi,
    'Pemasok Utama': item.pemasokUtama,
    'Stok Aktual': item.stokAktual,
    'Satuan': item.satuan,
    'Batas Minimum': item.batasMin,
    'Status Stok': item.statusStok,
    'Harga Satuan (Rp)': item.nilaiSatuan,
    'Nilai Total (Rp)': item.stokAktual * item.nilaiSatuan,
  }));

  const worksheet = XLSX.utils.json_to_sheet(exportData);
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, 'Data Master Barang');
  XLSX.writeFile(workbook, fileName);
};

export const exportMutasiToExcel = (transactions: TransaksiStok[], fileName = 'Riwayat_Mutasi_Stok_Xentra.xlsx') => {
  const exportData = transactions.map((t, idx) => ({
    'No': idx + 1,
    'ID Transaksi': t.id,
    'Tanggal': t.tanggal,
    'Waktu': t.waktu,
    'Kode Barang': t.barangId,
    'Nama Barang': t.barangNama,
    'Jenis Mutasi': t.jenisTransaksi,
    'Stok Awal': t.stokAwal,
    'Perubahan': `${t.jenisTransaksi === 'Stok Masuk' ? '+' : '-'}${t.jumlah} ${t.satuan}`,
    'Stok Akhir': t.stokAkhir,
    'Pihak Terkait (Penerima/Pemasok)': t.penerimaPemasok,
    'Admin': t.admin,
    'Keterangan & Referensi': t.keterangan,
  }));

  const worksheet = XLSX.utils.json_to_sheet(exportData);
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, 'Riwayat Mutasi');
  XLSX.writeFile(workbook, fileName);
};

export const exportLaporanToExcel = (items: Barang[], fileName = 'Laporan_Persediaan_Stok_Xentra.xlsx') => {
  const exportData = items.map((item, idx) => ({
    'No': idx + 1,
    'Kode Barang': item.id,
    'Nama Barang & Spesifikasi': `${item.nama} - ${item.spesifikasi}`,
    'Kategori': item.kategori,
    'Stok Awal': item.stokAwal,
    'Masuk (+)': item.totalMasukBulanIni,
    'Keluar (-)': item.totalKeluarBulanIni,
    'Stok Akhir': item.stokAktual,
    'Satuan': item.satuan,
    'Nilai Satuan (Rp)': item.nilaiSatuan,
    'Estimasi Total Nilai (Rp)': item.stokAktual * item.nilaiSatuan,
    'Status Stok': item.statusStok,
    'Admin Validasi': 'Budi Santoso',
  }));

  const worksheet = XLSX.utils.json_to_sheet(exportData);
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, 'Laporan Persediaan');
  XLSX.writeFile(workbook, fileName);
};
