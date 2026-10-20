import React, { useState, useMemo } from 'react';
import {
  Printer,
  Download,
  Calendar,
  RotateCcw,
  Search,
  ArrowDownRight,
  ArrowUpRight,
  ChevronLeft,
  ChevronRight,
  TrendingDown,
  TrendingUp,
  Activity,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';
import { ItemThumbnail } from '../common/ItemThumbnail';
import { exportMutasiToExcel } from '../../utils/exportExcel';

export const RiwayatStokView: React.FC = () => {
  const { transaksiList, showToast } = useInventory();

  const [quickFilter, setQuickFilter] = useState<'hari-ini' | '7-hari' | 'bulan-ini'>('bulan-ini');
  const [searchTerm, setSearchTerm] = useState('');
  const [selectedType, setSelectedType] = useState('Semua Jenis Transaksi');
  const [selectedAdmin, setSelectedAdmin] = useState('Semua Admin');
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 10;

  // Filter transactions
  const filteredList = useMemo(() => {
    return transaksiList.filter((trx) => {
      const matchSearch =
        trx.barangNama.toLowerCase().includes(searchTerm.toLowerCase()) ||
        trx.barangId.toLowerCase().includes(searchTerm.toLowerCase()) ||
        trx.penerimaPemasok.toLowerCase().includes(searchTerm.toLowerCase()) ||
        trx.keterangan.toLowerCase().includes(searchTerm.toLowerCase());

      const matchType =
        selectedType === 'Semua Jenis Transaksi' || trx.jenisTransaksi === selectedType;

      const matchAdmin =
        selectedAdmin === 'Semua Admin' || trx.admin.toLowerCase().includes(selectedAdmin.toLowerCase());

      return matchSearch && matchType && matchAdmin;
    });
  }, [transaksiList, searchTerm, selectedType, selectedAdmin]);

  const totalPages = Math.ceil(filteredList.length / itemsPerPage);
  const displayedList = filteredList.slice(
    (currentPage - 1) * itemsPerPage,
    currentPage * itemsPerPage
  );

  const handleResetFilter = () => {
    setSearchTerm('');
    setSelectedType('Semua Jenis Transaksi');
    setSelectedAdmin('Semua Admin');
    setQuickFilter('bulan-ini');
    setCurrentPage(1);
    showToast('Filter mutasi stok berhasil di-reset.', 'info');
  };

  const handlePrintAudit = () => {
    window.print();
  };

  const handleExport = () => {
    exportMutasiToExcel(transaksiList, 'Riwayat_Audit_Stok_Xentra_Palembang.xlsx');
    showToast('Riwayat mutasi stok berhasil diekspor ke Excel!', 'success');
  };

  return (
    <div className="space-y-6 pb-12 animate-in fade-in duration-200">
      {/* 1. Header Area */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h2 className="text-2xl font-extrabold text-slate-900 tracking-tight">
            Riwayat Stok
          </h2>
          <p className="text-xs sm:text-sm text-slate-500 mt-1">
            Pencatatan real-time seluruh mutasi mesin cuci industri, dryer, dan suku cadang Gudang Palembang.
          </p>
        </div>

        <div className="flex items-center space-x-2.5">
          <button
            onClick={handlePrintAudit}
            className="flex items-center space-x-2 px-4 py-2.5 bg-[#dc2626] hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-red-600/30 transition-colors"
          >
            <Printer className="w-4 h-4" />
            <span>Cetak Lembar Audit</span>
          </button>

          <button
            onClick={handleExport}
            className="flex items-center space-x-2 px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-sm transition-colors"
          >
            <Download className="w-4 h-4 text-slate-500" />
            <span>Ekspor Excel / CSV</span>
          </button>
        </div>
      </div>

      {/* 2. Stat Cards (3 Cards) */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {/* VOLUME LOG BULAN INI */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              VOLUME LOG BULAN INI
            </p>
            <div className="mt-2 flex items-baseline space-x-2">
              <span className="text-3xl font-extrabold text-slate-900 tracking-tight">
                705
              </span>
              <span className="text-xs font-bold text-slate-500">Transaksi</span>
            </div>
            <p className="text-xs text-slate-400 mt-1">Total aktivitas transaksi bulan ini</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <Activity className="w-6 h-6" />
          </div>
        </div>

        {/* AKUMULASI UNIT MASUK */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              AKUMULASI UNIT MASUK
            </p>
            <div className="mt-2 flex items-baseline space-x-1">
              <span className="text-3xl font-extrabold text-blue-600 tracking-tight">
                +420
              </span>
              <span className="text-xs font-bold text-slate-500 ml-1">Unit</span>
            </div>
            <p className="text-xs text-slate-400 mt-1">Total unit barang masuk</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <TrendingDown className="w-6 h-6" />
          </div>
        </div>

        {/* AKUMULASI UNIT KELUAR */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              AKUMULASI UNIT KELUAR
            </p>
            <div className="mt-2 flex items-baseline space-x-1">
              <span className="text-3xl font-extrabold text-red-600 tracking-tight">
                -285
              </span>
              <span className="text-xs font-bold text-slate-500 ml-1">Unit</span>
            </div>
            <p className="text-xs text-slate-400 mt-1">Total unit barang keluar</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
            <TrendingUp className="w-6 h-6" />
          </div>
        </div>
      </div>

      {/* 3. Filter Bar matching Screen 5 */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm space-y-3">
        <div className="flex flex-wrap items-center justify-between gap-3">
          {/* Quick Filter Buttons */}
          <div className="flex items-center space-x-1.5 p-1 bg-slate-100 rounded-xl border border-slate-200/70 text-xs font-semibold">
            <button
              onClick={() => setQuickFilter('hari-ini')}
              className={`px-3 py-1.5 rounded-lg transition-all ${
                quickFilter === 'hari-ini'
                  ? 'bg-white text-slate-900 shadow-sm'
                  : 'text-slate-500 hover:text-slate-900'
              }`}
            >
              Hari Ini
            </button>
            <button
              onClick={() => setQuickFilter('7-hari')}
              className={`px-3 py-1.5 rounded-lg transition-all ${
                quickFilter === '7-hari'
                  ? 'bg-white text-slate-900 shadow-sm'
                  : 'text-slate-500 hover:text-slate-900'
              }`}
            >
              7 Hari Terakhir
            </button>
            <button
              onClick={() => setQuickFilter('bulan-ini')}
              className={`px-3 py-1.5 rounded-lg transition-all ${
                quickFilter === 'bulan-ini'
                  ? 'bg-[#dc2626] text-white shadow-sm'
                  : 'text-slate-500 hover:text-slate-900'
              }`}
            >
              Bulan Ini
            </button>
          </div>

          {/* Date Picker */}
          <div className="flex items-center space-x-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700">
            <Calendar className="w-3.5 h-3.5 text-slate-500" />
            <span>01 Mei 2025 - 24 Mei 2026</span>
          </div>

          {/* Reset Filter Button */}
          <button
            onClick={handleResetFilter}
            className="flex items-center space-x-1 px-3 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition-colors border border-slate-200"
          >
            <RotateCcw className="w-3.5 h-3.5" />
            <span>Reset Filter</span>
          </button>
        </div>

        {/* Search, Type Dropdown, Admin Dropdown */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-3 pt-2 border-t border-slate-100">
          <div className="relative">
            <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              placeholder="Cari nama atau kode barang (cth: BRG-001)"
              value={searchTerm}
              onChange={(e) => {
                setSearchTerm(e.target.value);
                setCurrentPage(1);
              }}
              className="w-full pl-10 pr-4 py-2 bg-slate-50 hover:bg-slate-100/60 focus:bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
            />
          </div>

          <div>
            <select
              value={selectedType}
              onChange={(e) => {
                setSelectedType(e.target.value);
                setCurrentPage(1);
              }}
              className="w-full py-2 px-3 bg-slate-50 text-xs text-slate-700 font-medium rounded-xl border border-slate-200 focus:outline-none"
            >
              <option value="Semua Jenis Transaksi">Semua Jenis Transaksi</option>
              <option value="Stok Masuk">Stok Masuk</option>
              <option value="Stok Keluar">Stok Keluar</option>
            </select>
          </div>

          <div>
            <select
              value={selectedAdmin}
              onChange={(e) => {
                setSelectedAdmin(e.target.value);
                setCurrentPage(1);
              }}
              className="w-full py-2 px-3 bg-slate-50 text-xs text-slate-700 font-medium rounded-xl border border-slate-200 focus:outline-none"
            >
              <option value="Semua Admin">Semua Admin</option>
              <option value="Budi Santoso">Budi Santoso</option>
              <option value="Rian Hidayat">Rian Hidayat</option>
              <option value="Teknisi Agus">Teknisi Agus</option>
              <option value="Siti Rahma">Siti Rahma</option>
            </select>
          </div>
        </div>
      </div>

      {/* 4. Table: Daftar Mutasi Stok Terperinci */}
      <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div className="p-4 border-b border-slate-100 flex items-center justify-between">
          <div className="flex items-center space-x-2">
            <h3 className="font-extrabold text-slate-900 text-sm">
              Daftar Mutasi Stok Terperinci
            </h3>
            <span className="text-xs font-semibold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">
              705 Entri
            </span>
          </div>
          <span className="text-[11px] text-slate-400">Menampilkan 1 - 10 data per halaman</span>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-left text-xs">
            <thead>
              <tr className="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[11px] bg-slate-50/70">
                <th className="py-3.5 px-4">Tanggal & Waktu</th>
                <th className="py-3.5 px-3">Kode Barang</th>
                <th className="py-3.5 px-4">Nama Barang</th>
                <th className="py-3.5 px-3 text-center">Jenis Mutasi</th>
                <th className="py-3.5 px-3 text-right">Stok Awal</th>
                <th className="py-3.5 px-3 text-right font-extrabold">Perubahan</th>
                <th className="py-3.5 px-3 text-right font-extrabold">Stok Akhir</th>
                <th className="py-3.5 px-4">Admin</th>
                <th className="py-3.5 px-4">Keterangan</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100 text-slate-700">
              {displayedList.map((trx) => {
                const isMasuk = trx.jenisTransaksi === 'Stok Masuk';
                return (
                  <tr key={trx.id} className="hover:bg-slate-50/80 transition-colors">
                    <td className="py-3.5 px-4">
                      <p className="font-bold text-slate-800">{trx.tanggal}</p>
                      <p className="text-[11px] text-slate-400">{trx.waktu}</p>
                    </td>

                    <td className="py-3.5 px-3">
                      <span className="font-mono font-bold text-blue-700 bg-blue-50 border border-blue-200/80 px-2 py-0.5 rounded text-[11px]">
                        {trx.barangId}
                      </span>
                    </td>

                    <td className="py-3.5 px-4">
                      <div className="flex items-center space-x-3">
                        <ItemThumbnail type={trx.barangNama.toLowerCase().includes('dryer') ? 'dryer' : trx.barangNama.toLowerCase().includes('detergent') || trx.barangNama.toLowerCase().includes('sabun') ? 'chemical' : trx.barangNama.toLowerCase().includes('valve') ? 'valve' : trx.barangNama.toLowerCase().includes('inverter') ? 'inverter' : trx.barangNama.toLowerCase().includes('belt') ? 'belt' : 'washer'} className="w-8 h-8 flex-shrink-0" />
                        <div>
                          <p className="font-bold text-slate-900 leading-snug">{trx.barangNama}</p>
                          <p className="text-[11px] text-slate-400">{trx.barangKategori || 'Komponen Gudang'}</p>
                        </div>
                      </div>
                    </td>

                    <td className="py-3.5 px-3 text-center">
                      <span
                        className={`inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-[10px] font-bold ${
                          isMasuk
                            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                            : 'bg-red-50 text-red-600 border border-red-200'
                        }`}
                      >
                        {isMasuk ? (
                          <ArrowDownRight className="w-3 h-3 text-emerald-600" />
                        ) : (
                          <ArrowUpRight className="w-3 h-3 text-red-600" />
                        )}
                        <span>{trx.jenisTransaksi}</span>
                      </span>
                    </td>

                    <td className="py-3.5 px-3 text-right text-slate-600 font-medium">
                      {trx.stokAwal} {trx.satuan}
                    </td>

                    <td className="py-3.5 px-3 text-right">
                      <span
                        className={`font-black text-sm ${
                          isMasuk ? 'text-emerald-600' : 'text-red-600'
                        }`}
                      >
                        {isMasuk ? '+' : '-'}{trx.jumlah} {trx.satuan}
                      </span>
                    </td>

                    <td className="py-3.5 px-3 text-right font-black text-slate-900 text-sm">
                      {trx.stokAkhir} {trx.satuan}
                    </td>

                    <td className="py-3.5 px-4">
                      <div className="flex items-center space-x-2">
                        <div className="w-6 h-6 rounded-full bg-slate-800 text-white font-bold text-[9px] flex items-center justify-center">
                          {trx.adminInisial}
                        </div>
                        <span className="font-medium text-slate-800">{trx.admin}</span>
                      </div>
                    </td>

                    <td className="py-3.5 px-4 max-w-xs">
                      <p className="font-medium text-slate-700 leading-snug">{trx.keterangan}</p>
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>

        {/* Pagination matching Image 5 */}
        <div className="p-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-3">
          <p>
            Menampilkan 1 sampai 10 dari 705 entri mutasi
          </p>

          <div className="flex items-center space-x-1.5">
            <button
              onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
              disabled={currentPage === 1}
              className="flex items-center space-x-1 px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 disabled:opacity-40 font-medium"
            >
              <ChevronLeft className="w-3.5 h-3.5" />
              <span>Sebelumnya</span>
            </button>

            <button className="w-7 h-7 rounded-lg font-bold text-xs bg-[#dc2626] text-white shadow-sm">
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
              onClick={() => setCurrentPage(71)}
              className="w-7 h-7 rounded-lg font-bold text-xs border border-slate-200 hover:bg-slate-100 text-slate-700"
            >
              71
            </button>

            <button
              onClick={() => setCurrentPage((p) => Math.min(totalPages || 71, p + 1))}
              className="flex items-center space-x-1 px-2.5 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 font-medium"
            >
              <span>Selanjutnya</span>
              <ChevronRight className="w-3.5 h-3.5" />
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};
