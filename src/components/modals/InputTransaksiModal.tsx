import React, { useState, useEffect } from 'react';
import {
  X,
  ArrowDownRight,
  ArrowUpRight,
  FileText,
  Building,
  User,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';

export const InputTransaksiModal: React.FC = () => {
  const {
    isInputModalOpen,
    setIsInputModalOpen,
    defaultModalType,
    barangList,
    recordTransaksi,
    currentUser,
  } = useInventory();

  const [jenis, setJenis] = useState<'Stok Masuk' | 'Stok Keluar'>('Stok Masuk');
  const [selectedBarangId, setSelectedBarangId] = useState<string>('');
  const [jumlah, setJumlah] = useState<number>(1);
  const [penerimaPemasok, setPenerimaPemasok] = useState<string>('');
  const [keterangan, setKeterangan] = useState<string>('');
  const [noReferensi, setNoReferensi] = useState<string>('');

  useEffect(() => {
    if (isInputModalOpen) {
      setJenis(defaultModalType);
      if (barangList.length > 0 && !selectedBarangId) {
        setSelectedBarangId(barangList[0].id);
      }
      setJumlah(1);
      if (defaultModalType === 'Stok Masuk') {
        setPenerimaPemasok('PT Indo Laundry Jaya');
        setKeterangan('Restock supplier reguler');
        setNoReferensi(`PO-${new Date().getFullYear()}-${Math.floor(100 + Math.random() * 900)}`);
      } else {
        setPenerimaPemasok('Laundry Express Demang Lebar');
        setKeterangan('Instalasi unit mesin');
        setNoReferensi(`SJ-${Math.floor(10000 + Math.random() * 90000)}`);
      }
    }
  }, [isInputModalOpen, defaultModalType, barangList]);

  if (!isInputModalOpen) return null;

  const currentItem = barangList.find((b) => b.id === selectedBarangId);
  const currentStock = currentItem?.stokAktual ?? 0;
  const simulatedAfterStock =
    jenis === 'Stok Masuk' ? currentStock + (jumlah || 0) : currentStock - (jumlah || 0);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedBarangId || jumlah <= 0) return;

    const success = recordTransaksi({
      barangId: selectedBarangId,
      jenis,
      jumlah,
      penerimaPemasok: penerimaPemasok || (jenis === 'Stok Masuk' ? 'Pemasok Pusat' : 'Pelanggan/Teknisi'),
      keterangan: keterangan || (jenis === 'Stok Masuk' ? 'Penerimaan barang masuk' : 'Pengeluaran barang'),
      noReferensi,
    });

    if (success) {
      setIsInputModalOpen(false);
    }
  };

  return (
    <div className="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
      <div className="bg-white rounded-2xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        {/* Modal Header */}
        <div className="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
          <div className="flex items-center space-x-2.5">
            <div className="w-8 h-8 rounded-xl bg-red-600 text-white flex items-center justify-center font-bold">
              +
            </div>
            <div>
              <h3 className="font-extrabold text-slate-900 text-base">
                Input Transaksi Mutasi Stok
              </h3>
              <p className="text-[11px] text-slate-500">
                Pencatatan real-time persediaan barang CV Xentra Palembang
              </p>
            </div>
          </div>
          <button
            onClick={() => setIsInputModalOpen(false)}
            className="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/70 transition-colors"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Form Body */}
        <form onSubmit={handleSubmit} className="p-6 space-y-4 text-xs">
          {/* Tab Selector: Masuk vs Keluar */}
          <div className="grid grid-cols-2 gap-2 p-1 bg-slate-100 rounded-xl">
            <button
              type="button"
              onClick={() => {
                setJenis('Stok Masuk');
                setPenerimaPemasok(currentItem?.pemasokUtama || 'PT Indo Laundry Jaya');
                setKeterangan('Restock supplier reguler');
                setNoReferensi(`PO-${new Date().getFullYear()}-${Math.floor(100 + Math.random() * 900)}`);
              }}
              className={`flex items-center justify-center space-x-2 py-2.5 rounded-lg font-bold text-xs transition-all ${
                jenis === 'Stok Masuk'
                  ? 'bg-blue-600 text-white shadow-md'
                  : 'text-slate-600 hover:text-slate-900'
              }`}
            >
              <ArrowDownRight className="w-4 h-4" />
              <span>Stok Masuk (Inbound)</span>
            </button>

            <button
              type="button"
              onClick={() => {
                setJenis('Stok Keluar');
                setPenerimaPemasok('Laundry Express Demang Lebar');
                setKeterangan('Pengiriman mesin / part');
                setNoReferensi(`SJ-${Math.floor(10000 + Math.random() * 90000)}`);
              }}
              className={`flex items-center justify-center space-x-2 py-2.5 rounded-lg font-bold text-xs transition-all ${
                jenis === 'Stok Keluar'
                  ? 'bg-[#dc2626] text-white shadow-md'
                  : 'text-slate-600 hover:text-slate-900'
              }`}
            >
              <ArrowUpRight className="w-4 h-4" />
              <span>Stok Keluar (Outbound)</span>
            </button>
          </div>

          {/* Pilih Barang */}
          <div>
            <label className="font-bold text-slate-700 block mb-1">Pilih Barang / Sparepart</label>
            <select
              value={selectedBarangId}
              onChange={(e) => {
                setSelectedBarangId(e.target.value);
                const item = barangList.find((b) => b.id === e.target.value);
                if (item && jenis === 'Stok Masuk') {
                  setPenerimaPemasok(item.pemasokUtama);
                }
              }}
              className="w-full px-3 py-2.5 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 font-medium focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
            >
              {barangList.map((item) => (
                <option key={item.id} value={item.id}>
                  [{item.id}] {item.nama} — (Stok: {item.stokAktual} {item.satuan})
                </option>
              ))}
            </select>
          </div>

          {/* Jumlah & Kalkulasi Stok Preview */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="font-bold text-slate-700 block mb-1">Jumlah Transaksi</label>
              <div className="flex items-center space-x-2">
                <button
                  type="button"
                  onClick={() => setJumlah((prev) => Math.max(1, prev - 1))}
                  className="w-9 h-9 rounded-lg bg-slate-200 hover:bg-slate-300 font-bold text-base flex items-center justify-center"
                >
                  -
                </button>
                <input
                  type="number"
                  min="1"
                  max={jenis === 'Stok Keluar' ? currentStock : 99999}
                  value={jumlah}
                  onChange={(e) => setJumlah(Math.max(1, parseInt(e.target.value) || 1))}
                  className="flex-1 py-2 px-3 text-center bg-slate-50 font-extrabold text-base rounded-xl border border-slate-300"
                />
                <button
                  type="button"
                  onClick={() =>
                    setJumlah((prev) =>
                      jenis === 'Stok Keluar' ? Math.min(currentStock, prev + 1) : prev + 1
                    )
                  }
                  className="w-9 h-9 rounded-lg bg-slate-200 hover:bg-slate-300 font-bold text-base flex items-center justify-center"
                >
                  +
                </button>
                <span className="font-bold text-slate-600 pl-1">{currentItem?.satuan || 'Unit'}</span>
              </div>
            </div>

            {/* Live Stock Calculation Preview Card */}
            <div className="p-3 bg-slate-50 rounded-xl border border-slate-200 flex flex-col justify-center">
              <span className="text-[10px] uppercase font-bold text-slate-400">
                Simulasi Perubahan Stok
              </span>
              <div className="flex items-center space-x-2 mt-1 font-bold text-sm">
                <span className="text-slate-600">{currentStock}</span>
                <span className="text-slate-400">➔</span>
                <span
                  className={
                    jenis === 'Stok Masuk'
                      ? 'text-blue-600 font-black'
                      : simulatedAfterStock < (currentItem?.batasMin || 0)
                      ? 'text-red-600 font-black'
                      : 'text-slate-900 font-black'
                  }
                >
                  {simulatedAfterStock} {currentItem?.satuan}
                </span>
                {jenis === 'Stok Keluar' && simulatedAfterStock < (currentItem?.batasMin || 0) && (
                  <span className="text-[10px] bg-red-100 text-red-700 px-1.5 py-0.5 rounded">
                    Menipis
                  </span>
                )}
              </div>
            </div>
          </div>

          {/* Penerima / Pemasok */}
          <div>
            <label className="font-bold text-slate-700 block mb-1">
              {jenis === 'Stok Masuk' ? 'Pemasok / Vendor Pengirim' : 'Penerima / Klien / Teknisi'}
            </label>
            <div className="relative">
              <Building className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
              <input
                type="text"
                required
                value={penerimaPemasok}
                onChange={(e) => setPenerimaPemasok(e.target.value)}
                placeholder={
                  jenis === 'Stok Masuk'
                    ? 'Contoh: PT Indo Laundry Jaya / PT Indoteknik JKT'
                    : 'Contoh: Laundry Express Demang Lebar / Teknisi Agus'
                }
                className="w-full pl-9 pr-3 py-2.5 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
              />
            </div>
          </div>

          {/* No. Referensi & Keterangan */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="font-bold text-slate-700 block mb-1">
                No. Referensi (PO / SJ / WO)
              </label>
              <div className="relative">
                <FileText className="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                <input
                  type="text"
                  value={noReferensi}
                  onChange={(e) => setNoReferensi(e.target.value)}
                  placeholder="Contoh: PO-2025-082"
                  className="w-full pl-9 pr-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 font-mono text-xs focus:outline-none"
                />
              </div>
            </div>

            <div>
              <label className="font-bold text-slate-700 block mb-1">Admin Bertugas</label>
              <div className="flex items-center space-x-2 py-2 px-3 bg-slate-100 rounded-xl text-slate-700 font-semibold border border-slate-200">
                <User className="w-4 h-4 text-slate-500" />
                <span>{currentUser.nama} ({currentUser.role})</span>
              </div>
            </div>
          </div>

          <div>
            <label className="font-bold text-slate-700 block mb-1">Keterangan Transaksi</label>
            <input
              type="text"
              value={keterangan}
              onChange={(e) => setKeterangan(e.target.value)}
              placeholder="Contoh: Restock supplier reguler / Order perbaikan hotel"
              className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none"
            />
          </div>

          {/* Submit Buttons */}
          <div className="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2.5">
            <button
              type="button"
              onClick={() => setIsInputModalOpen(false)}
              className="px-4 py-2.5 border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-xl font-bold transition-colors"
            >
              Batal
            </button>
            <button
              type="submit"
              disabled={jenis === 'Stok Keluar' && currentStock < jumlah}
              className={`px-5 py-2.5 text-white rounded-xl font-bold shadow-md transition-colors ${
                jenis === 'Stok Masuk'
                  ? 'bg-blue-600 hover:bg-blue-700 shadow-blue-600/30'
                  : 'bg-[#dc2626] hover:bg-red-700 shadow-red-600/30'
              } disabled:opacity-40 disabled:cursor-not-allowed`}
            >
              Simpan & Catat Mutasi
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};
