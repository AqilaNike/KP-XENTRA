import React, { useState } from 'react';
import {
  Download,
  Plus,
  Boxes,
  Layers,
  ArrowDownRight,
  ArrowUpRight,
  AlertTriangle,
  History,
  CheckCircle2,
  ChevronLeft,
  ChevronRight,
  Clock,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';
import { exportMutasiToExcel } from '../../utils/exportExcel';
import { formatNumber } from '../../utils/formatters';

export const DashboardView: React.FC = () => {
  const {
    barangList,
    transaksiList,
    currentUser,
    setCurrentView,
    openInputModalWith,
    showToast,
  } = useInventory();

  const [activeTab, setActiveTab] = useState<'Semua' | 'Masuk' | 'Keluar'>('Semua');
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 4;

  // Urgent parts for Peringatan Batas Minimum Stok
  const urgentParts = [
    {
      code: 'BRG-011',
      name: 'V-Belt Mesin Cuci Commercial Speed Queen',
      category: 'Heavy Duty Transmission',
      available: 3,
      min: 10,
      unit: 'pcs',
      status: 'Kritis',
      statusColor: 'bg-red-50 text-red-600 border-red-200',
      progressColor: 'bg-red-500',
    },
    {
      code: 'BRG-012',
      name: 'Drain Valve 2 Inch Maytag Industrial',
      category: 'Plumbing & Valves',
      available: 5,
      min: 12,
      unit: 'pcs',
      status: 'Kritis',
      statusColor: 'bg-red-50 text-red-600 border-red-200',
      progressColor: 'bg-red-500',
    },
    {
      code: 'BRG-013',
      name: 'Inverter Motor 3 Phase 2.2kW LG Commercial',
      category: 'Drive & Electrical',
      available: 2,
      min: 5,
      unit: 'unit',
      status: 'Peringatan',
      statusColor: 'bg-amber-50 text-amber-700 border-amber-200',
      progressColor: 'bg-amber-500',
    },
    {
      code: 'BRG-014',
      name: 'Selang Inlet Air Panas High-Pressure',
      category: 'Piping & Connection',
      available: 8,
      min: 15,
      unit: 'roll',
      status: 'Peringatan',
      statusColor: 'bg-amber-50 text-amber-700 border-amber-200',
      progressColor: 'bg-amber-500',
    },
  ];

  // Filter transactions
  const filteredTransactions = transaksiList.filter((trx) => {
    if (activeTab === 'Masuk') return trx.jenisTransaksi === 'Stok Masuk';
    if (activeTab === 'Keluar') return trx.jenisTransaksi === 'Stok Keluar';
    return true;
  });

  const totalPages = Math.ceil(filteredTransactions.length / itemsPerPage);
  const displayedTransactions = filteredTransactions.slice(
    (currentPage - 1) * itemsPerPage,
    currentPage * itemsPerPage
  );

  const handleExportDaily = () => {
    exportMutasiToExcel(transaksiList, 'Ringkasan_Harian_Xentra_Palembang.xlsx');
    showToast('Ringkasan harian berhasil diekspor ke Excel!', 'success');
  };

  const totalStokFisik = barangList.reduce((acc, curr) => acc + curr.stokAktual, 0);

  return (
    <div className="space-y-6 pb-12 animate-in fade-in duration-200">
      {/* 1. Welcome Banner */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div>
          <div className="inline-flex items-center space-x-2 px-3 py-1 bg-blue-50 border border-blue-200 rounded-full text-blue-700 text-xs font-semibold mb-3">
            <CheckCircle2 className="w-3.5 h-3.5 text-blue-600" />
            <span className="tracking-wide">OPERASIONAL PALEMBANG • SHIFT PAGI AKTIF</span>
          </div>
          <h2 className="text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight">
            Selamat Datang, {currentUser.nama}
          </h2>
          <p className="text-sm text-slate-500 mt-1 max-w-2xl leading-relaxed">
            Pantau ketersediaan barang dan ringkasan pergerakan stok harian CV Xentra Mesin Laundry Palembang.
          </p>
        </div>

        {/* Right Action Box inside Banner */}
        <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200/70">
          <div className="flex items-center space-x-2 px-3 py-1.5">
            <span className="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
            <div>
              <p className="text-[10px] uppercase font-bold text-slate-400">Status Stok</p>
              <p className="text-xs font-bold text-slate-700">Normal & Ter-update</p>
            </div>
          </div>

          <div className="h-8 w-px bg-slate-200 hidden sm:block"></div>

          <button
            onClick={handleExportDaily}
            className="flex items-center justify-center space-x-2 px-4 py-2.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-sm transition-colors"
          >
            <Download className="w-3.5 h-3.5 text-slate-600" />
            <span>Ekspor Harian</span>
          </button>

          <button
            onClick={() => openInputModalWith('Stok Masuk')}
            className="flex items-center justify-center space-x-2 px-4 py-2.5 bg-[#dc2626] hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-red-600/30 transition-colors"
          >
            <Plus className="w-4 h-4" />
            <span>Input Transaksi</span>
          </button>
        </div>
      </div>

      {/* 2. Top Metric Cards (4 cards) */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {/* Card 1: Total Jenis Barang */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow">
          <div className="flex items-center justify-between">
            <span className="text-xs font-semibold text-slate-500 uppercase tracking-wider">
              Total Jenis Barang
            </span>
            <div className="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
              <Boxes className="w-5 h-5" />
            </div>
          </div>
          <div className="mt-3 flex items-baseline space-x-2">
            <span className="text-3xl font-extrabold text-slate-900 tracking-tight">148</span>
            <span className="text-xs font-bold text-slate-500">Jenis</span>
          </div>
          <p className="text-xs text-slate-400 mt-1">Barang</p>
          <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-xs font-medium text-emerald-600">
            <span className="mr-1">↗</span>
            <span>+12 Barang baru</span>
            <span className="text-slate-400 ml-1.5 font-normal">Bulan ini</span>
          </div>
        </div>

        {/* Card 2: Total Stok Barang */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow">
          <div className="flex items-center justify-between">
            <span className="text-xs font-semibold text-slate-500 uppercase tracking-wider">
              Total Stok Barang
            </span>
            <div className="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
              <Layers className="w-5 h-5" />
            </div>
          </div>
          <div className="mt-3 flex items-baseline space-x-2">
            <span className="text-3xl font-extrabold text-slate-900 tracking-tight">
              {formatNumber(totalStokFisik || 3420)}
            </span>
            <span className="text-xs font-bold text-slate-500">Unit</span>
          </div>
          <p className="text-xs text-slate-400 mt-1">Seluruh SKU & Persediaan</p>
          <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-xs font-medium text-blue-600">
            <CheckCircle2 className="w-3.5 h-3.5 mr-1" />
            <span>Fisik Terverifikasi</span>
          </div>
        </div>

        {/* Card 3: Stok Masuk Bulan Ini */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow">
          <div className="flex items-center justify-between">
            <span className="text-xs font-semibold text-slate-500 uppercase tracking-wider">
              Stok Masuk Bulan Ini
            </span>
            <div className="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
              <ArrowDownRight className="w-5 h-5" />
            </div>
          </div>
          <div className="mt-3 flex items-baseline space-x-2">
            <span className="text-3xl font-extrabold text-slate-900 tracking-tight">420</span>
            <span className="text-xs font-bold text-slate-500">Unit</span>
          </div>
          <p className="text-xs text-slate-400 mt-1">Inbound Delivery</p>
          <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-xs text-slate-600">
            <span className="font-semibold text-slate-800 mr-1">14 Pengiriman</span>
            <span className="text-slate-400">Dari Pemasok</span>
          </div>
        </div>

        {/* Card 4: Stok Keluar Bulan Ini */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-shadow">
          <div className="flex items-center justify-between">
            <span className="text-xs font-semibold text-slate-500 uppercase tracking-wider">
              Stok Keluar Bulan Ini
            </span>
            <div className="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
              <ArrowUpRight className="w-5 h-5" />
            </div>
          </div>
          <div className="mt-3 flex items-baseline space-x-2">
            <span className="text-3xl font-extrabold text-slate-900 tracking-tight">285</span>
            <span className="text-xs font-bold text-slate-500">Unit</span>
          </div>
          <p className="text-xs text-slate-400 mt-1">Outbound Delivery</p>
          <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-xs text-slate-600">
            <span className="font-semibold text-slate-800 mr-1">Klien & Teknisi</span>
            <span className="text-slate-400">Disalurkan</span>
          </div>
        </div>
      </div>

      {/* 3. Section: Peringatan Batas Minimum Stok */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div className="flex items-start space-x-3 mb-5">
          <div className="w-9 h-9 rounded-xl bg-red-50 text-red-600 flex items-center justify-center flex-shrink-0 mt-0.5 border border-red-100">
            <AlertTriangle className="w-5 h-5" />
          </div>
          <div>
            <div className="flex items-center space-x-2">
              <h3 className="text-base font-bold text-slate-900">
                Peringatan Batas Minimum Stok
              </h3>
              <span className="bg-red-600 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                4 Part Mendesak
              </span>
            </div>
            <p className="text-xs text-slate-500 mt-0.5">
              Suku cadang dan komponen krusial yang memerlukan restock untuk menghindari hambatan servis.
            </p>
          </div>
        </div>

        {/* 4 Warning Cards Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          {urgentParts.map((part) => {
            const percentage = Math.min(100, Math.round((part.available / part.min) * 100));
            return (
              <div
                key={part.code}
                onClick={() => openInputModalWith('Stok Masuk')}
                className="bg-slate-50/70 hover:bg-slate-100/80 cursor-pointer border border-slate-200/80 rounded-xl p-4 transition-all duration-150 group"
              >
                <div className="flex items-center justify-between mb-2">
                  <span className="text-xs font-bold text-slate-500">{part.code}</span>
                  <span
                    className={`text-[10px] font-bold px-2 py-0.5 rounded-md border ${part.statusColor}`}
                  >
                    ● {part.status}
                  </span>
                </div>
                <h4 className="font-bold text-slate-800 text-sm line-clamp-2 leading-snug group-hover:text-red-600 transition-colors">
                  {part.name}
                </h4>
                <p className="text-[11px] text-slate-400 mt-1">Kategori: {part.category}</p>

                <div className="mt-4 flex items-center justify-between text-xs">
                  <span className="text-slate-600">
                    Tersedia:{' '}
                    <strong className={part.status === 'Kritis' ? 'text-red-600' : 'text-blue-600'}>
                      {part.available} {part.unit}
                    </strong>
                  </span>
                  <span className="text-slate-400 text-[11px]">Min. {part.min} {part.unit}</span>
                </div>

                {/* Progress bar */}
                <div className="w-full h-1.5 bg-slate-200 rounded-full mt-2 overflow-hidden">
                  <div
                    className={`h-full rounded-full ${part.progressColor}`}
                    style={{ width: `${percentage}%` }}
                  ></div>
                </div>
              </div>
            );
          })}
        </div>
      </div>

      {/* 4. Section: Aktivitas Stok Terbaru */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
          <div>
            <h3 className="text-base font-bold text-slate-900">Aktivitas Stok Terbaru</h3>
            <p className="text-xs text-slate-500 mt-0.5">
              Log perpindahan barang masuk dan keluar di gudang Xentra Palembang secara real-time.
            </p>
          </div>

          <div className="flex items-center space-x-3">
            {/* Filter Tabs */}
            <div className="flex items-center p-1 bg-slate-100 rounded-xl border border-slate-200/70 text-xs font-semibold">
              {(['Semua', 'Masuk', 'Keluar'] as const).map((tab) => (
                <button
                  key={tab}
                  onClick={() => {
                    setActiveTab(tab);
                    setCurrentPage(1);
                  }}
                  className={`px-3 py-1.5 rounded-lg transition-all ${
                    activeTab === tab
                      ? 'bg-white text-slate-900 shadow-sm'
                      : 'text-slate-500 hover:text-slate-900'
                  }`}
                >
                  {tab}
                </button>
              ))}
            </div>

            {/* Button Lihat Semua Riwayat */}
            <button
              onClick={() => setCurrentView('riwayat')}
              className="flex items-center space-x-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200/70 text-slate-700 text-xs font-semibold rounded-xl transition-colors border border-slate-200"
            >
              <History className="w-3.5 h-3.5" />
              <span>Lihat Semua Riwayat</span>
            </button>
          </div>
        </div>

        {/* Transactions Table */}
        <div className="overflow-x-auto">
          <table className="w-full text-left text-xs">
            <thead>
              <tr className="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[11px] bg-slate-50/50">
                <th className="py-3 px-4">Waktu & Tanggal</th>
                <th className="py-3 px-4">Kode & Nama Barang</th>
                <th className="py-3 px-4">Jenis Transaksi</th>
                <th className="py-3 px-4">Jumlah</th>
                <th className="py-3 px-4">Penerima / Pemasok</th>
                <th className="py-3 px-4">Admin</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100 text-slate-700">
              {displayedTransactions.map((trx) => {
                const isMasuk = trx.jenisTransaksi === 'Stok Masuk';
                return (
                  <tr key={trx.id} className="hover:bg-slate-50/80 transition-colors">
                    <td className="py-3.5 px-4">
                      <div className="flex items-center space-x-2">
                        <Clock className="w-3.5 h-3.5 text-slate-400" />
                        <div>
                          <p className="font-bold text-slate-800">{trx.waktu}</p>
                          <p className="text-[11px] text-slate-400">{trx.tanggal}</p>
                        </div>
                      </div>
                    </td>

                    <td className="py-3.5 px-4">
                      <p className="font-bold text-slate-900 leading-snug">{trx.barangNama}</p>
                      <p className="text-[11px] text-slate-400 font-mono">{trx.barangId}</p>
                    </td>

                    <td className="py-3.5 px-4">
                      <span
                        className={`inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold ${
                          isMasuk
                            ? 'bg-blue-50 text-blue-700 border border-blue-200'
                            : 'bg-purple-50 text-purple-700 border border-purple-200'
                        }`}
                      >
                        {isMasuk ? (
                          <ArrowDownRight className="w-3 h-3 text-blue-600" />
                        ) : (
                          <ArrowUpRight className="w-3 h-3 text-purple-600" />
                        )}
                        <span>{trx.jenisTransaksi}</span>
                      </span>
                    </td>

                    <td className="py-3.5 px-4 font-extrabold text-sm">
                      <span className={isMasuk ? 'text-blue-600' : 'text-purple-600'}>
                        {isMasuk ? '+' : '-'}{trx.jumlah} {trx.satuan}
                      </span>
                    </td>

                    <td className="py-3.5 px-4">
                      <p className="font-semibold text-slate-800">{trx.penerimaPemasok}</p>
                      <p className="text-[11px] text-slate-400">{trx.keterangan}</p>
                    </td>

                    <td className="py-3.5 px-4">
                      <div className="flex items-center space-x-2">
                        <div className="w-7 h-7 rounded-full bg-slate-800 text-white font-bold text-[10px] flex items-center justify-center">
                          {trx.adminInisial}
                        </div>
                        <span className="font-medium text-slate-700">{trx.admin}</span>
                      </div>
                    </td>
                  </tr>
                );
              })}
            </tbody>
          </table>
        </div>

        {/* Pagination */}
        <div className="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-3">
          <p>
            Menampilkan {(currentPage - 1) * itemsPerPage + 1}-
            {Math.min(currentPage * itemsPerPage, filteredTransactions.length)} dari 420 transaksi bulan ini
          </p>

          <div className="flex items-center space-x-1.5">
            <button
              onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
              disabled={currentPage === 1}
              className="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 disabled:opacity-40"
            >
              <ChevronLeft className="w-4 h-4" />
            </button>
            {[1, 2, 3].map((page) => (
              <button
                key={page}
                onClick={() => setCurrentPage(page)}
                className={`w-7 h-7 rounded-lg font-bold text-xs ${
                  currentPage === page
                    ? 'bg-[#dc2626] text-white shadow-sm'
                    : 'border border-slate-200 hover:bg-slate-100 text-slate-700'
                }`}
              >
                {page}
              </button>
            ))}
            <span className="px-1 text-slate-400">...</span>
            <button
              onClick={() => setCurrentPage(42)}
              className={`w-7 h-7 rounded-lg font-bold text-xs ${
                currentPage === 42
                  ? 'bg-[#dc2626] text-white'
                  : 'border border-slate-200 hover:bg-slate-100 text-slate-700'
              }`}
            >
              42
            </button>
            <button
              onClick={() => setCurrentPage((p) => Math.min(totalPages || 42, p + 1))}
              disabled={currentPage === 42}
              className="p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 disabled:opacity-40"
            >
              <ChevronRight className="w-4 h-4" />
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};
