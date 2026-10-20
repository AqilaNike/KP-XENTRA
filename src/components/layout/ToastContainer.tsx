import React from 'react';
import { CheckCircle2, AlertCircle, Info, X } from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';

export const ToastContainer: React.FC = () => {
  const { toasts, removeToast } = useInventory();

  if (toasts.length === 0) return null;

  return (
    <div className="fixed bottom-5 right-5 z-50 flex flex-col space-y-2 max-w-sm pointer-events-none">
      {toasts.map((toast) => {
        let Icon = CheckCircle2;
        let colorClass = 'bg-emerald-600 text-white';

        if (toast.type === 'error') {
          Icon = AlertCircle;
          colorClass = 'bg-red-600 text-white';
        } else if (toast.type === 'info') {
          Icon = Info;
          colorClass = 'bg-slate-900 text-white';
        }

        return (
          <div
            key={toast.id}
            className={`pointer-events-auto flex items-center justify-between p-3.5 rounded-xl shadow-xl transition-all transform translate-y-0 duration-200 ${colorClass}`}
          >
            <div className="flex items-center space-x-2.5 pr-2">
              <Icon className="w-5 h-5 flex-shrink-0" />
              <p className="text-xs font-semibold leading-snug">{toast.message}</p>
            </div>
            <button
              onClick={() => removeToast(toast.id)}
              className="text-white/80 hover:text-white p-1 rounded-lg"
            >
              <X className="w-4 h-4" />
            </button>
          </div>
        );
      })}
    </div>
  );
};
