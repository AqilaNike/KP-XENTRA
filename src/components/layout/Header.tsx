import React, { useState, useRef, useEffect } from 'react';
import {
  Building2,
  Search,
  Bell,
  CheckCircle2,
  AlertTriangle,
  Info,
  ChevronDown,
  UserCheck,
  Shield,
  Layers,
  LogOut,
} from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';

export const Header: React.FC = () => {
  const {
    currentUser,
    switchUserRole,
    searchQuery,
    setSearchQuery,
    notifications,
    unreadNotifCount,
    markNotifRead,
    currentView,
    logout,
  } = useInventory();

  const [isNotifOpen, setIsNotifOpen] = useState(false);
  const [isProfileOpen, setIsProfileOpen] = useState(false);
  const notifRef = useRef<HTMLDivElement>(null);
  const profileRef = useRef<HTMLDivElement>(null);

  // Close dropdowns on outside click
  useEffect(() => {
    const handleClickOutside = (e: MouseEvent) => {
      if (notifRef.current && !notifRef.current.contains(e.target as Node)) {
        setIsNotifOpen(false);
      }
      if (profileRef.current && !profileRef.current.contains(e.target as Node)) {
        setIsProfileOpen(false);
      }
    };
    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  // Keyboard shortcut Ctrl+K to focus search
  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        const searchInput = document.getElementById('global-search-input');
        if (searchInput) searchInput.focus();
      }
    };
    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, []);

  const getBreadcrumb = () => {
    switch (currentView) {
      case 'data-barang':
        return (
          <div className="flex items-center space-x-2 text-xs font-semibold text-slate-700">
            <Layers className="w-4 h-4 text-slate-500" />
            <span>Data Barang</span>
          </div>
        );
      case 'laporan':
        return (
          <div className="flex items-center space-x-1.5 text-xs text-slate-500">
            <Building2 className="w-3.5 h-3.5 text-slate-400" />
            <span className="font-semibold text-slate-700">Gudang</span>
            <span>/</span>
            <span>Operasional Palembang</span>
            <span>/</span>
            <span className="inline-flex items-center text-blue-600 font-medium">
              <span className="w-1.5 h-1.5 rounded-full bg-blue-500 mr-1.5 animate-pulse"></span>
              Cabang Palembang
            </span>
          </div>
        );
      case 'owner':
        return (
          <div className="flex items-center space-x-2 text-xs font-semibold text-slate-700">
            <Shield className="w-4 h-4 text-emerald-600" />
            <span>Pemantauan Owner • Hak Akses Eksekutif</span>
          </div>
        );
      default:
        return (
          <div className="flex items-center space-x-2 text-xs font-semibold text-slate-700">
            <Building2 className="w-4 h-4 text-slate-500" />
            <span>Operasional Palembang</span>
          </div>
        );
    }
  };

  return (
    <header className="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between sticky top-0 z-20 shadow-sm">
      {/* Left: Breadcrumb */}
      <div className="flex items-center">{getBreadcrumb()}</div>

      {/* Center: Search Bar */}
      <div className="flex-1 max-w-xl mx-8">
        <div className="relative">
          <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            id="global-search-input"
            type="text"
            placeholder="Cari kode barang, transaksi, invoice..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="w-full pl-10 pr-12 py-2 bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all"
          />
          <span className="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-semibold text-slate-400 bg-slate-200/70 border border-slate-300/80 px-1.5 py-0.5 rounded">
            Ctrl K
          </span>
        </div>
      </div>

      {/* Right: Notifications & User Profile */}
      <div className="flex items-center space-x-4">
        {/* Notification Bell */}
        <div className="relative" ref={notifRef}>
          <button
            onClick={() => setIsNotifOpen(!isNotifOpen)}
            className="relative p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors"
            title="Notifikasi Sistem"
          >
            <Bell className="w-5 h-5" />
            {unreadNotifCount > 0 && (
              <span className="absolute 1 top-1.5 right-1.5 w-4 h-4 rounded-full bg-amber-400 text-slate-900 text-[10px] font-black flex items-center justify-center border-2 border-white shadow-sm">
                {unreadNotifCount}
              </span>
            )}
          </button>

          {/* Notification Dropdown */}
          {isNotifOpen && (
            <div className="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-xl shadow-xl border border-slate-200 py-2 z-50 animate-in fade-in zoom-in-95 duration-100">
              <div className="px-4 py-2 border-b border-slate-100 flex items-center justify-between">
                <span className="font-bold text-xs uppercase tracking-wider text-slate-600">
                  Notifikasi Gudang
                </span>
                <span className="text-[11px] font-semibold text-red-600 bg-red-50 px-2 py-0.5 rounded-full">
                  {unreadNotifCount} Baru
                </span>
              </div>
              <div className="max-h-72 overflow-y-auto divide-y divide-slate-100">
                {notifications.map((notif) => (
                  <div
                    key={notif.id}
                    onClick={() => markNotifRead(notif.id)}
                    className={`p-3.5 hover:bg-slate-50 cursor-pointer flex items-start space-x-3 transition-colors ${
                      !notif.read ? 'bg-amber-50/40' : ''
                    }`}
                  >
                    <div className="mt-0.5">
                      {notif.type === 'alert' && (
                        <div className="w-6 h-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                          <AlertTriangle className="w-3.5 h-3.5" />
                        </div>
                      )}
                      {notif.type === 'success' && (
                        <div className="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                          <CheckCircle2 className="w-3.5 h-3.5" />
                        </div>
                      )}
                      {notif.type === 'info' && (
                        <div className="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                          <Info className="w-3.5 h-3.5" />
                        </div>
                      )}
                    </div>
                    <div className="flex-1">
                      <p className="text-xs font-semibold text-slate-800">{notif.title}</p>
                      <p className="text-[11px] text-slate-500 mt-0.5 leading-snug">
                        {notif.message}
                      </p>
                      <p className="text-[10px] text-slate-400 mt-1">{notif.time}</p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          )}
        </div>

        {/* User Profile & Role Switcher */}
        <div className="relative" ref={profileRef}>
          <button
            onClick={() => setIsProfileOpen(!isProfileOpen)}
            className="flex items-center space-x-3 p-1 rounded-xl hover:bg-slate-100 transition-colors"
          >
            <div className="w-9 h-9 rounded-full bg-slate-800 text-white font-bold text-xs flex items-center justify-center ring-2 ring-slate-200">
              {currentUser.role === 'Owner' ? 'HN' : 'BS'}
            </div>
            <div className="text-left hidden sm:block">
              <p className="text-xs font-bold text-slate-800 leading-tight">
                {currentUser.nama}
              </p>
              <p className="text-[10px] font-medium text-slate-500">
                {currentUser.role}
              </p>
            </div>
            <ChevronDown className="w-3.5 h-3.5 text-slate-400" />
          </button>

          {/* Profile Dropdown */}
          {isProfileOpen && (
            <div className="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-slate-200 p-2 z-50 animate-in fade-in zoom-in-95 duration-100">
              <div className="p-3 border-b border-slate-100">
                <p className="text-xs font-bold text-slate-800">{currentUser.nama}</p>
                <p className="text-[11px] text-slate-500">{currentUser.role} • Palembang</p>
              </div>

              <div className="py-2">
                <p className="text-[10px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-1">
                  Ganti Hak Akses / Tampilan
                </p>
                <button
                  onClick={() => {
                    switchUserRole();
                    setIsProfileOpen(false);
                  }}
                  className="w-full flex items-center space-x-2.5 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors"
                >
                  <UserCheck className="w-4 h-4 text-red-600" />
                  <span>
                    Beralih ke: {currentUser.role === 'Admin Operasional' ? 'Owner (Hendra)' : 'Admin Operasional (Budi Santoso)'}
                  </span>
                </button>
              </div>

              <div className="pt-2 border-t border-slate-100">
                <button
                  onClick={() => {
                    setIsProfileOpen(false);
                    logout();
                  }}
                  className="w-full flex items-center space-x-2.5 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                >
                  <LogOut className="w-4 h-4 text-red-600" />
                  <span>Keluar dari Akun</span>
                </button>
              </div>
            </div>
          )}
        </div>
      </div>
    </header>
  );
};
