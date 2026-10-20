import React, { useState } from 'react';
import {
  Eye,
  Wallet,
  Boxes,
  AlertTriangle,
  TrendingUp,
  BarChart2,
  Calendar,
  Layers,
  Wrench,
  Disc,
  Wind,
  Cpu,
  Lock,
} from 'lucide-react';
import { initialBulananData } from '../../data/initialData';
import { useInventory } from '../../context/InventoryContext';

export const PemantauanOwnerView: React.FC = () => {
  const { currentUser, setCurrentView } = useInventory();
  const [selectedRange, setSelectedRange] = useState('Jan - Mei 2025');

  if (currentUser.role !== 'Owner') {
    return (
      <div className="bg-white rounded-2xl border border-red-200 p-8 text-center max-w-lg mx-auto my-12 shadow-sm animate-in fade-in">
        <div className="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4">
          <Lock className="w-6 h-6" />
        </div>
        <h3 className="text-lg font-extrabold text-slate-900">Akses Terkunci: Otoritas Khusus Owner</h3>
        <p className="text-xs text-slate-500 mt-2 leading-relaxed">
          Halaman Pemantauan Owner hanya dapat diakses oleh Bapak Hendra (Owner). Akun Admin Operasional tidak memiliki izin untuk mengelola atau mengakses halaman ini.
        </p>
        <button
          onClick={() => setCurrentView('dashboard')}
          className="mt-6 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-colors"
        >
          Kembali ke Dashboard Operasional
        </button>
      </div>
    );
  }

  const topMutations = [
    {
      name: 'SpeedQueen Dryer Heavy Duty 15kg',
      icon: Wind,
      iconBg: 'bg-slate-100 text-slate-700',
      keluar: '32 Unit',
      sisa: '8 Unit Tersedia',
    },
    {
      name: 'LG Giant C Pro Washer 13kg Inverter',
      icon: Disc,
      iconBg: 'bg-blue-50 text-blue-600',
      keluar: '27 Unit',
      sisa: '5 Unit Tersedia',
    },
    {
      name: 'Solenoid Valve Dual Inlet 220V',
      icon: Wrench,
      iconBg: 'bg-amber-50 text-amber-600',
      keluar: '84 Pcs',
      sisa: '14 Pcs Tersedia',
    },
    {
      name: 'Belt Drum V-Ribbed 7PH 1904',
      icon: Layers,
      iconBg: 'bg-purple-50 text-purple-600',
      keluar: '62 Pcs',
      sisa: '19 Pcs Tersedia',
    },
    {
      name: 'Igniter Gas Dryer X-Flame Series',
      icon: Cpu,
      iconBg: 'bg-red-50 text-red-600',
      keluar: '45 Pcs',
      sisa: '11 Pcs Tersedia',
    },
  ];

  const minStockAlerts = [
    {
      name: 'Motor Drain Samsung WF Commercial',
      sisa: '2 Pcs',
      min: '10 Pcs',
      progress: 20,
    },
    {
      name: 'Coil Gas Valve M-Type Dryer 24V',
      sisa: '1 Pcs',
      min: '8 Pcs',
      progress: 12.5,
    },
    {
      name: 'Bearing SKF 6306 2RS Heavy Duty',
      sisa: '3 Pcs',
      min: '15 Pcs',
      progress: 20,
    },
    {
      name: 'Mainboard Inverter Board LG V-200',
      sisa: '1 Unit',
      min: '5 Unit',
      progress: 20,
    },
  ];

  const audit24hLogs = [
    {
      waktu: '14:28 WIB',
      tanggal: '17 Mei 2025',
      kode: 'BRG-001',
      nama: 'SpeedQueen Stack Washer-Dryer 10.5kg',
      detail: 'Tujuan: Laundry Premium Sukarami',
      jenis: 'Keluar (-1 Unit)',
      isMasuk: false,
      admin: 'Budi Santoso',
      role: 'Admin',
    },
    {
      waktu: '11:15 WIB',
      tanggal: '17 Mei 2025',
      kode: 'BRG-002',
      nama: 'Batch Inverter LG Commercial (6 Unit)',
      detail: 'Vendor: Distributor Pusat Jakarta',
      jenis: 'Masuk (+6 Unit)',
      isMasuk: true,
      admin: 'Budi Santoso',
      role: 'Admin',
    },
    {
      waktu: '09:40 WIB',
      tanggal: '17 Mei 2025',
      kode: 'BRG-003',
      nama: 'Paket Setup Boiler Uap Otomatis 35L',
      detail: 'Tujuan: Express Klin Ilir Barat',
      jenis: 'Keluar (-1 Unit)',
      isMasuk: false,
      admin: 'Budi Santoso',
      role: 'Admin',
    },
    {
      waktu: '16:02 WIB',
      tanggal: '16 Mei 2025',
      kode: 'BRG-004',
      nama: 'Jerigen Sabun Cair Laundry 5L',
      detail: 'Distributor Kimia Palembang',
      jenis: 'Masuk (+10 Unit)',
      isMasuk: true,
      admin: 'Budi Santoso',
      role: 'Admin',
    },
  ];

  return (
    <div className="space-y-6 pb-12 animate-in fade-in duration-200">
      {/* 1. Header Banner */}
      <div className="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <div className="flex items-center space-x-2 mb-2 text-slate-300 text-xs font-semibold">
            <span className="w-2 h-2 rounded-full bg-emerald-400"></span>
            <span>Kondisi stok per Oktober 2026</span>
          </div>
          <h2 className="text-2xl sm:text-3xl font-extrabold tracking-tight">
            Selamat Datang, Bapak Hendra
          </h2>
          <p className="text-xs sm:text-sm text-slate-400 mt-1 max-w-xl">
            Ringkasan eksekutif persediaan, valuasi aset inventaris mesin cuci komersial, dan mutasi barang gudang Palembang.
          </p>
        </div>

        <div className="flex items-center space-x-2 px-3.5 py-1.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-xl text-xs font-semibold text-white shadow-sm w-fit">
          <Eye className="w-4 h-4 text-slate-300" />
          <span>Hanya Lihat</span>
        </div>
      </div>

      {/* 2. Top 3 Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {/* Total Inventaris Barang */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-xs font-bold text-slate-400 uppercase tracking-wider">
              Total Inventaris Barang
            </p>
            <div className="mt-3 flex items-baseline space-x-2">
              <span className="text-3xl font-black text-slate-900 tracking-tight">
                Rp 1.48
              </span>
              <span className="text-base font-bold text-slate-600">Miliar</span>
            </div>
            <p className="text-xs text-slate-400 mt-2">Dihitung dari seluruh barang di stok</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-200/80 text-slate-700 flex items-center justify-center">
            <Wallet className="w-6 h-6" />
          </div>
        </div>

        {/* Total Barang */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-xs font-bold text-slate-400 uppercase tracking-wider">
              Total Barang
            </p>
            <div className="mt-3">
              <span className="text-3xl font-black text-slate-900 tracking-tight">
                148
              </span>
            </div>
            <div className="mt-2 flex items-center space-x-3 text-xs">
              <span className="flex items-center text-emerald-600 font-semibold">
                <span className="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                Siap Jual & Pasang
              </span>
              <span className="text-slate-400">48 Unit Washer/Dryer</span>
            </div>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-200/80 text-slate-700 flex items-center justify-center">
            <Boxes className="w-6 h-6" />
          </div>
        </div>

        {/* Stok Menipis */}
        <div className="bg-white rounded-2xl border border-red-100 p-6 shadow-sm flex items-center justify-between">
          <div>
            <p className="text-xs font-bold text-red-600 uppercase tracking-wider">
              Stok Menipis
            </p>
            <div className="mt-3 flex items-baseline space-x-2">
              <span className="text-3xl font-black text-red-600 tracking-tight">
                7
              </span>
              <span className="text-base font-bold text-red-600">Komponen</span>
            </div>
            <p className="text-xs text-red-500 mt-2">Mencapai atau di bawah batas minimum</p>
          </div>
          <div className="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
            <AlertTriangle className="w-6 h-6" />
          </div>
        </div>
      </div>

      {/* 3. Monthly Mutation Interactive Bar Chart (Matching Image 4) */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
          <div className="flex items-center space-x-3">
            <div className="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
              <BarChart2 className="w-4 h-4" />
            </div>
            <h3 className="font-extrabold text-slate-900 text-base">
              Stok masuk dan stok keluar per bulan.
            </h3>
          </div>

          <div className="flex items-center space-x-4">
            <div className="flex items-center space-x-3 text-xs font-medium">
              <div className="flex items-center space-x-1.5">
                <span className="w-3 h-3 rounded-sm bg-[#182338]"></span>
                <span className="text-slate-600">Barang Masuk</span>
              </div>
              <div className="flex items-center space-x-1.5">
                <span className="w-3 h-3 rounded-sm bg-[#dc2626]"></span>
                <span className="text-slate-600">Barang Keluar</span>
              </div>
            </div>

            <select
              value={selectedRange}
              onChange={(e) => setSelectedRange(e.target.value)}
              className="px-3 py-1 bg-slate-100 rounded-lg text-xs font-semibold text-slate-700 border border-slate-200 focus:outline-none"
            >
              <option value="Jan - Mei 2025">Jan - Mei 2025</option>
              <option value="Jun - Des 2025">Jun - Des 2025</option>
              <option value="Tahun 2025 Penuh">Tahun 2025 Penuh</option>
            </select>
          </div>
        </div>

        {/* Totals Indicator */}
        <div className="flex items-center space-x-6 pb-6 border-b border-slate-100">
          <div>
            <p className="text-[10px] uppercase font-bold text-slate-400">TOTAL MASUK</p>
            <p className="text-xl font-black text-slate-900 flex items-center mt-0.5">
              <span className="w-2 h-2 rounded-full bg-[#182338] mr-2"></span>
              3.195 <span className="text-xs font-medium text-slate-500 ml-1">Unit</span>
            </p>
          </div>
          <div className="h-8 w-px bg-slate-200"></div>
          <div>
            <p className="text-[10px] uppercase font-bold text-slate-400">TOTAL KELUAR</p>
            <p className="text-xl font-black text-slate-900 flex items-center mt-0.5">
              <span className="w-2 h-2 rounded-full bg-[#dc2626] mr-2"></span>
              2.835 <span className="text-xs font-medium text-slate-500 ml-1">Unit</span>
            </p>
          </div>
        </div>

        {/* Custom High-Fidelity Bar Chart */}
        <div className="mt-8 pt-4">
          <div className="relative h-64 flex items-end justify-between px-4 sm:px-12 border-b border-slate-200">
            {/* Horizontal Grid lines */}
            <div className="absolute inset-0 flex flex-col justify-between pointer-events-none opacity-40">
              <div className="border-b border-dashed border-slate-200 w-full text-[10px] text-slate-400 font-medium pl-1">
                1.000 Unit
              </div>
              <div className="border-b border-dashed border-slate-200 w-full text-[10px] text-slate-400 font-medium pl-1">
                800 Unit
              </div>
              <div className="border-b border-dashed border-slate-200 w-full text-[10px] text-slate-400 font-medium pl-1">
                600 Unit
              </div>
              <div className="border-b border-dashed border-slate-200 w-full text-[10px] text-slate-400 font-medium pl-1">
                400 Unit
              </div>
              <div className="border-b border-dashed border-slate-200 w-full text-[10px] text-slate-400 font-medium pl-1">
                200 Unit
              </div>
              <div></div>
            </div>

            {/* Bars for Jan, Feb, Mar, Apr, Mei */}
            {initialBulananData.map((d) => {
              const maxVal = 1000;
              const masukHeight = `${(d.masuk / maxVal) * 100}%`;
              const keluarHeight = `${(d.keluar / maxVal) * 100}%`;

              return (
                <div key={d.bulan} className="flex flex-col items-center z-10 w-24">
                  <div className="flex items-end space-x-2 h-56">
                    {/* Masuk Bar */}
                    <div className="flex flex-col items-center">
                      <span className="text-[10px] font-bold text-slate-700 mb-1">
                        {d.masuk}
                      </span>
                      <div
                        className="w-6 sm:w-8 bg-[#182338] rounded-t-md transition-all duration-300 hover:brightness-125 shadow-sm"
                        style={{ height: masukHeight }}
                      ></div>
                    </div>

                    {/* Keluar Bar */}
                    <div className="flex flex-col items-center">
                      <span className="text-[10px] font-bold text-red-600 mb-1">
                        {d.keluar}
                      </span>
                      <div
                        className="w-6 sm:w-8 bg-[#dc2626] rounded-t-md transition-all duration-300 hover:brightness-125 shadow-sm"
                        style={{ height: keluarHeight }}
                      ></div>
                    </div>
                  </div>
                  <span className="text-xs font-bold text-slate-600 mt-3">{d.bulan}</span>
                </div>
              );
            })}
          </div>
        </div>
      </div>

      {/* 4. Split Two Columns: 5 Mutasi Tertinggi & Batas Minimum Stok */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* Left: 5 Barang dengan Mutasi Stok Tertinggi */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
          <div className="flex items-center justify-between mb-5">
            <div className="flex items-center space-x-2.5">
              <div className="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                <TrendingUp className="w-4 h-4" />
              </div>
              <h3 className="font-extrabold text-slate-900 text-sm">
                5 Barang dengan Mutasi Stok Tertinggi
              </h3>
            </div>
            <span className="text-[11px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md">
              Q1 2026
            </span>
          </div>

          <div className="space-y-3">
            {topMutations.map((item) => {
              const Icon = item.icon;
              return (
                <div
                  key={item.name}
                  className="flex items-center justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-50 transition-colors"
                >
                  <div className="flex items-center space-x-3">
                    <div
                      className={`w-9 h-9 rounded-xl ${item.iconBg} flex items-center justify-center flex-shrink-0`}
                    >
                      <Icon className="w-4 h-4" />
                    </div>
                    <div>
                      <p className="font-bold text-slate-800 text-xs leading-snug">{item.name}</p>
                      <p className="text-[10px] text-slate-400 mt-0.5">Sisa Stok: {item.sisa}</p>
                    </div>
                  </div>

                  <div className="text-right">
                    <p className="text-[10px] text-slate-400 uppercase font-semibold">Total Keluar</p>
                    <p className="text-xs font-black text-slate-900">{item.keluar}</p>
                  </div>
                </div>
              );
            })}
          </div>
        </div>

        {/* Right: Batas Minimum Stok */}
        <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
          <div className="flex items-center space-x-2.5 mb-1">
            <div className="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
              <AlertTriangle className="w-4 h-4" />
            </div>
            <h3 className="font-extrabold text-slate-900 text-sm">Batas Minimum Stok</h3>
          </div>
          <p className="text-xs text-slate-400 mb-5 pl-9">Informasi Batas Minimum Persediaan</p>

          <div className="space-y-3">
            {minStockAlerts.map((part) => (
              <div
                key={part.name}
                className="p-3.5 rounded-xl border border-slate-100 bg-slate-50/50"
              >
                <div className="flex items-center justify-between">
                  <span className="font-bold text-slate-800 text-xs">{part.name}</span>
                  <span className="bg-red-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-md">
                    Sisa: {part.sisa}
                  </span>
                </div>
                <div className="mt-2 flex items-center justify-between text-[11px] text-slate-400">
                  <span>Batas Minimum: {part.min}</span>
                </div>
                <div className="w-full h-1.5 bg-slate-200 rounded-full mt-1.5 overflow-hidden">
                  <div
                    className="h-full bg-red-600 rounded-full"
                    style={{ width: `${part.progress}%` }}
                  ></div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* 5. Bottom Section: Log Mutasi & Transaksi Persediaan (24 Jam Terakhir) */}
      <div className="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div className="flex items-center space-x-3 mb-1">
          <div className="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
            <Calendar className="w-4 h-4" />
          </div>
          <h3 className="font-extrabold text-slate-900 text-sm">
            Log Mutasi & Transaksi Persediaan
          </h3>
        </div>
        <p className="text-xs text-slate-400 mb-5 pl-9">
          Aktivitas 24 Jam Terakhir • Real-time audit trail pergerakan stok
        </p>

        <div className="overflow-x-auto">
          <table className="w-full text-left text-xs">
            <thead>
              <tr className="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[11px] bg-slate-50/50">
                <th className="py-3 px-4">Tanggal & Waktu</th>
                <th className="py-3 px-4">Kode Barang</th>
                <th className="py-3 px-4">Deskripsi Mesin / Barang</th>
                <th className="py-3 px-4">Jenis Transaksi & Jumlah</th>
                <th className="py-3 px-4">Nama Admin</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100 text-slate-700">
              {audit24hLogs.map((log, idx) => (
                <tr key={idx} className="hover:bg-slate-50/80 transition-colors">
                  <td className="py-3.5 px-4">
                    <p className="font-bold text-slate-800">{log.waktu}</p>
                    <p className="text-[11px] text-slate-400">{log.tanggal}</p>
                  </td>

                  <td className="py-3.5 px-4 font-mono font-bold text-slate-600">
                    <span className="bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                      {log.kode}
                    </span>
                  </td>

                  <td className="py-3.5 px-4">
                    <p className="font-bold text-slate-900 leading-snug">{log.nama}</p>
                    <p className="text-[11px] text-slate-400">{log.detail}</p>
                  </td>

                  <td className="py-3.5 px-4">
                    <span
                      className={`font-extrabold ${
                        log.isMasuk ? 'text-blue-600' : 'text-slate-800'
                      }`}
                    >
                      {log.jenis}
                    </span>
                  </td>

                  <td className="py-3.5 px-4">
                    <p className="font-bold text-slate-800">{log.admin}</p>
                    <p className="text-[10px] text-slate-400">{log.role}</p>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        {/* Footer Note */}
        <div className="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-400 gap-2">
          <p>
            Menampilkan 4 log mutasi transaksi persediaan terbaru • Tercatat otomatis dalam audit trail sistem
          </p>
          <div className="flex items-center space-x-1.5 text-slate-500 font-medium">
            <Lock className="w-3.5 h-3.5 text-slate-400" />
            <span>Perubahan data terkunci secara permanen di tampilan ini</span>
          </div>
        </div>
      </div>
    </div>
  );
};
