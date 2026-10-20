import React, { useState, useEffect } from 'react';
import { InventoryProvider, useInventory } from './context/InventoryContext';
import { Sidebar } from './components/layout/Sidebar';
import { Header } from './components/layout/Header';
import { ToastContainer } from './components/layout/ToastContainer';
import { DashboardView } from './components/dashboard/DashboardView';
import { DataBarangView } from './components/data-barang/DataBarangView';
import { StokMasukView } from './components/stok-masuk/StokMasukView';
import { StokKeluarView } from './components/stok-keluar/StokKeluarView';
import { RiwayatStokView } from './components/riwayat/RiwayatStokView';
import { LaporanView } from './components/laporan/LaporanView';
import { PemantauanOwnerView } from './components/owner/PemantauanOwnerView';
import { PengaturanView } from './components/pengaturan/PengaturanView';
import { InputTransaksiModal } from './components/modals/InputTransaksiModal';
import { TambahBarangModal } from './components/modals/TambahBarangModal';
import { DetailBarangModal } from './components/modals/DetailBarangModal';
import { LogoutModal } from './components/modals/LogoutModal';
import type { Barang } from './types';

const MainLayout: React.FC = () => {
  const { currentView, setCurrentView, currentUser, showToast } = useInventory();

  // Guard role-based navigation access:
  // - Owner can ONLY access 'owner' and 'laporan'
  // - Admin Operasional CANNOT access 'owner' (Pemantauan Owner)
  useEffect(() => {
    if (currentUser.role === 'Owner') {
      if (currentView !== 'owner' && currentView !== 'laporan') {
        setCurrentView('owner');
      }
    } else if (currentUser.role === 'Admin Operasional') {
      if (currentView === 'owner') {
        setCurrentView('dashboard');
      }
    }
  }, [currentUser.role, currentView, setCurrentView]);

  // Modals state
  const [isAddModalOpen, setIsAddModalOpen] = useState(false);
  const [editItem, setEditItem] = useState<Barang | null>(null);
  const [viewItem, setViewItem] = useState<Barang | null>(null);
  const [isLogoutModalOpen, setIsLogoutModalOpen] = useState(false);

  const handleAddClick = () => {
    setEditItem(null);
    setIsAddModalOpen(true);
  };

  const handleEditClick = (item: Barang) => {
    setEditItem(item);
    setIsAddModalOpen(true);
  };

  const handleViewClick = (item: Barang) => {
    setViewItem(item);
  };

  const handleLogoutConfirm = () => {
    setIsLogoutModalOpen(false);
    showToast('Anda telah keluar dari sesi operasional. Selamat beristirahat!', 'info');
  };

  const renderCurrentView = () => {
    switch (currentView) {
      case 'dashboard':
        return <DashboardView />;
      case 'data-barang':
        return (
          <DataBarangView
            onAddClick={handleAddClick}
            onEditClick={handleEditClick}
            onViewClick={handleViewClick}
          />
        );
      case 'stok-masuk':
        return <StokMasukView />;
      case 'stok-keluar':
        return <StokKeluarView />;
      case 'riwayat':
        return <RiwayatStokView />;
      case 'laporan':
        return <LaporanView />;
      case 'owner':
        return <PemantauanOwnerView />;
      case 'pengaturan':
        return <PengaturanView />;
      default:
        return <DashboardView />;
    }
  };

  return (
    <div className="flex h-screen bg-[#f8fafc] overflow-hidden">
      {/* Sidebar Navigation */}
      <Sidebar onLogoutClick={() => setIsLogoutModalOpen(true)} />

      {/* Main Content Area */}
      <div className="flex-1 flex flex-col min-w-0 overflow-hidden">
        {/* Top Header */}
        <Header />

        {/* Dynamic Content Views */}
        <main className="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
          <div className="max-w-7xl mx-auto">{renderCurrentView()}</div>
        </main>
      </div>

      {/* Modals */}
      <InputTransaksiModal />
      <TambahBarangModal
        isOpen={isAddModalOpen}
        onClose={() => setIsAddModalOpen(false)}
        editItem={editItem}
      />
      <DetailBarangModal item={viewItem} onClose={() => setViewItem(null)} />
      <LogoutModal
        isOpen={isLogoutModalOpen}
        onClose={() => setIsLogoutModalOpen(false)}
        onConfirm={handleLogoutConfirm}
      />

      {/* Global Toast Container */}
      <ToastContainer />
    </div>
  );
};

export default function App() {
  return (
    <InventoryProvider>
      <MainLayout />
    </InventoryProvider>
  );
}
