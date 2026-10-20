import React from 'react';
import { LogOut } from 'lucide-react';

interface LogoutModalProps {
  isOpen: boolean;
  onClose: () => void;
  onConfirm: () => void;
}

export const LogoutModal: React.FC<LogoutModalProps> = ({ isOpen, onClose, onConfirm }) => {
  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
      <div className="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 text-center animate-in fade-in zoom-in-95 duration-150">
        <div className="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4">
          <LogOut className="w-6 h-6" />
        </div>
        <h3 className="text-base font-extrabold text-slate-900">Keluar dari Sistem?</h3>
        <p className="text-xs text-slate-500 mt-2 leading-relaxed">
          Sesi aktif Anda pada shift operasional Palembang akan ditutup. Seluruh data transaksi tetap tersimpan dengan aman di database lokal.
        </p>

        <div className="mt-6 flex items-center justify-center space-x-2.5">
          <button
            onClick={onClose}
            className="flex-1 py-2.5 border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-xl text-xs font-bold transition-colors"
          >
            Tetap di Sistem
          </button>
          <button
            onClick={onConfirm}
            className="flex-1 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold shadow-md shadow-red-600/30 transition-colors"
          >
            Keluar Sekarang
          </button>
        </div>
      </div>
    </div>
  );
};
