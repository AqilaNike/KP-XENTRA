import React from 'react';
import {
  X,
  ArrowDownRight,
  ArrowUpRight,
} from 'lucide-react';
import type { Barang } from '../../types';
import { ItemThumbnail } from '../common/ItemThumbnail';
import { formatRupiah, getStatusBadgeColor } from '../../utils/formatters';
import { useInventory } from '../../context/InventoryContext';

interface DetailBarangModalProps {
  item: Barang | null;
  onClose: () => void;
}

export const DetailBarangModal: React.FC<DetailBarangModalProps> = ({ item, onClose }) => {
  const { openInputModalWith } = useInventory();

  if (!item) return null;

  const percentage = Math.min(100, Math.round((item.stokAktual / item.batasMin) * 100));

  return (
    <div className="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
      <div className="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        {/* Header */}
        <div className="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
          <div className="flex items-center space-x-3">
            <ItemThumbnail type={item.foto} className="w-12 h-12" />
            <div>
              <div className="flex items-center space-x-2">
                <span className="font-mono text-xs font-bold text-slate-500 bg-white border border-slate-200 px-2 py-0.5 rounded">
                  {item.id}
                </span>
                <span
                  className={`text-[10px] font-bold px-2 py-0.5 rounded-full border ${getStatusBadgeColor(
                    item.statusStok
                  )}`}
                >
                  ● {item.statusStok}
                </span>
              </div>
              <h3 className="font-extrabold text-slate-900 text-base leading-snug mt-1">
                {item.nama}
              </h3>
            </div>
          </div>
          <button
            onClick={onClose}
            className="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Content */}
        <div className="p-6 space-y-4 text-xs">
          {/* Quick Stats Grid */}
          <div className="grid grid-cols-2 gap-3">
            <div className="p-3 bg-slate-50 rounded-xl border border-slate-200/80">
              <span className="text-[10px] text-slate-400 font-bold uppercase">Stok Fisik Saat Ini</span>
              <p className="text-xl font-black text-slate-900 mt-1">
                {item.stokAktual} <span className="text-xs font-bold text-slate-500">{item.satuan}</span>
              </p>
              <div className="w-full h-1.5 bg-slate-200 rounded-full mt-2 overflow-hidden">
                <div
                  className={`h-full ${
                    item.statusStok === 'Normal' ? 'bg-emerald-500' : 'bg-red-500'
                  }`}
                  style={{ width: `${percentage}%` }}
                ></div>
              </div>
              <span className="text-[10px] text-slate-400 mt-1 block">
                Batas Minimum: {item.batasMin} {item.satuan}
              </span>
            </div>

            <div className="p-3 bg-slate-50 rounded-xl border border-slate-200/80">
              <span className="text-[10px] text-slate-400 font-bold uppercase">Nilai Satuan & Valuasi</span>
              <p className="text-base font-black text-slate-900 font-mono mt-1">
                {formatRupiah(item.nilaiSatuan)}
              </p>
              <span className="text-[10px] text-slate-500 mt-2 block font-medium">
                Total Aset: <strong className="text-slate-800">{formatRupiah(item.stokAktual * item.nilaiSatuan)}</strong>
              </span>
            </div>
          </div>

          {/* Technical Details */}
          <div className="space-y-2 border-t border-slate-100 pt-3">
            <div className="flex justify-between py-1">
              <span className="text-slate-400">Kategori Inventaris:</span>
              <span className="font-bold text-slate-800">{item.kategori} ({item.subKategori})</span>
            </div>
            <div className="flex justify-between py-1">
              <span className="text-slate-400">Merek / Brand:</span>
              <span className="font-bold text-slate-800">{item.merek}</span>
            </div>
            <div className="flex justify-between py-1">
              <span className="text-slate-400">Spesifikasi Teknis:</span>
              <span className="font-bold text-slate-800 text-right">{item.spesifikasi}</span>
            </div>
            {item.dimensi && (
              <div className="flex justify-between py-1">
                <span className="text-slate-400">Dimensi / Dim:</span>
                <span className="font-medium text-slate-700">{item.dimensi}</span>
              </div>
            )}
            <div className="flex justify-between py-1">
              <span className="text-slate-400">Pemasok Utama:</span>
              <span className="font-bold text-slate-800">{item.pemasokUtama}</span>
            </div>
            <div className="flex justify-between py-1">
              <span className="text-slate-400">Lokasi / Lead Time:</span>
              <span className="font-medium text-slate-700">{item.asalPemasok}</span>
            </div>
          </div>

          {item.deskripsiLengkap && (
            <div className="p-3 bg-blue-50/50 rounded-xl border border-blue-100 text-slate-600">
              <p className="text-[11px] leading-relaxed">{item.deskripsiLengkap}</p>
            </div>
          )}

          {/* Quick Action Buttons */}
          <div className="pt-2 flex items-center space-x-2">
            <button
              onClick={() => {
                onClose();
                openInputModalWith('Stok Masuk');
              }}
              className="flex-1 flex items-center justify-center space-x-1.5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-sm transition-colors"
            >
              <ArrowDownRight className="w-4 h-4" />
              <span>Restock Masuk</span>
            </button>
            <button
              onClick={() => {
                onClose();
                openInputModalWith('Stok Keluar');
              }}
              className="flex-1 flex items-center justify-center space-x-1.5 py-2.5 bg-[#dc2626] hover:bg-red-700 text-white rounded-xl font-bold shadow-sm transition-colors"
            >
              <ArrowUpRight className="w-4 h-4" />
              <span>Keluarkan Barang</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};
