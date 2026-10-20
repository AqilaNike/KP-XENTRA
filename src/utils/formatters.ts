export const formatRupiah = (amount: number): string => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0,
  }).format(amount);
};

export const formatNumber = (num: number): string => {
  return new Intl.NumberFormat('id-ID').format(num);
};

export const getStatusBadgeColor = (status: 'Normal' | 'Menipis' | 'Kritis') => {
  switch (status) {
    case 'Normal':
      return 'bg-emerald-50 text-emerald-700 border-emerald-200';
    case 'Menipis':
      return 'bg-amber-50 text-amber-700 border-amber-200';
    case 'Kritis':
      return 'bg-red-50 text-red-700 border-red-200';
    default:
      return 'bg-slate-100 text-slate-700 border-slate-200';
  }
};
