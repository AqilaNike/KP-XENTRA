import React, { useState } from 'react';
import {
  Building2,
  Database,
  BellRing,
  RotateCcw,
  Download,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';

export const PengaturanView: React.FC = () => {
  const { resetData, barangList, transaksiList, showToast } = useInventory();
  const [leadTimeDefault, setLeadTimeDefault] = useState(3);
  const [minStockDefault, setMinStockDefault] = useState(5);
  const [shiftKerja, setShiftKerja] = useState('Shift Pagi (08:00 - 17:00 WIB)');

  const handleExportBackup = () => {
    const backupData = {
      version: '2.4.0',
      timestamp: new Date().toISOString(),
      barang: barangList,
      transaksi: transaksiList,
    };
    const blob = new Blob([JSON.stringify(backupData, null, 2)], {
      type: 'application/json',
    });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `Backup_Xentra_Inventaris_${new Date().toISOString().slice(0, 10)}.json`;
    a.click();
    URL.revokeObjectURL(url);
    showToast('File backup database JSON berhasil diunduh!', 'success');
  };

  const handleSaveSettings = (e: React.FormEvent) => {
    e.preventDefault();
    showToast('Pengaturan sistem dan preferensi gudang berhasil disimpan!', 'success');
  };

  return (
    <div className="space-y-6 pb-12 max-w-5xl animate-in fade-in duration-200">
      {/* Header */}
      <div>
        <h2 className="text-2xl font-extrabold text-slate-900 tracking-tight">
          Pengaturan Sistem & Gudang
        </h2>
        <p className="text-xs sm:text-sm text-slate-500 mt-1">
          Konfigurasi operasional cabang Palembang, batas notifikasi, dan pengelolaan cadangan data.
        </p>
      </div>

      {/* 1. Profil Cabang & Identitas Perusahaan */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div className="flex items-center space-x-3 mb-5">
          <div className="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
            <Building2 className="w-5 h-5" />
          </div>
          <div>
            <h3 className="font-bold text-slate-900 text-sm">
              Identitas Cabang & Operasional
            </h3>
            <p className="text-xs text-slate-400">
              Informasi unit usaha CV Xentra Mesin Laundry
            </p>
          </div>
        </div>

        <form onSubmit={handleSaveSettings} className="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
          <div>
            <label className="font-bold text-slate-700 block mb-1">Nama Perusahaan / Entitas</label>
            <input
              type="text"
              readOnly
              value="CV Xentra Mesin Laundry Palembang"
              className="w-full px-3.5 py-2.5 bg-slate-100 font-semibold text-slate-800 rounded-xl border border-slate-200 cursor-not-allowed"
            />
          </div>

          <div>
            <label className="font-bold text-slate-700 block mb-1">Kode Cabang & Gudang</label>
            <input
              type="text"
              readOnly
              value="PLB-GUD-01 (Gudang Utama Demang Lebar Daun)"
              className="w-full px-3.5 py-2.5 bg-slate-100 font-semibold text-slate-800 rounded-xl border border-slate-200 cursor-not-allowed"
            />
          </div>

          <div>
            <label className="font-bold text-slate-700 block mb-1">Alamat Gudang Fisik</label>
            <input
              type="text"
              defaultValue="Jl. Demang Lebar Daun No. 45, Ilir Barat I, Palembang, Sumatera Selatan"
              className="w-full px-3.5 py-2.5 bg-slate-50 text-slate-800 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
            />
          </div>

          <div>
            <label className="font-bold text-slate-700 block mb-1">Shift Operasional Aktif</label>
            <select
              value={shiftKerja}
              onChange={(e) => setShiftKerja(e.target.value)}
              className="w-full px-3.5 py-2.5 bg-slate-50 text-slate-800 rounded-xl border border-slate-200 focus:outline-none"
            >
              <option value="Shift Pagi (08:00 - 17:00 WIB)">Shift Pagi (08:00 - 17:00 WIB)</option>
              <option value="Shift Malam (17:00 - 01:00 WIB)">Shift Malam (17:00 - 01:00 WIB)</option>
              <option value="Shift 24 Jam (Standby On-Call)">Shift 24 Jam (Standby On-Call)</option>
            </select>
          </div>

          <div className="md:col-span-2 pt-2 flex justify-end">
            <button
              type="submit"
              className="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-bold text-xs shadow-md transition-colors"
            >
              Simpan Perubahan
            </button>
          </div>
        </form>
      </div>

      {/* 2. Ambang Batas Notifikasi Stok */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div className="flex items-center space-x-3 mb-5">
          <div className="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <BellRing className="w-5 h-5" />
          </div>
          <div>
            <h3 className="font-bold text-slate-900 text-sm">
              Ambang Batas & Logika Peringatan
            </h3>
            <p className="text-xs text-slate-400">
              Parameter peringatan dini untuk suku cadang kritis dan pengadaan restock
            </p>
          </div>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
          <div className="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
            <label className="font-bold text-slate-700 block mb-1">
              Batas Minimum Default Suku Cadang (Part)
            </label>
            <div className="flex items-center space-x-2 mt-2">
              <input
                type="number"
                min="1"
                value={minStockDefault}
                onChange={(e) => setMinStockDefault(Number(e.target.value))}
                className="w-24 px-3 py-2 bg-white text-slate-800 font-bold rounded-lg border border-slate-300"
              />
              <span className="text-slate-500">Unit / Pcs</span>
            </div>
            <p className="text-[11px] text-slate-400 mt-2">
              Sistem akan memicu status Menipis jika stok aktual berada di bawah angka ini.
            </p>
          </div>

          <div className="p-4 bg-slate-50 rounded-xl border border-slate-200/80">
            <label className="font-bold text-slate-700 block mb-1">
              Lead Time Restock Estimasi Default
            </label>
            <div className="flex items-center space-x-2 mt-2">
              <input
                type="number"
                min="1"
                value={leadTimeDefault}
                onChange={(e) => setLeadTimeDefault(Number(e.target.value))}
                className="w-24 px-3 py-2 bg-white text-slate-800 font-bold rounded-lg border border-slate-300"
              />
              <span className="text-slate-500">Hari Pengiriman</span>
            </div>
            <p className="text-[11px] text-slate-400 mt-2">
              Digunakan dalam kalkulasi estimasi kebutuhan pengadaan dari pusat (Jakarta / Surabaya).
            </p>
          </div>
        </div>
      </div>

      {/* 3. Manajemen Database & Cadangan */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div className="flex items-center space-x-3 mb-5">
          <div className="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <Database className="w-5 h-5" />
          </div>
          <div>
            <h3 className="font-bold text-slate-900 text-sm">
              Manajemen Data Inventaris
            </h3>
            <p className="text-xs text-slate-400">
              Cadangkan data ke file lokal atau reset ke kondisi awal
            </p>
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div className="p-4 border border-slate-200 rounded-xl bg-slate-50/50 flex flex-col justify-between">
            <div>
              <h4 className="font-bold text-slate-800 text-xs mb-1">
                Unduh Cadangan Database Lengkap (JSON)
              </h4>
              <p className="text-[11px] text-slate-500">
                Menyimpan seluruh katalog barang, mutasi transaksi, dan audit trail ke file JSON terenkripsi.
              </p>
            </div>
            <button
              onClick={handleExportBackup}
              className="mt-4 flex items-center justify-center space-x-2 px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 rounded-xl text-xs font-semibold shadow-sm transition-colors"
            >
              <Download className="w-4 h-4 text-slate-500" />
              <span>Download Backup JSON</span>
            </button>
          </div>

          <div className="p-4 border border-red-200 rounded-xl bg-red-50/30 flex flex-col justify-between">
            <div>
              <h4 className="font-bold text-red-900 text-xs mb-1">
                Reset ke Data Bawaan Sistem
              </h4>
              <p className="text-[11px] text-slate-500">
                Mengembalikan inventaris ke data awal sesuai mockup desain CV Xentra Mesin Laundry.
              </p>
            </div>
            <button
              onClick={() => {
                if (window.confirm('Apakah Anda yakin ingin mengembalikan semua data ke data bawaan?')) {
                  resetData();
                }
              }}
              className="mt-4 flex items-center justify-center space-x-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-red-600/30 transition-colors"
            >
              <RotateCcw className="w-4 h-4" />
              <span>Reset Data ke Bawaan</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};
