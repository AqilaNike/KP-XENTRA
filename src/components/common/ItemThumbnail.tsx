import React from 'react';
import { Disc, Wind, Cpu, Wrench, Droplets, Cable, Cog } from 'lucide-react';

interface ItemThumbnailProps {
  type: string;
  className?: string;
}

export const ItemThumbnail: React.FC<ItemThumbnailProps> = ({ type, className = 'w-10 h-10' }) => {
  switch (type.toLowerCase()) {
    case 'washer':
      return (
        <div className={`${className} rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-700 shadow-sm relative overflow-hidden group`}>
          <div className="w-7 h-7 rounded-full border-2 border-slate-400 flex items-center justify-center bg-white shadow-inner">
            <Disc className="w-4 h-4 text-blue-500 animate-spin-slow" />
          </div>
        </div>
      );
    case 'dryer':
      return (
        <div className={`${className} rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-700 shadow-sm relative overflow-hidden`}>
          <div className="w-7 h-7 rounded-full border-2 border-amber-400/80 flex items-center justify-center bg-white shadow-inner">
            <Wind className="w-4 h-4 text-amber-500" />
          </div>
        </div>
      );
    case 'valve':
      return (
        <div className={`${className} rounded-lg bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-700 shadow-sm`}>
          <Wrench className="w-5 h-5 text-amber-600" />
        </div>
      );
    case 'pump':
      return (
        <div className={`${className} rounded-lg bg-blue-50 border border-blue-200 flex items-center justify-center text-blue-700 shadow-sm`}>
          <Cog className="w-5 h-5 text-blue-600" />
        </div>
      );
    case 'chemical':
      return (
        <div className={`${className} rounded-lg bg-cyan-50 border border-cyan-200 flex items-center justify-center text-cyan-700 shadow-sm`}>
          <Droplets className="w-5 h-5 text-cyan-600" />
        </div>
      );
    case 'hose':
      return (
        <div className={`${className} rounded-lg bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-700 shadow-sm`}>
          <Cable className="w-5 h-5 text-emerald-600" />
        </div>
      );
    case 'inverter':
    case 'motor':
      return (
        <div className={`${className} rounded-lg bg-purple-50 border border-purple-200 flex items-center justify-center text-purple-700 shadow-sm`}>
          <Cpu className="w-5 h-5 text-purple-600" />
        </div>
      );
    case 'belt':
    case 'bearing':
    default:
      return (
        <div className={`${className} rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600 shadow-sm`}>
          <Cog className="w-5 h-5 text-slate-500" />
        </div>
      );
  }
};
