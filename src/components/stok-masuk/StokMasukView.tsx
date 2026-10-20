import React, { useState } from 'react';
import {
  ArrowDownToLine,
  Plus,
  Truck,
  PackageCheck,
  Building,
  ArrowDownRight,
  Search,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';
import { ItemThumbnail } from '../common/ItemThumbnail';

export const StokMasukView: React.FC = () => {
  const { transaksiList, openInputModalWith } = useInventory();
  const [searchTerm, setSearchTerm] = useState('');

  const masukList = transaksiList.filter(
    (t) =>
      t.jenisTransaksi === 'Stok Masuk' &&
      (t.barangNama.toLowerCase().includes(searchTerm.toLowerCase()) ||
        t.barangId.toLowerCase().includes(searchTerm.toLowerCase()) ||
        t.penerimaPemasok.toLowerCase().includes(searchTerm.toLowerCase()) ||
        t.keterangan.toLowerCase().includes(searchTerm.toLowerCase()))
  );

  return (
    <div className="space-y-6 pb-12 animate-in fade-in duration-200">
      {/* 1. Header */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div className="inline-flex items-center space-x-1.5 px-3 py-1 bg-blue-50 border border-blue-200 rounded-full text-blue-700 text-xs font-semibold mb-2">
            <ArrowDownToLine className="w-3.5 h-3.5" />
            <span>PENGELOLAAN LOGISTIK INBOUND</span>
          </div>
          <h2 className="text-2xl font-extrabold text-slate-900 tracking-tight">
            Penerimaan Stok Masuk (Inbound)
          </h2>
          <p className="text-xs sm:text-sm text-slate-500 mt-1">
            Penerimaan pasokan mesin cuci, dryer komersial, suku cadang, dan chemical dari pabrikan / supplier.
          </p>
        </div>

        <button
          onClick={() => openInputModalWith('Stok Masuk')}
          className="flex items-center space-x-2 px-4 py-2.5 bg-[#dc2626] hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-red-600/30 transition-colors w-fit"
        >
          <Plus className="w-4 h-4" />
          <span>Input Stok Masuk Baru</span>
        </button>
      </div>

      {/* 2. Top Inbound Summary Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              TOTAL MASUK BULAN INI
            </p>
            <div className="mt-2 flex items-baseline space-x-1">
              <span className="text-3xl font-extrabold text-blue-600 tracking-tight">+420</span>
              <span className="text-xs font-bold text-slate-500 ml-1">Unit / Pcs</span>
            </div>
            <p className="text-xs text-slate-400 mt-1">Dari 14 delivery batch</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <Truck className="w-6 h-6" />
          </div>
        </div>

        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              VENDOR / PEMASOK AKTIF
            </p>
            <div className="mt-2 flex items-baseline space-x-1">
              <span className="text-3xl font-extrabold text-slate-900 tracking-tight">5</span>
              <span className="text-xs font-bold text-slate-500 ml-1">Mitra Pabrik</span>
            </div>
            <p className="text-xs text-slate-400 mt-1">Jakarta, Surabaya, Palembang</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
            <Building className="w-6 h-6" />
          </div>
        </div>

        <div className="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
              STATUS VERIFIKASI QC
            </p>
            <div className="mt-2 flex items-baseline space-x-1">
              <span className="text-3xl font-extrabold text-emerald-600 tracking-tight">100%</span>
              <span className="text-xs font-bold text-slate-500 ml-1">Lulus QC</span>
            </div>
            <p className="text-xs text-slate-400 mt-1">Fisik & segel prima</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <PackageCheck className="w-6 h-6" />
          </div>
        </div>
      </div>

      {/* 3. Search Bar */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-3.5 shadow-sm">
        <div className="relative">
          <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            placeholder="Cari transaksi masuk berdasarkan barang, PO, vendor, atau keterangan..."
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
            className="w-full pl-10 pr-4 py-2 bg-slate-50 hover:bg-slate-100/60 focus:bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500"
          />
        </div>
      </div>

      {/* 4. Table */}
      <div className="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-xs">
            <thead>
              <tr className="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[11px] bg-slate-50/70">
                <th className="py-3.5 px-4">Waktu Penerimaan</th>
                <th className="py-3.5 px-3">Kode</th>
                <th className="py-3.5 px-4">Nama Barang & Kategori</th>
                <th className="py-3.5 px-4">Pemasok / Vendor</th>
                <th className="py-3.5 px-3 text-right">Jumlah Masuk</th>
                <th className="py-3.5 px-3 text-right">Stok Akhir</th>
                <th className="py-3.5 px-4">Admin QC</th>
                <th className="py-3.5 px-4">No. PO & Dokumen</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100 text-slate-700">
              {masukList.map((trx) => (
                <tr key={trx.id} className="hover:bg-slate-50/80 transition-colors">
                  <td className="py-3.5 px-4">
                    <p className="font-bold text-slate-800">{trx.waktu}</p>
                    <p className="text-[11px] text-slate-400">{trx.tanggal}</p>
                  </td>

                  <td className="py-3.5 px-3 font-mono font-bold text-blue-600">
                    <span className="bg-blue-50 border border-blue-200/80 px-2 py-0.5 rounded">
                      {trx.barangId}
                    </span>
                  </td>

                  <td className="py-3.5 px-4">
                    <div className="flex items-center space-x-3">
                      <ItemThumbnail type={trx.barangNama.toLowerCase().includes('dryer') ? 'dryer' : trx.barangNama.toLowerCase().includes('detergent') || trx.barangNama.toLowerCase().includes('sabun') ? 'chemical' : trx.barangNama.toLowerCase().includes('valve') ? 'valve' : 'washer'} className="w-8 h-8 flex-shrink-0" />
                      <div>
                        <p className="font-bold text-slate-900 leading-snug">{trx.barangNama}</p>
                        <p className="text-[11px] text-slate-400">{trx.barangKategori || 'Mesin / Part'}</p>
                      </div>
                    </div>
                  </td>

                  <td className="py-3.5 px-4 font-semibold text-slate-800">
                    {trx.penerimaPemasok}
                  </td>

                  <td className="py-3.5 px-3 text-right">
                    <span className="inline-flex items-center space-x-1 font-black text-sm text-blue-600">
                      <ArrowDownRight className="w-4 h-4" />
                      <span>+{trx.jumlah} {trx.satuan}</span>
                    </span>
                  </td>

                  <td className="py-3.5 px-3 text-right font-extrabold text-slate-900 text-sm">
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

                  <td className="py-3.5 px-4">
                    <p className="font-medium text-slate-700 leading-snug">{trx.keterangan}</p>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
};
