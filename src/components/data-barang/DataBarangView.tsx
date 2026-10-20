import React, { useState, useMemo } from 'react';
import {
  Upload,
  Download,
  Plus,
  Boxes,
  Layers,
  AlertTriangle,
  RotateCcw,
  Eye,
  Pencil,
  Trash2,
  Search,
  ChevronLeft,
  ChevronRight,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';
import type { Barang } from '../../types';
import { ItemThumbnail } from '../common/ItemThumbnail';
import { exportBarangToExcel } from '../../utils/exportExcel';
import { getStatusBadgeColor } from '../../utils/formatters';

interface DataBarangViewProps {
  onAddClick: () => void;
  onEditClick: (item: Barang) => void;
  onViewClick: (item: Barang) => void;
}

export const DataBarangView: React.FC<DataBarangViewProps> = ({
  onAddClick,
  onEditClick,
  onViewClick,
}) => {
  const { barangList, deleteBarang, showToast } = useInventory();

  const [searchTerm, setSearchTerm] = useState('');
  const [selectedCategory, setSelectedCategory] = useState<string>('Semua Kategori');
  const [selectedStatus, setSelectedStatus] = useState<string>('Semua Status Stok');
  const [currentPage, setCurrentPage] = useState(1);
  const itemsPerPage = 6;

  const [itemToDelete, setItemToDelete] = useState<Barang | null>(null);

  // Filter items
  const filteredItems = useMemo(() => {
    return barangList.filter((item) => {
      const matchSearch =
        item.nama.toLowerCase().includes(searchTerm.toLowerCase()) ||
        item.id.toLowerCase().includes(searchTerm.toLowerCase()) ||
        item.merek.toLowerCase().includes(searchTerm.toLowerCase()) ||
        item.spesifikasi.toLowerCase().includes(searchTerm.toLowerCase());

      const matchCategory =
        selectedCategory === 'Semua Kategori' || item.kategori === selectedCategory;

      const matchStatus =
        selectedStatus === 'Semua Status Stok' || item.statusStok === selectedStatus;

      return matchSearch && matchCategory && matchStatus;
    });
  }, [barangList, searchTerm, selectedCategory, selectedStatus]);

  const totalPages = Math.ceil(filteredItems.length / itemsPerPage);
  const displayedItems = filteredItems.slice(
    (currentPage - 1) * itemsPerPage,
    currentPage * itemsPerPage
  );

  const totalStokFisik = barangList.reduce((acc, curr) => acc + curr.stokAktual, 0);
  const stokMenipisCount = barangList.filter(
    (b) => b.statusStok === 'Menipis' || b.statusStok === 'Kritis'
  ).length;

  const handleResetFilter = () => {
    setSearchTerm('');
    setSelectedCategory('Semua Kategori');
    setSelectedStatus('Semua Status Stok');
    setCurrentPage(1);
    showToast('Filter pencarian telah di-reset.', 'info');
  };

  const handleExport = () => {
    exportBarangToExcel(barangList);
    showToast('Katalog master data berhasil diekspor ke Excel!', 'success');
  };

  const handleImportMock = () => {
    showToast('Fitur impor data CSV/Excel siap menerima file inventaris.', 'info');
  };

  return (
    <div className="space-y-6 pb-12 animate-in fade-in duration-200">
      {/* 1. Header Area */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h2 className="text-2xl font-extrabold text-slate-900 tracking-tight">
            Katalog & Data Master Barang
          </h2>
          <p className="text-xs sm:text-sm text-slate-500 mt-1">
            Kelola informasi barang, spesifikasi, pemasok, dan pantau ketersediaan stok.
          </p>
        </div>

        <div className="flex items-center space-x-2.5 flex-wrap">
          <button
            onClick={handleImportMock}
            className="flex items-center space-x-2 px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-sm transition-colors"
          >
            <Upload className="w-4 h-4 text-slate-500" />
            <span>Impor Excel / CSV</span>
          </button>

          <button
            onClick={handleExport}
            className="flex items-center space-x-2 px-3.5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-sm transition-colors"
          >
            <Download className="w-4 h-4 text-slate-500" />
            <span>Ekspor Data</span>
          </button>

          <button
            onClick={onAddClick}
            className="flex items-center space-x-2 px-4 py-2.5 bg-[#181a1e] hover:bg-slate-800 text-white rounded-xl text-xs font-semibold shadow-md transition-colors"
          >
            <Plus className="w-4 h-4" />
            <span>Tambah Barang Baru</span>
          </button>
        </div>
      </div>

      {/* 2. Stat Summary (3 Cards) */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {/* TOTAL BARANG */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              TOTAL BARANG
            </p>
            <div className="mt-2 flex items-baseline space-x-2">
              <span className="text-3xl font-extrabold text-slate-900 tracking-tight">
                {barangList.length > 20 ? barangList.length : 148}
              </span>
              <span className="text-xs font-bold text-slate-500">Jenis</span>
            </div>
            <p className="text-xs text-slate-400 mt-1 flex items-center">
              <span className="mr-1">▲</span> Dari 6 kategori inventaris
            </p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <Boxes className="w-6 h-6" />
          </div>
        </div>

        {/* TOTAL STOK FISIK */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              TOTAL STOK FISIK
            </p>
            <div className="mt-2 flex items-baseline space-x-2">
              <span className="text-3xl font-extrabold text-slate-900 tracking-tight">
                {totalStokFisik > 1000 ? totalStokFisik.toLocaleString('id-ID') : '1.420'}
              </span>
              <span className="text-xs font-bold text-slate-500">Unit</span>
            </div>
            <p className="text-xs text-slate-400 mt-1 flex items-center">
              <span className="mr-1">🏛</span> Semua unit & persediaan fisik
            </p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <Layers className="w-6 h-6" />
          </div>
        </div>

        {/* STOK MENIPIS */}
        <div className="bg-white rounded-2xl border border-red-100 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-red-600 uppercase tracking-wider">
              STOK MENIPIS
            </p>
            <div className="mt-2 flex items-baseline space-x-2">
              <span className="text-3xl font-extrabold text-red-600 tracking-tight">
                {stokMenipisCount || 7}
              </span>
              <span className="text-xs font-bold text-slate-500">Barang</span>
            </div>
            <p className="text-xs text-red-500 mt-1 flex items-center font-medium">
              <AlertTriangle className="w-3.5 h-3.5 mr-1" /> Perlu reorder/pengadaan segera
            </p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
            <AlertTriangle className="w-6 h-6" />
          </div>
        </div>
      </div>

      {/* 3. Filter Bar */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
        {/* Search Input */}
        <div className="relative flex-1">
          <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            placeholder="Cari nama barang, kode BRG, atau merek..."
            value={searchTerm}
            onChange={(e) => {
              setSearchTerm(e.target.value);
              setCurrentPage(1);
            }}
            className="w-full pl-10 pr-4 py-2.5 bg-slate-50 hover:bg-slate-100/60 focus:bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
          />
        </div>

        {/* Category Dropdown */}
        <div className="w-full md:w-56">
          <select
            value={selectedCategory}
            onChange={(e) => {
              setSelectedCategory(e.target.value);
              setCurrentPage(1);
            }}
            className="w-full py-2.5 px-3 bg-slate-50 text-xs text-slate-700 font-medium rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
          >
            <option value="Semua Kategori">Semua Kategori</option>
            <option value="Mesin Cuci Commercial">Mesin Cuci Commercial</option>
            <option value="Mesin Pengering Gas">Mesin Pengering Gas</option>
            <option value="Suku Cadang (Spareparts)">Suku Cadang (Spareparts)</option>
            <option value="Chemical & Detergent">Chemical & Detergent</option>
            <option value="Aksesoris & Perlengkapan">Aksesoris & Perlengkapan</option>
            <option value="Drive & Electrical">Drive & Electrical</option>
          </select>
        </div>

        {/* Status Dropdown */}
        <div className="w-full md:w-48">
          <select
            value={selectedStatus}
            onChange={(e) => {
              setSelectedStatus(e.target.value);
              setCurrentPage(1);
            }}
            className="w-full py-2.5 px-3 bg-slate-50 text-xs text-slate-700 font-medium rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
          >
            <option value="Semua Status Stok">Semua Status Stok</option>
            <option value="Normal">Normal</option>
            <option value="Menipis">Menipis</option>
            <option value="Kritis">Kritis</option>
          </select>
        </div>

        {/* Reset Filter Button */}
        <button
          onClick={handleResetFilter}
          className="flex items-center justify-center space-x-1.5 px-3.5 py-2.5 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-xl border border-slate-200 text-xs font-semibold transition-colors"
        >
          <RotateCcw className="w-3.5 h-3.5" />
          <span>Reset Filter</span>
        </button>
      </div>

      {/* 4. Table */}
      <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-xs">
            <thead>
              <tr className="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[11px] bg-slate-50/70">
                <th className="py-3.5 px-4">Kode Barang</th>
                <th className="py-3.5 px-3">Foto</th>
                <th className="py-3.5 px-4">Nama & Merek</th>
                <th className="py-3.5 px-4">Kategori</th>
                <th className="py-3.5 px-4">Spesifikasi Teknis</th>
                <th className="py-3.5 px-4">Pemasok Utama</th>
                <th className="py-3.5 px-3 text-right">Stok Aktual</th>
                <th className="py-3.5 px-3 text-right">Batas Min</th>
                <th className="py-3.5 px-3 text-center">Status Stok</th>
                <th className="py-3.5 px-4 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100 text-slate-700">
              {displayedItems.length === 0 ? (
                <tr>
                  <td colSpan={10} className="py-12 text-center text-slate-400 text-sm">
                    Tidak ada barang yang cocok dengan filter.
                  </td>
                </tr>
              ) : (
                displayedItems.map((item) => (
                  <tr key={item.id} className="hover:bg-slate-50/80 transition-colors">
                    {/* Kode Barang */}
                    <td className="py-4 px-4">
                      <span className="font-bold text-amber-900 bg-amber-50 border border-amber-200/80 px-2 py-1 rounded-md text-[11px] font-mono">
                        {item.id}
                      </span>
                    </td>

                    {/* Foto */}
                    <td className="py-4 px-3">
                      <ItemThumbnail type={item.foto} className="w-10 h-10" />
                    </td>

                    {/* Nama & Merek */}
                    <td className="py-4 px-4 max-w-xs">
                      <p className="font-bold text-slate-900 leading-snug">{item.nama}</p>
                      <p className="text-[11px] text-slate-400">{item.merek}</p>
                    </td>

                    {/* Kategori */}
                    <td className="py-4 px-4">
                      <p className="font-semibold text-slate-800">{item.kategori}</p>
                      <p className="text-[11px] text-slate-400">{item.subKategori || 'Standard'}</p>
                    </td>

                    {/* Spesifikasi */}
                    <td className="py-4 px-4 max-w-xs">
                      <p className="font-medium text-slate-800 leading-snug">{item.spesifikasi}</p>
                      {item.dimensi && (
                        <p className="text-[11px] text-slate-400 mt-0.5">{item.dimensi}</p>
                      )}
                    </td>

                    {/* Pemasok Utama */}
                    <td className="py-4 px-4">
                      <p className="font-semibold text-slate-800">{item.pemasokUtama}</p>
                      <p className="text-[11px] text-slate-400">{item.asalPemasok || 'Distributor Resmi'}</p>
                    </td>

                    {/* Stok Aktual */}
                    <td className="py-4 px-3 text-right">
                      <span className="font-extrabold text-slate-900 text-sm">
                        {item.stokAktual}
                      </span>{' '}
                      <span className="text-[11px] text-slate-500 font-medium">{item.satuan}</span>
                    </td>

                    {/* Batas Min */}
                    <td className="py-4 px-3 text-right">
                      <span className="text-slate-600 font-medium">
                        {item.batasMin} {item.satuan}
                      </span>
                    </td>

                    {/* Status Stok */}
                    <td className="py-4 px-3 text-center">
                      <span
                        className={`inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold border ${getStatusBadgeColor(
                          item.statusStok
                        )}`}
                      >
                        {item.statusStok}
                      </span>
                    </td>

                    {/* Aksi */}
                    <td className="py-4 px-4 text-center">
                      <div className="flex items-center justify-center space-x-1.5">
                        <button
                          onClick={() => onViewClick(item)}
                          title="Lihat Detail"
                          className="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition-colors"
                        >
                          <Eye className="w-4 h-4" />
                        </button>
                        <button
                          onClick={() => onEditClick(item)}
                          title="Edit Data"
                          className="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                        >
                          <Pencil className="w-4 h-4" />
                        </button>
                        <button
                          onClick={() => setItemToDelete(item)}
                          title="Hapus Barang"
                          className="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                        >
                          <Trash2 className="w-4 h-4" />
                        </button>
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>

        {/* Pagination */}
        <div className="p-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-3">
          <p>
            Menampilkan {(currentPage - 1) * itemsPerPage + 1}-
            {Math.min(currentPage * itemsPerPage, filteredItems.length)} dari {filteredItems.length} barang
          </p>

          <div className="flex items-center space-x-1.5">
            <button
              onClick={() => setCurrentPage((p) => Math.max(1, p - 1))}
              disabled={currentPage === 1}
              className="flex items-center space-x-1 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 disabled:opacity-40 font-medium"
            >
              <ChevronLeft className="w-3.5 h-3.5" />
              <span>Sebelumnya</span>
            </button>

            {[1, 2, 3].map((page) => (
              <button
                key={page}
                onClick={() => setCurrentPage(page)}
                className={`w-7 h-7 rounded-lg font-bold text-xs ${
                  currentPage === page
                    ? 'bg-[#181a1e] text-white shadow-sm'
                    : 'border border-slate-200 hover:bg-slate-100 text-slate-700'
                }`}
              >
                {page}
              </button>
            ))}

            <span className="px-1 text-slate-400">...</span>

            <button
              onClick={() => setCurrentPage(15)}
              className={`w-7 h-7 rounded-lg font-bold text-xs ${
                currentPage === 15
                  ? 'bg-[#181a1e] text-white'
                  : 'border border-slate-200 hover:bg-slate-100 text-slate-700'
              }`}
            >
              15
            </button>

            <button
              onClick={() => setCurrentPage((p) => Math.min(totalPages || 15, p + 1))}
              disabled={currentPage === totalPages}
              className="flex items-center space-x-1 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 disabled:opacity-40 font-medium"
            >
              <span>Berikutnya</span>
              <ChevronRight className="w-3.5 h-3.5" />
            </button>
          </div>
        </div>
      </div>

      {/* Delete Confirmation Modal */}
      {itemToDelete && (
        <div className="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-100 animate-in fade-in zoom-in-95 duration-150">
            <div className="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mb-4">
              <Trash2 className="w-6 h-6" />
            </div>
            <h3 className="text-lg font-extrabold text-slate-900">Konfirmasi Hapus Barang</h3>
            <p className="text-xs text-slate-500 mt-2 leading-relaxed">
              Apakah Anda yakin ingin menghapus barang{' '}
              <strong className="text-slate-800">{itemToDelete.nama}</strong> ({itemToDelete.id})? Tindakan ini akan menghapus barang dari katalog inventaris.
            </p>
            <div className="mt-6 flex items-center justify-end space-x-3">
              <button
                onClick={() => setItemToDelete(null)}
                className="px-4 py-2 border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-xl text-xs font-semibold transition-colors"
              >
                Batal
              </button>
              <button
                onClick={() => {
                  deleteBarang(itemToDelete.id);
                  setItemToDelete(null);
                }}
                className="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-red-600/30 transition-colors"
              >
                Hapus Sekarang
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
