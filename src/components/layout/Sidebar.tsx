import React from 'react';
import {
  LayoutDashboard,
  Boxes,
  ArrowDownToLine,
  ArrowUpFromLine,
  History,
  FileBarChart,
  ShieldCheck,
  Settings,
  LogOut,
  Lock,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';

interface SidebarProps {
  onLogoutClick: () => void;
}

export const Sidebar: React.FC<SidebarProps> = ({ onLogoutClick }) => {
  const { currentView, setCurrentView, currentUser, showToast } = useInventory();
  const isOwner = currentUser.role === 'Owner';

  const navigasiGudang = [
    { id: 'dashboard', label: 'Dashboard', icon: LayoutDashboard },
    { id: 'data-barang', label: 'Data Barang', icon: Boxes },
    { id: 'stok-masuk', label: 'Stok Masuk', icon: ArrowDownToLine },
    { id: 'stok-keluar', label: 'Stok Keluar', icon: ArrowUpFromLine },
    { id: 'riwayat', label: 'Riwayat Stok', icon: History },
    { id: 'laporan', label: 'Laporan', icon: FileBarChart },
  ];

  const otoritasSistem = [
    { id: 'owner', label: 'Pemantauan Owner', icon: ShieldCheck },
    { id: 'pengaturan', label: 'Pengaturan', icon: Settings },
  ];

  // Permissions rule:
  // - Owner: only allowed 'owner' and 'laporan'
  // - Admin Operasional: allowed everything EXCEPT 'owner'
  const isMenuAllowed = (menuId: string) => {
    if (isOwner) {
      return menuId === 'owner' || menuId === 'laporan';
    } else {
      return menuId !== 'owner';
    }
  };

  const handleMenuClick = (menuId: string) => {
    if (!isMenuAllowed(menuId)) {
      if (isOwner) {
        showToast(
          'Akses Terkunci: Akun Owner hanya dapat mengakses menu Pemantauan Owner dan Laporan.',
          'error'
        );
      } else {
        showToast(
          'Akses Ditolak: Menu Pemantauan Owner khusus untuk hak akses Owner (Bapak Hendra). Admin Operasional tidak dapat mengelola menu ini.',
          'error'
        );
      }
      return;
    }
    setCurrentView(menuId);
  };

  return (
    <aside className="w-64 bg-[#181a1e] text-slate-300 min-h-screen flex flex-col justify-between border-r border-slate-800 select-none flex-shrink-0 z-30">
      <div>
        {/* Brand Header */}
        <div className="p-5 flex items-center space-x-3 border-b border-slate-800/80">
          <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center shadow-lg shadow-red-900/40 text-white font-extrabold text-xl tracking-wider">
            X
          </div>
          <div>
            <h1 className="font-bold text-white text-sm leading-tight tracking-wide">
              Xentra Mesin Laundry
            </h1>
            <p className="text-[11px] font-medium tracking-wider text-slate-400 uppercase">
              PALEMBANG
            </p>
          </div>
        </div>

        {/* Current Active Role Badge */}
        <div className="px-4 pt-3 pb-1">
          <div
            className={`px-3 py-1.5 rounded-lg border text-[11px] font-semibold flex items-center justify-between ${
              isOwner
                ? 'bg-amber-950/40 border-amber-800/50 text-amber-300'
                : 'bg-blue-950/40 border-blue-800/50 text-blue-300'
            }`}
          >
            <span>Peran: {currentUser.role}</span>
            {isOwner && (
              <span className="bg-amber-500 text-slate-900 text-[9px] font-bold px-1.5 py-0.2 rounded">
                Hanya Pantau
              </span>
            )}
          </div>
        </div>

        {/* Navigation Section: Navigasi Gudang */}
        <div className="px-4 py-3">
          <p className="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-2 px-3">
            NAVIGASI GUDANG
          </p>
          <div className="space-y-1">
            {navigasiGudang.map((item) => {
              const Icon = item.icon;
              const isActive = currentView === item.id;
              const isLocked = !isMenuAllowed(item.id);

              return (
                <button
                  key={item.id}
                  onClick={() => handleMenuClick(item.id)}
                  title={
                    isLocked
                      ? 'Terkunci untuk akun Owner (Khusus Admin Operasional)'
                      : item.label
                  }
                  className={`w-full flex items-center justify-between px-3 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 ${
                    isActive
                      ? 'bg-[#dc2626] text-white shadow-md shadow-red-600/30'
                      : isLocked
                      ? 'text-slate-600 hover:text-slate-500 hover:bg-slate-900/30 cursor-not-allowed opacity-60'
                      : 'text-slate-400 hover:text-white hover:bg-slate-800/60'
                  }`}
                >
                  <div className="flex items-center space-x-3">
                    <Icon className={`w-5 h-5 ${isActive ? 'text-white' : isLocked ? 'text-slate-600' : 'text-slate-400'}`} />
                    <span>{item.label}</span>
                  </div>

                  {isLocked && <Lock className="w-3.5 h-3.5 text-slate-600" />}
                </button>
              );
            })}
          </div>
        </div>

        {/* Navigation Section: Otoritas & Sistem */}
        <div className="px-4 py-2">
          <p className="text-[10px] font-bold tracking-wider text-slate-400 uppercase mb-2 px-3">
            OTORITAS & SISTEM
          </p>
          <div className="space-y-1">
            {otoritasSistem.map((item) => {
              const Icon = item.icon;
              const isActive = currentView === item.id;
              const isLocked = !isMenuAllowed(item.id);

              return (
                <button
                  key={item.id}
                  onClick={() => handleMenuClick(item.id)}
                  title={
                    isLocked
                      ? item.id === 'owner'
                        ? 'Terkunci untuk Admin (Khusus Hak Akses Owner)'
                        : 'Terkunci untuk akun Owner'
                      : item.label
                  }
                  className={`w-full flex items-center justify-between px-3 py-2.5 rounded-xl font-medium text-sm transition-all duration-150 ${
                    isActive
                      ? 'bg-[#dc2626] text-white shadow-md shadow-red-600/30'
                      : isLocked
                      ? 'text-slate-600 hover:text-slate-500 hover:bg-slate-900/30 cursor-not-allowed opacity-60'
                      : 'text-slate-400 hover:text-white hover:bg-slate-800/60'
                  }`}
                >
                  <div className="flex items-center space-x-3">
                    <Icon className={`w-5 h-5 ${isActive ? 'text-white' : isLocked ? 'text-slate-600' : 'text-slate-400'}`} />
                    <span>{item.label}</span>
                  </div>

                  {isLocked && <Lock className="w-3.5 h-3.5 text-slate-600" />}
                </button>
              );
            })}
          </div>
        </div>
      </div>

      {/* Bottom: Keluar Sistem */}
      <div className="p-4 border-t border-slate-800/80">
        <button
          onClick={onLogoutClick}
          className="w-full bg-white hover:bg-slate-100 text-slate-800 font-semibold px-4 py-2.5 rounded-xl flex items-center space-x-2.5 transition-colors shadow-sm text-sm"
        >
          <LogOut className="w-4 h-4 text-red-600" />
          <span>Keluar Sistem</span>
        </button>
      </div>
    </aside>
  );
};
