import React, { createContext, useContext, useState, useEffect } from 'react';
import type { Barang, TransaksiStok, UserProfile, NotificationItem } from '../types';
import { initialBarang, initialTransaksi, initialUsers, initialNotifications } from '../data/initialData';
import confetti from 'canvas-confetti';

interface Toast {
  id: string;
  message: string;
  type: 'success' | 'error' | 'info';
}

interface InventoryContextType {
  barangList: Barang[];
  transaksiList: TransaksiStok[];
  currentUser: UserProfile;
  switchUserRole: () => void;
  currentView: string;
  setCurrentView: (view: string) => void;
  notifications: NotificationItem[];
  unreadNotifCount: number;
  markNotifRead: (id: string) => void;
  searchQuery: string;
  setSearchQuery: (q: string) => void;
  addBarang: (barang: Omit<Barang, 'id'>) => void;
  updateBarang: (barang: Barang) => void;
  deleteBarang: (id: string) => void;
  recordTransaksi: (params: {
    barangId: string;
    jenis: 'Stok Masuk' | 'Stok Keluar';
    jumlah: number;
    penerimaPemasok: string;
    keterangan: string;
    noReferensi?: string;
  }) => boolean;
  resetData: () => void;
  isInputModalOpen: boolean;
  setIsInputModalOpen: (open: boolean) => void;
  defaultModalType: 'Stok Masuk' | 'Stok Keluar';
  openInputModalWith: (type: 'Stok Masuk' | 'Stok Keluar', barangId?: string) => void;
  isAuthenticated: boolean;
  login: (username: string, password: string, shift?: string) => boolean;
  quickLogin: (role: 'Admin Operasional' | 'Owner', shift?: string) => void;
  logout: () => void;
  toasts: Toast[];
  showToast: (message: string, type?: 'success' | 'error' | 'info') => void;
  removeToast: (id: string) => void;
}

const InventoryContext = createContext<InventoryContextType | undefined>(undefined);

export const InventoryProvider: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const [barangList, setBarangList] = useState<Barang[]>(() => {
    const saved = localStorage.getItem('xentra_barang_v1');
    if (saved) {
      try { return JSON.parse(saved); } catch (e) { console.error(e); }
    }
    return initialBarang;
  });

  const [transaksiList, setTransaksiList] = useState<TransaksiStok[]>(() => {
    const saved = localStorage.getItem('xentra_transaksi_v1');
    if (saved) {
      try { return JSON.parse(saved); } catch (e) { console.error(e); }
    }
    return initialTransaksi;
  });

  const [currentUser, setCurrentUser] = useState<UserProfile>(() => {
    const saved = localStorage.getItem('xentra_user_v1');
    if (saved) {
      try { return JSON.parse(saved); } catch (e) { console.error(e); }
    }
    return initialUsers[0]; // Budi Santoso (Admin Operasional)
  });

  const [currentView, setCurrentView] = useState<string>('dashboard');
  const [notifications, setNotifications] = useState<NotificationItem[]>(initialNotifications);
  const [searchQuery, setSearchQuery] = useState<string>('');
  const [isInputModalOpen, setIsInputModalOpen] = useState<boolean>(false);
  const [defaultModalType, setDefaultModalType] = useState<'Stok Masuk' | 'Stok Keluar'>('Stok Masuk');
  const [toasts, setToasts] = useState<Toast[]>([]);
  
  // Authentication state
  const [isAuthenticated, setIsAuthenticated] = useState<boolean>(() => {
    const savedAuth = localStorage.getItem('xentra_auth_v1');
    return savedAuth === 'true';
  });

  useEffect(() => {
    localStorage.setItem('xentra_auth_v1', String(isAuthenticated));
  }, [isAuthenticated]);

  useEffect(() => {
    localStorage.setItem('xentra_barang_v1', JSON.stringify(barangList));
  }, [barangList]);

  useEffect(() => {
    localStorage.setItem('xentra_transaksi_v1', JSON.stringify(transaksiList));
  }, [transaksiList]);

  useEffect(() => {
    localStorage.setItem('xentra_user_v1', JSON.stringify(currentUser));
  }, [currentUser]);

  const showToast = (message: string, type: 'success' | 'error' | 'info' = 'success') => {
    const id = Date.now().toString() + Math.random().toString().slice(2, 6);
    setToasts((prev) => [...prev, { id, message, type }]);
    setTimeout(() => {
      removeToast(id);
    }, 4000);
  };

  const removeToast = (id: string) => {
    setToasts((prev) => prev.filter((t) => t.id !== id));
  };

  const switchUserRole = () => {
    if (currentUser.role === 'Admin Operasional') {
      setCurrentUser(initialUsers[1]); // Owner Hendra
      setCurrentView('owner');
      showToast('Beralih ke tampilan Owner (Bapak Hendra)', 'info');
    } else {
      setCurrentUser(initialUsers[0]); // Admin Budi Santoso
      setCurrentView('dashboard');
      showToast('Beralih ke tampilan Admin Operasional (Budi Santoso)', 'info');
    }
  };

  const markNotifRead = (id: string) => {
    setNotifications((prev) =>
      prev.map((n) => (n.id === id ? { ...n, read: true } : n))
    );
  };

  const unreadNotifCount = notifications.filter((n) => !n.read).length;

  const addBarang = (itemData: Omit<Barang, 'id'>) => {
    if (currentUser.role === 'Owner') {
      showToast('Aksi Ditolak: Akun Owner tidak memiliki izin menambah data master barang.', 'error');
      return;
    }
    const nextNum = barangList.length + 1;
    const newId = `BRG-${String(nextNum).padStart(3, '0')}`;
    const newItem: Barang = {
      ...itemData,
      id: newId,
    };
    setBarangList((prev) => [newItem, ...prev]);
    showToast(`Barang baru ${newItem.nama} (${newId}) berhasil ditambahkan!`, 'success');
  };

  const updateBarang = (item: Barang) => {
    if (currentUser.role === 'Owner') {
      showToast('Aksi Ditolak: Akun Owner tidak memiliki izin mengubah data master barang.', 'error');
      return;
    }
    setBarangList((prev) =>
      prev.map((b) => (b.id === item.id ? item : b))
    );
    showToast(`Data barang ${item.id} berhasil diperbarui!`, 'success');
  };

  const deleteBarang = (id: string) => {
    if (currentUser.role === 'Owner') {
      showToast('Aksi Ditolak: Akun Owner tidak memiliki izin menghapus data master barang.', 'error');
      return;
    }
    const item = barangList.find((b) => b.id === id);
    setBarangList((prev) => prev.filter((b) => b.id !== id));
    showToast(`Barang ${item?.nama || id} berhasil dihapus dari inventaris.`, 'info');
  };

  const recordTransaksi = ({
    barangId,
    jenis,
    jumlah,
    penerimaPemasok,
    keterangan,
    noReferensi,
  }: {
    barangId: string;
    jenis: 'Stok Masuk' | 'Stok Keluar';
    jumlah: number;
    penerimaPemasok: string;
    keterangan: string;
    noReferensi?: string;
  }): boolean => {
    if (currentUser.role === 'Owner') {
      showToast('Aksi Ditolak: Akun Owner hanya memiliki akses pantau (Hanya Lihat).', 'error');
      return false;
    }
    const item = barangList.find((b) => b.id === barangId);
    if (!item) {
      showToast('Barang tidak ditemukan!', 'error');
      return false;
    }

    if (jenis === 'Stok Keluar' && item.stokAktual < jumlah) {
      showToast(`Stok tidak mencukupi! Tersedia hanya ${item.stokAktual} ${item.satuan}.`, 'error');
      return false;
    }

    const stokAwal = item.stokAktual;
    const stokAkhir = jenis === 'Stok Masuk' ? stokAwal + jumlah : stokAwal - jumlah;

    // Recalculate status
    let statusStok: 'Normal' | 'Menipis' | 'Kritis' = 'Normal';
    if (stokAkhir <= item.batasMin / 2) {
      statusStok = 'Kritis';
    } else if (stokAkhir <= item.batasMin) {
      statusStok = 'Menipis';
    }

    // Update item
    const updatedBarang: Barang = {
      ...item,
      stokAktual: stokAkhir,
      statusStok,
      totalMasukBulanIni: jenis === 'Stok Masuk' ? item.totalMasukBulanIni + jumlah : item.totalMasukBulanIni,
      totalKeluarBulanIni: jenis === 'Stok Keluar' ? item.totalKeluarBulanIni + jumlah : item.totalKeluarBulanIni,
    };

    setBarangList((prev) => prev.map((b) => (b.id === barangId ? updatedBarang : b)));

    // Create transaction log
    const now = new Date();
    const timeStr = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')} WIB`;
    const dateStr = `Hari ini, ${now.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })}`;

    const newTrx: TransaksiStok = {
      id: `TRX-${Date.now().toString().slice(-6)}`,
      tanggal: dateStr,
      waktu: timeStr,
      barangId: item.id,
      barangNama: item.nama,
      barangKategori: item.kategori,
      jenisTransaksi: jenis,
      jumlah,
      satuan: item.satuan,
      stokAwal,
      stokAkhir,
      penerimaPemasok,
      keterangan: noReferensi ? `${keterangan} (${noReferensi})` : keterangan,
      noReferensi,
      admin: currentUser.nama,
      adminInisial: currentUser.inisial,
    };

    setTransaksiList((prev) => [newTrx, ...prev]);

    // Confetti effect on success
    try {
      confetti({
        particleCount: 50,
        spread: 60,
        origin: { y: 0.8 },
      });
    } catch (e) {
      // safe fallback
    }

    showToast(
      `Transaksi ${jenis} berhasil dicatat: ${item.nama} (${jenis === 'Stok Masuk' ? '+' : '-'}${jumlah} ${item.satuan})`,
      'success'
    );
    return true;
  };

  const openInputModalWith = (type: 'Stok Masuk' | 'Stok Keluar') => {
    if (currentUser.role === 'Owner') {
      showToast('Aksi Ditolak: Akun Owner hanya memiliki akses pantau (Hanya Lihat).', 'error');
      return;
    }
    setDefaultModalType(type);
    setIsInputModalOpen(true);
  };

  const login = (usernameInput: string, passwordInput: string, shiftInput?: string): boolean => {
    const cleanUser = usernameInput.trim().toLowerCase();
    const cleanPass = passwordInput.trim();

    if (!cleanUser || !cleanPass) {
      showToast('Harap masukkan username dan password.', 'error');
      return false;
    }

    // Admin match: username 'admin', 'budi', or 'budisantoso'
    if (cleanUser === 'admin' || cleanUser === 'budi' || cleanUser === 'budisantoso') {
      const adminUser: UserProfile = {
        ...initialUsers[0],
        shift: shiftInput || 'Shift Pagi (08:00 - 17:00 WIB)',
      };
      setCurrentUser(adminUser);
      setIsAuthenticated(true);
      setCurrentView('dashboard');
      showToast(`Selamat datang, ${adminUser.nama}! Anda masuk sebagai Admin Operasional.`, 'success');
      return true;
    }

    // Owner match: username 'owner', 'hendra', or 'bapakhendra'
    if (cleanUser === 'owner' || cleanUser === 'hendra' || cleanUser === 'bapakhendra') {
      const ownerUser: UserProfile = {
        ...initialUsers[1],
        shift: 'Otoritas Eksekutif',
      };
      setCurrentUser(ownerUser);
      setIsAuthenticated(true);
      setCurrentView('owner');
      showToast(`Selamat datang, Bapak Hendra! Anda masuk sebagai Owner CV Xentra.`, 'success');
      return true;
    }

    showToast('Username atau password salah! Gunakan akun demo "admin" atau "owner".', 'error');
    return false;
  };

  const quickLogin = (role: 'Admin Operasional' | 'Owner', shiftInput?: string) => {
    if (role === 'Admin Operasional') {
      const adminUser: UserProfile = {
        ...initialUsers[0],
        shift: shiftInput || 'Shift Pagi (08:00 - 17:00 WIB)',
      };
      setCurrentUser(adminUser);
      setIsAuthenticated(true);
      setCurrentView('dashboard');
      showToast('Masuk sebagai Budi Santoso (Admin Operasional Gudang)', 'success');
    } else {
      const ownerUser: UserProfile = {
        ...initialUsers[1],
        shift: 'Otoritas Eksekutif',
      };
      setCurrentUser(ownerUser);
      setIsAuthenticated(true);
      setCurrentView('owner');
      showToast('Masuk sebagai Bapak Hendra (Owner CV Xentra)', 'success');
    }
  };

  const logout = () => {
    setIsAuthenticated(false);
    localStorage.removeItem('xentra_auth_v1');
    showToast('Sesi operasional berhasil ditutup. Silakan login kembali.', 'info');
  };

  const resetData = () => {
    localStorage.removeItem('xentra_barang_v1');
    localStorage.removeItem('xentra_transaksi_v1');
    localStorage.removeItem('xentra_user_v1');
    localStorage.removeItem('xentra_auth_v1');
    setBarangList(initialBarang);
    setTransaksiList(initialTransaksi);
    setCurrentUser(initialUsers[0]);
    setCurrentView('dashboard');
    setIsAuthenticated(false);
    showToast('Seluruh data inventaris telah di-reset ke data bawaan.', 'info');
  };

  return (
    <InventoryContext.Provider
      value={{
        barangList,
        transaksiList,
        currentUser,
        switchUserRole,
        currentView,
        setCurrentView,
        notifications,
        unreadNotifCount,
        markNotifRead,
        searchQuery,
        setSearchQuery,
        addBarang,
        updateBarang,
        deleteBarang,
        recordTransaksi,
        resetData,
        isInputModalOpen,
        setIsInputModalOpen,
        defaultModalType,
        openInputModalWith,
        isAuthenticated,
        login,
        quickLogin,
        logout,
        toasts,
        showToast,
        removeToast,
      }}
    >
      {children}
    </InventoryContext.Provider>
  );
};

export const useInventory = () => {
  const context = useContext(InventoryContext);
  if (!context) {
    throw new Error('useInventory must be used within an InventoryProvider');
  }
  return context;
};
