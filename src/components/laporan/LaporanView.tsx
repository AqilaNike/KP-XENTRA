import React, { useState, useMemo } from 'react';
import {
  Printer,
  FileText,
  Download,
  Calendar,
  Building2,
  Boxes,
  Layers,
  AlertTriangle,
  Search,
  ShieldCheck,
  ChevronLeft,
  ChevronRight,
  Eye,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';
import { exportLaporanToExcel } from '../../utils/exportExcel';
import { formatRupiah } from '../../utils/formatters';

export const LaporanView: React.FC = () => {
  const { barangList, showToast, currentUser } = useInventory();
  const isOwner = currentUser.role === 'Owner';

  const [activeTab, setActiveTab] = useState<
    'ringkasan' | 'masuk' | 'keluar' | 'menipis'
  >('ringkasan');
  const [searchTerm, setSearchTerm] = useState('');
  const [selectedCategory, setSelectedCategory] = useState('Semua Kategori (Semua)');
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 7;

  // Filter items based on active tab and search
  const filteredItems = useMemo(() => {
    return barangList.filter((item) => {
      const matchSearch =
        item.nama.toLowerCase().includes(searchTerm.toLowerCase()) ||
        item.id.toLowerCase().includes(searchTerm.toLowerCase()) ||
        item.spesifikasi.toLowerCase().includes(searchTerm.toLowerCase());

      const matchCategory =
        selectedCategory === 'Semua Kategori (Semua)' || item.kategori === selectedCategory;

      if (!matchSearch || !matchCategory) return false;

      if (activeTab === 'masuk') return item.totalMasukBulanIni > 0;
      if (activeTab === 'keluar') return item.totalKeluarBulanIni > 0;
      if (activeTab === 'menipis')
        return item.statusStok === 'Menipis' || item.statusStok === 'Kritis';

      return true;
    });
  }, [barangList, searchTerm, selectedCategory, activeTab]);

  const totalPages = Math.ceil(filteredItems.length / itemsPerPage);
  const displayedItems = filteredItems.slice(
    (currentPage - 1) * itemsPerPage,
    currentPage * itemsPerPage
  );

  // Totals for summary footer
  const totalStokAwal = 3270;
  const totalMasuk = 845;
  const totalKeluar = 695;
  const totalStokAkhir = 3420;
  const totalEstimasiNilai = 1455500000;

  const handlePrint = () => {
    window.print();
  };

  const handleExportPDF = () => {
    showToast('Menyiapkan format PDF siap cetak untuk dokumen resmi...', 'info');
    setTimeout(() => {
      window.print();
    }, 500);
  };

  const handleDownloadExcel = () => {
    exportLaporanToExcel(barangList);
    showToast('Laporan Persediaan Stok berhasil diekspor ke Excel!', 'success');
  };

  return (
    <div className="space-y-6 pb-12 animate-in fade-in duration-200">
      {/* Owner Read-Only Indicator Banner */}
      {isOwner && (
        <div className="bg-amber-50 border border-amber-200 rounded-2xl p-4 flex items-center justify-between text-amber-900 text-xs">
          <div className="flex items-center space-x-2.5">
            <Eye className="w-4 h-4 text-amber-700" />
            <span className="font-semibold">
              Mode Pemantauan Owner (Hanya Lihat) — Akses pemantauan laporan resmi & audit inventaris. Seluruh tindakan perubahan data dan input transaksi dinonaktifkan.
            </span>
          </div>
          <span className="bg-amber-200 text-amber-900 px-2.5 py-0.5 rounded-full font-bold text-[10px]">
            Hanya Lihat
          </span>
        </div>
      )}

      {/* 1. Header with Official Document Reference */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
          <div>
            <div className="inline-flex items-center space-x-2 px-3 py-1 bg-blue-50 border border-blue-200 rounded-full text-blue-700 text-xs font-semibold mb-2">
              <span className="font-bold">DOKUMEN RESMI GUDANG</span>
              <span>•</span>
              <span className="font-mono">DOC/XTR-PLB/INV/2025/05</span>
            </div>
            <h2 className="text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight">
              Laporan Persediaan Stok
            </h2>
            <p className="text-xs sm:text-sm text-slate-500 mt-1">
              Ringkasan persediaan dan transaksi stok barang Xentra Mesin Laundry Palembang.
            </p>
          </div>

          {/* Controls: Date Picker, Warehouse, Action Buttons */}
          <div className="flex flex-wrap items-center gap-2.5">
            {/* Date Selector */}
            <div className="flex items-center space-x-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700">
              <Calendar className="w-3.5 h-3.5 text-slate-500" />
              <span>01 Mei 2026 - 31 Mei 2026</span>
            </div>

            {/* Warehouse Dropdown */}
            <div className="flex items-center space-x-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700">
              <Building2 className="w-3.5 h-3.5 text-slate-500" />
              <span>Gudang Utama Palembang</span>
            </div>

            {/* Print Button */}
            <button
              onClick={handlePrint}
              className="flex items-center space-x-1.5 px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-sm transition-colors"
            >
              <Printer className="w-3.5 h-3.5 text-slate-600" />
              <span>Cetak Laporan</span>
            </button>

            {/* Export PDF */}
            <button
              onClick={handleExportPDF}
              className="flex items-center space-x-1.5 px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-sm transition-colors"
            >
              <FileText className="w-3.5 h-3.5 text-slate-600" />
              <span>Ekspor PDF</span>
            </button>

            {/* Download Excel */}
            <button
              onClick={handleDownloadExcel}
              className="flex items-center space-x-1.5 px-4 py-2 bg-[#dc2626] hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-red-600/30 transition-colors"
            >
              <Download className="w-3.5 h-3.5" />
              <span>Download Excel</span>
            </button>
          </div>
        </div>
      </div>

      {/* 2. Stat Cards (3 Cards) */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {/* Total Barang */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              Total Barang
            </p>
            <div className="mt-2 flex items-baseline space-x-2">
              <span className="text-3xl font-extrabold text-slate-900 tracking-tight">148</span>
              <span className="text-xs font-bold text-slate-500">Barang</span>
            </div>
            <p className="text-xs text-slate-400 mt-1">Jenis Barang</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <Boxes className="w-6 h-6" />
          </div>
        </div>

        {/* Total Stok */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              Total Stok
            </p>
            <div className="mt-2 flex items-baseline space-x-2">
              <span className="text-3xl font-extrabold text-slate-900 tracking-tight">3.420</span>
              <span className="text-xs font-bold text-slate-500">Unit</span>
            </div>
            <p className="text-xs text-slate-400 mt-1">Jumlah Stok Keseluruhan</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <Layers className="w-6 h-6" />
          </div>
        </div>

        {/* Stok Menipis */}
        <div className="bg-white rounded-2xl border border-red-100 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-red-600 uppercase tracking-wider">
              Stok Menipis
            </p>
            <div className="mt-2 flex items-baseline space-x-2">
              <span className="text-3xl font-extrabold text-red-600 tracking-tight">7</span>
              <span className="text-xs font-bold text-slate-500">Barang</span>
            </div>
            <p className="text-xs text-red-500 mt-1 flex items-center font-medium">
              <span className="w-2 h-2 rounded-full bg-red-600 mr-1.5"></span>
              Barang dengan Stok di Bawah Minimum
            </p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
            <AlertTriangle className="w-6 h-6" />
          </div>
        </div>
      </div>

      {/* 3. Navigation Tabs inside Laporan */}
      <div className="flex items-center space-x-2 overflow-x-auto pb-1">
        <button
          onClick={() => {
            setActiveTab('ringkasan');
            setCurrentPage(1);
          }}
          className={`px-4 py-2 rounded-xl text-xs font-bold transition-all ${
            activeTab === 'ringkasan'
              ? 'bg-[#dc2626] text-white shadow-md shadow-red-600/30'
              : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
          }`}
        >
          Ringkasan Stok Terkini
        </button>

        <button
          onClick={() => {
            setActiveTab('masuk');
            setCurrentPage(1);
          }}
          className={`px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center space-x-1.5 ${
            activeTab === 'masuk'
              ? 'bg-[#dc2626] text-white shadow-md shadow-red-600/30'
              : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
          }`}
        >
          <span>Laporan Stok Masuk</span>
        </button>

        <button
          onClick={() => {
            setActiveTab('keluar');
            setCurrentPage(1);
          }}
          className={`px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center space-x-1.5 ${
            activeTab === 'keluar'
              ? 'bg-[#dc2626] text-white shadow-md shadow-red-600/30'
              : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
          }`}
        >
          <span>Laporan Stok Keluar</span>
          <span className="bg-red-500 text-white text-[10px] px-1.5 py-0.2 rounded-full font-bold">
            7
          </span>
        </button>

        <button
          onClick={() => {
            setActiveTab('menipis');
            setCurrentPage(1);
          }}
          className={`px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center space-x-1.5 ${
            activeTab === 'menipis'
              ? 'bg-[#dc2626] text-white shadow-md shadow-red-600/30'
              : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'
          }`}
        >
          <span>Laporan Stok Menipis</span>
        </button>
      </div>

      {/* 4. Filter Bar */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-3.5 shadow-sm flex flex-col md:flex-row items-center justify-between gap-3">
        <div className="relative flex-1 w-full">
          <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            placeholder="Cari Kode Barang atau Nama Barang"
            value={searchTerm}
            onChange={(e) => {
              setSearchTerm(e.target.value);
              setCurrentPage(1);
            }}
            className="w-full pl-10 pr-4 py-2 bg-slate-50 hover:bg-slate-100/60 focus:bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
          />
        </div>

        <div className="flex items-center space-x-2.5 w-full md:w-auto">
          <select
            value={selectedCategory}
            onChange={(e) => {
              setSelectedCategory(e.target.value);
              setCurrentPage(1);
            }}
            className="py-2 px-3 bg-slate-50 text-xs text-slate-700 font-medium rounded-xl border border-slate-200 focus:outline-none"
          >
            <option value="Semua Kategori (Semua)">Semua Kategori (Semua)</option>
            <option value="Mesin Cuci Commercial">Mesin Cuci Commercial</option>
            <option value="Mesin Pengering Gas">Mesin Pengering Gas</option>
            <option value="Suku Cadang (Spareparts)">Suku Cadang (Spareparts)</option>
            <option value="Chemical & Detergent">Chemical & Detergent</option>
            <option value="Drive & Electrical">Drive & Electrical</option>
          </select>

          <button className="flex items-center space-x-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 hover:bg-slate-100">
            <Calendar className="w-3.5 h-3.5 text-slate-500" />
            <span>Pilih Periode</span>
          </button>
        </div>
      </div>

      {/* 5. Main Report Table */}
      <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-xs">
            <thead>
              <tr className="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[10px] sm:text-[11px] bg-slate-50/70">
                <th className="py-3 px-3">No</th>
                <th className="py-3 px-3">Kode Barang</th>
                <th className="py-3 px-4">Nama Barang & Spesifikasi</th>
                <th className="py-3 px-3">Kategori Barang</th>
                <th className="py-3 px-3 text-right">Stok Awal</th>
                <th className="py-3 px-3 text-right text-blue-600">Masuk (+)</th>
                <th className="py-3 px-3 text-right text-purple-600">Keluar (-)</th>
                <th className="py-3 px-3 text-right font-extrabold">Stok Akhir</th>
                <th className="py-3 px-3 text-right">Nilai Satuan (Rp)</th>
                <th className="py-3 px-3 text-right">Estimasi Total (Rp)</th>
                <th className="py-3 px-3 text-center">Status Stok</th>
                <th className="py-3 px-3 text-center">Admin</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100 text-slate-700">
              {displayedItems.map((item, idx) => {
                const rowNo = String((currentPage - 1) * itemsPerPage + idx + 1).padStart(2, '0');
                const estimasiTotal = item.stokAktual * item.nilaiSatuan;

                return (
                  <tr key={item.id} className="hover:bg-slate-50/80 transition-colors">
                    <td className="py-3.5 px-3 font-medium text-slate-400">{rowNo}</td>

                    <td className="py-3.5 px-3">
                      <span className="font-bold text-red-600 font-mono text-[11px]">
                        {item.id}
                      </span>
                    </td>

                    <td className="py-3.5 px-4 max-w-xs">
                      <p className="font-bold text-slate-900 leading-snug">{item.nama}</p>
                      <p className="text-[11px] text-slate-400">{item.spesifikasi}</p>
                    </td>

                    <td className="py-3.5 px-3">
                      <p className="font-medium text-slate-800">{item.kategori}</p>
                    </td>

                    <td className="py-3.5 px-3 text-right font-medium text-slate-600">
                      {item.stokAwal}
                    </td>

                    <td className="py-3.5 px-3 text-right font-bold text-blue-600">
                      +{item.totalMasukBulanIni}
                    </td>

                    <td className="py-3.5 px-3 text-right font-bold text-purple-600">
                      -{item.totalKeluarBulanIni}
                    </td>

                    <td className="py-3.5 px-3 text-right font-extrabold text-slate-900 text-sm">
                      {item.stokAktual} {item.satuan}
                    </td>

                    <td className="py-3.5 px-3 text-right text-slate-600 font-mono">
                      {formatRupiah(item.nilaiSatuan)}
                    </td>

                    <td className="py-3.5 px-3 text-right font-bold text-slate-900 font-mono">
                      {formatRupiah(estimasiTotal)}
                    </td>

                    <td className="py-3.5 px-3 text-center">
                      <span
                        className={`inline-block px-2 py-0.5 rounded-full text-[10px] font-bold ${
                          item.statusStok === 'Normal'
                            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                            : item.statusStok === 'Kritis'
                            ? 'bg-red-50 text-red-600 border border-red-200'
                            : 'bg-amber-50 text-amber-700 border border-amber-200'
                        }`}
                      >
                        ● {item.statusStok}
                      </span>
                    </td>

                    <td className="py-3.5 px-3 text-center text-slate-500 font-medium">
                      Budi Santoso
                    </td>
                  </tr>
                );
              })}
            </tbody>

            {/* Table Summary Footer Row (Matching Image 3) */}
            <tfoot>
              <tr className="bg-blue-50/70 border-t-2 border-blue-200 font-bold text-slate-800">
                <td colSpan={4} className="py-3.5 px-4 text-xs font-black tracking-wider uppercase">
                  AKUMULASI TOTAL PERIODE MEI 2025 :
                </td>
                <td className="py-3.5 px-3 text-right">{totalStokAwal.toLocaleString('id-ID')}</td>
                <td className="py-3.5 px-3 text-right text-blue-600">+{totalMasuk}</td>
                <td className="py-3.5 px-3 text-right text-purple-600">-{totalKeluar}</td>
                <td className="py-3.5 px-3 text-right text-sm font-extrabold text-slate-900">
                  {totalStokAkhir.toLocaleString('id-ID')} Unit
                </td>
                <td className="py-3.5 px-3 text-right text-xs uppercase text-slate-500">Total</td>
                <td className="py-3.5 px-3 text-right font-black text-slate-900 text-sm font-mono">
                  {formatRupiah(totalEstimasiNilai)}
                </td>
                <td className="py-3.5 px-3 text-center">
                  <span className="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full bg-blue-600 text-white text-[10px] font-bold shadow-sm">
                    <ShieldCheck className="w-3 h-3" />
                    <span>Terverifikasi</span>
                  </span>
                </td>
                <td className="py-3.5 px-3 text-center text-slate-400">-</td>
              </tr>
            </tfoot>
          </table>
        </div>

        {/* Pagination matching Screen 3 */}
        <div className="p-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-3">
          <p>
            Menampilkan 1 - {displayedItems.length} dari total 148 SKU barang aktif di Gudang Utama Palembang
          </p>

          <div className="flex items-center space-x-1.5">
            <button
              onClick={() => setCurrentPage(1)}
              className="p-1 rounded-lg border border-slate-200 hover:bg-slate-100"
            >
              <ChevronLeft className="w-3.5 h-3.5" />
            </button>
            <button className="w-7 h-7 rounded-lg font-bold text-xs bg-[#181a1e] text-white">
              1
            </button>
            <button
              onClick={() => setCurrentPage(2)}
              className="w-7 h-7 rounded-lg font-bold text-xs border border-slate-200 hover:bg-slate-100 text-slate-700"
            >
              2
            </button>
            <button
              onClick={() => setCurrentPage(3)}
              className="w-7 h-7 rounded-lg font-bold text-xs border border-slate-200 hover:bg-slate-100 text-slate-700"
            >
              3
            </button>
            <span className="px-1 text-slate-400">...</span>
            <button
              onClick={() => setCurrentPage(15)}
              className="w-7 h-7 rounded-lg font-bold text-xs border border-slate-200 hover:bg-slate-100 text-slate-700"
            >
              15
            </button>
            <button
              onClick={() => setCurrentPage((p) => Math.min(totalPages || 15, p + 1))}
              disabled={currentPage === totalPages}
              className="p-1 rounded-lg border border-slate-200 hover:bg-slate-100 disabled:opacity-40"
            >
              <ChevronRight className="w-3.5 h-3.5" />
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};
