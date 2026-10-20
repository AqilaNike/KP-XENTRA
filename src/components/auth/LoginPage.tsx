import React, { useState } from 'react';
import {
  Lock,
  User,
  ArrowRight,
  Eye,
  EyeOff,
  Building2,
  ShieldCheck,
  Boxes,
  Activity,
  CheckCircle2,
  Clock,
  Sparkles,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';

export const LoginPage: React.FC = () => {
  const { login, quickLogin } = useInventory();

  const [username, setUsername] = useState('admin');
  const [password, setPassword] = useState('password');
  const [showPassword, setShowPassword] = useState(false);
  const [shift, setShift] = useState('Shift Pagi (08:00 - 17:00 WIB)');
  const [isLoading, setIsLoading] = useState(false);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);
    setTimeout(() => {
      login(username, password, shift);
      setIsLoading(false);
    }, 400);
  };

  const handleQuickDemo = (role: 'Admin Operasional' | 'Owner') => {
    setIsLoading(true);
    setTimeout(() => {
      quickLogin(role, shift);
      setIsLoading(false);
    }, 300);
  };

  return (
    <div className="min-h-screen bg-[#0f1115] text-slate-100 flex items-center justify-center p-4 sm:p-6 lg:p-10 relative overflow-hidden select-none">
      {/* Background Ambient Glows */}
      <div className="absolute -top-40 -left-40 w-96 h-96 bg-red-600/15 rounded-full blur-3xl pointer-events-none"></div>
      <div className="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

      <div className="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-12 bg-[#181a1f] border border-slate-800 rounded-3xl shadow-2xl overflow-hidden relative z-10">
        {/* Left Side: Brand Showcase & Information */}
        <div className="lg:col-span-5 bg-gradient-to-br from-[#1c1f26] via-[#16181d] to-[#121317] p-8 sm:p-10 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800/80">
          <div>
            {/* Brand Logo & Name */}
            <div className="flex items-center space-x-3.5 mb-8">
              <div className="w-12 h-12 rounded-2xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center shadow-lg shadow-red-900/50 text-white font-extrabold text-2xl tracking-wider ring-2 ring-red-500/30">
                X
              </div>
              <div>
                <h1 className="font-extrabold text-white text-base tracking-wide leading-tight">
                  Xentra Mesin Laundry
                </h1>
                <p className="text-[11px] font-bold tracking-widest text-red-500 uppercase">
                  PALEMBANG
                </p>
              </div>
            </div>

            {/* Title & Tagline */}
            <div className="space-y-2 mb-8">
              <div className="inline-flex items-center space-x-1.5 px-3 py-1 bg-red-500/10 border border-red-500/20 rounded-full text-red-400 text-[11px] font-bold">
                <Sparkles className="w-3.5 h-3.5" />
                <span>Sistem Inventaris Pergudangan</span>
              </div>
              <h2 className="text-2xl sm:text-3xl font-black text-white tracking-tight leading-snug">
                Portal Manajemen Operasional & Stok
              </h2>
              <p className="text-xs text-slate-400 leading-relaxed">
                Platform terpusat untuk pemantauan ketersediaan mesin cuci industri, dryer komersial, suku cadang, dan audit mutasi CV Xentra Mesin Laundry.
              </p>
            </div>

            {/* Feature Highlights */}
            <div className="space-y-3">
              <div className="flex items-start space-x-3 p-3 rounded-xl bg-slate-900/60 border border-slate-800/60">
                <div className="w-7 h-7 rounded-lg bg-red-500/10 text-red-400 flex items-center justify-center flex-shrink-0 mt-0.5">
                  <Boxes className="w-4 h-4" />
                </div>
                <div>
                  <h4 className="text-xs font-bold text-slate-200">Katalog Data Master Lengkap</h4>
                  <p className="text-[11px] text-slate-400 leading-tight mt-0.5">
                    Mesin Huebsch, Speed Queen, LG Commercial, sparepart, dan chemical.
                  </p>
                </div>
              </div>

              <div className="flex items-start space-x-3 p-3 rounded-xl bg-slate-900/60 border border-slate-800/60">
                <div className="w-7 h-7 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center flex-shrink-0 mt-0.5">
                  <Activity className="w-4 h-4" />
                </div>
                <div>
                  <h4 className="text-xs font-bold text-slate-200">Audit Trail Mutasi Real-Time</h4>
                  <p className="text-[11px] text-slate-400 leading-tight mt-0.5">
                    Pencatatan akurat barang masuk dari vendor dan pengiriman ke mitra.
                  </p>
                </div>
              </div>

              <div className="flex items-start space-x-3 p-3 rounded-xl bg-slate-900/60 border border-slate-800/60">
                <div className="w-7 h-7 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center flex-shrink-0 mt-0.5">
                  <ShieldCheck className="w-4 h-4" />
                </div>
                <div>
                  <h4 className="text-xs font-bold text-slate-200">Hak Akses Peran Terpisah (RBAC)</h4>
                  <p className="text-[11px] text-slate-400 leading-tight mt-0.5">
                    Otoritas operasional untuk Admin dan dasbor eksekutif untuk Owner.
                  </p>
                </div>
              </div>
            </div>
          </div>

          {/* Footer note */}
          <div className="mt-8 pt-6 border-t border-slate-800/80 flex items-center justify-between text-[11px] text-slate-500">
            <span className="flex items-center space-x-1.5">
              <Building2 className="w-3.5 h-3.5" />
              <span>Gudang Utama Palembang</span>
            </span>
            <span>v2.4.0 Production</span>
          </div>
        </div>

        {/* Right Side: Login Form & Quick Access */}
        <div className="lg:col-span-7 bg-white p-8 sm:p-10 flex flex-col justify-between text-slate-900">
          <div>
            <div className="mb-6">
              <h3 className="text-2xl font-black text-slate-900 tracking-tight">
                Masuk ke Akun Anda
              </h3>
              <p className="text-xs text-slate-500 mt-1">
                Gunakan kredensial Anda atau pilih akun demo di bawah untuk masuk langsung.
              </p>
            </div>

            {/* Quick Demo Login Cards */}
            <div className="mb-6">
              <p className="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2.5">
                ⚡ Akses Cepat Akun Demo (1-Klik):
              </p>
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                {/* Admin Card */}
                <button
                  type="button"
                  onClick={() => handleQuickDemo('Admin Operasional')}
                  className="p-3.5 rounded-2xl border-2 border-slate-200 hover:border-red-500 hover:bg-red-50/40 text-left transition-all duration-150 group shadow-sm"
                >
                  <div className="flex items-center justify-between">
                    <span className="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">
                      Akses Operasional
                    </span>
                    <span className="text-xs text-slate-400 group-hover:text-red-600 transition-colors">
                      Masuk ➔
                    </span>
                  </div>
                  <h4 className="font-extrabold text-slate-900 text-sm mt-2 group-hover:text-red-600 transition-colors">
                    Budi Santoso
                  </h4>
                  <p className="text-[11px] text-slate-500">Admin Operasional Gudang</p>
                  <p className="text-[10px] text-slate-400 mt-1 font-mono">
                    User: <strong>admin</strong> • Pass: <strong>password</strong>
                  </p>
                </button>

                {/* Owner Card */}
                <button
                  type="button"
                  onClick={() => handleQuickDemo('Owner')}
                  className="p-3.5 rounded-2xl border-2 border-slate-200 hover:border-amber-500 hover:bg-amber-50/40 text-left transition-all duration-150 group shadow-sm"
                >
                  <div className="flex items-center justify-between">
                    <span className="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">
                      Akses Eksekutif
                    </span>
                    <span className="text-xs text-slate-400 group-hover:text-amber-600 transition-colors">
                      Masuk ➔
                    </span>
                  </div>
                  <h4 className="font-extrabold text-slate-900 text-sm mt-2 group-hover:text-amber-600 transition-colors">
                    Bapak Hendra
                  </h4>
                  <p className="text-[11px] text-slate-500">Owner CV Xentra</p>
                  <p className="text-[10px] text-slate-400 mt-1 font-mono">
                    User: <strong>owner</strong> • Pass: <strong>password</strong>
                  </p>
                </button>
              </div>
            </div>

            {/* Divider */}
            <div className="relative my-6">
              <div className="absolute inset-0 flex items-center">
                <div className="w-full border-t border-slate-200"></div>
              </div>
              <div className="relative flex justify-center text-xs">
                <span className="bg-white px-3 text-slate-400 font-semibold uppercase text-[10px] tracking-wider">
                  Atau Masuk Manual
                </span>
              </div>
            </div>

            {/* Form */}
            <form onSubmit={handleSubmit} className="space-y-4 text-xs">
              {/* Username Input */}
              <div>
                <label className="font-bold text-slate-700 block mb-1">
                  Username / ID Pengguna
                </label>
                <div className="relative">
                  <User className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                  <input
                    type="text"
                    required
                    value={username}
                    onChange={(e) => setUsername(e.target.value)}
                    placeholder="Masukkan 'admin' atau 'owner'"
                    className="w-full pl-10 pr-4 py-2.5 bg-slate-50 hover:bg-slate-100/60 focus:bg-white text-xs sm:text-sm text-slate-800 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all"
                  />
                </div>
              </div>

              {/* Password Input */}
              <div>
                <div className="flex items-center justify-between mb-1">
                  <label className="font-bold text-slate-700">Password</label>
                  <span className="text-[10px] text-slate-400">Default: password</span>
                </div>
                <div className="relative">
                  <Lock className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                  <input
                    type={showPassword ? 'text' : 'password'}
                    required
                    value={password}
                    onChange={(e) => setPassword(e.target.value)}
                    placeholder="••••••••"
                    className="w-full pl-10 pr-10 py-2.5 bg-slate-50 hover:bg-slate-100/60 focus:bg-white text-xs sm:text-sm text-slate-800 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all font-mono"
                  />
                  <button
                    type="button"
                    onClick={() => setShowPassword(!showPassword)}
                    className="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                  >
                    {showPassword ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                  </button>
                </div>
              </div>

              {/* Shift Selection */}
              <div>
                <label className="font-bold text-slate-700 block mb-1">
                  Pilih Shift Kerja Aktif
                </label>
                <div className="relative">
                  <Clock className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                  <select
                    value={shift}
                    onChange={(e) => setShift(e.target.value)}
                    className="w-full pl-10 pr-4 py-2.5 bg-slate-50 text-xs text-slate-800 font-medium rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 appearance-none cursor-pointer"
                  >
                    <option value="Shift Pagi (08:00 - 17:00 WIB)">
                      Shift Pagi (08:00 - 17:00 WIB) — Aktif
                    </option>
                    <option value="Shift Malam (17:00 - 01:00 WIB)">
                      Shift Malam (17:00 - 01:00 WIB)
                    </option>
                    <option value="Otoritas Eksekutif">
                      Otoritas Eksekutif / Pimpinan
                    </option>
                  </select>
                </div>
              </div>

              {/* Submit Button */}
              <button
                type="submit"
                disabled={isLoading}
                className="w-full mt-2 py-3 bg-[#dc2626] hover:bg-red-700 text-white rounded-xl font-bold text-xs sm:text-sm shadow-lg shadow-red-600/30 flex items-center justify-center space-x-2 transition-all duration-150 disabled:opacity-50"
              >
                <span>{isLoading ? 'Memvalidasi Sesi...' : 'Masuk ke Sistem Inventaris'}</span>
                {!isLoading && <ArrowRight className="w-4 h-4" />}
              </button>
            </form>
          </div>

          {/* Privacy / Security Notice */}
          <div className="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
            <span className="flex items-center space-x-1">
              <CheckCircle2 className="w-3.5 h-3.5 text-emerald-600" />
              <span>Sesi terenkripsi & tercatat dalam audit trail</span>
            </span>
            <span className="font-medium text-slate-500">Cabang Palembang</span>
          </div>
        </div>
      </div>
    </div>
  );
};
