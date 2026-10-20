import React, { useState, useEffect } from 'react';
import { X, Plus, Save, Boxes } from 'lucide-react';
import { useInventory } from '../../context/InventoryContext';
import type { Barang, KategoriBarang, SatuanBarang } from '../../types';

interface TambahBarangModalProps {
  isOpen: boolean;
  onClose: () => void;
  editItem?: Barang | null;
}

export const TambahBarangModal: React.FC<TambahBarangModalProps> = ({
  isOpen,
  onClose,
  editItem,
}) => {
  const { addBarang, updateBarang } = useInventory();

  const [nama, setNama] = useState('');
  const [merek, setMerek] = useState('');
  const [kategori, setKategori] = useState<KategoriBarang>('Mesin Cuci Commercial');
  const [subKategori, setSubKategori] = useState('');
  const [spesifikasi, setSpesifikasi] = useState('');
  const [dimensi, setDimensi] = useState('');
  const [pemasokUtama, setPemasokUtama] = useState('');
  const [asalPemasok, setAsalPemasok] = useState('');
  const [stokAktual, setStokAktual] = useState<number>(10);
  const [batasMin, setBatasMin] = useState<number>(3);
  const [satuan, setSatuan] = useState<SatuanBarang>('Unit');
  const [nilaiSatuan, setNilaiSatuan] = useState<number>(5000000);
  const [foto, setFoto] = useState<string>('washer');
  const [deskripsiLengkap, setDeskripsiLengkap] = useState('');

  useEffect(() => {
    if (editItem) {
      setNama(editItem.nama);
      setMerek(editItem.merek);
      setKategori(editItem.kategori);
      setSubKategori(editItem.subKategori || '');
      setSpesifikasi(editItem.spesifikasi);
      setDimensi(editItem.dimensi || '');
      setPemasokUtama(editItem.pemasokUtama);
      setAsalPemasok(editItem.asalPemasok || '');
      setStokAktual(editItem.stokAktual);
      setBatasMin(editItem.batasMin);
      setSatuan(editItem.satuan);
      setNilaiSatuan(editItem.nilaiSatuan);
      setFoto(editItem.foto);
      setDeskripsiLengkap(editItem.deskripsiLengkap || '');
    } else {
      setNama('');
      setMerek('');
      setKategori('Mesin Cuci Commercial');
      setSubKategori('Heavy Equipment');
      setSpesifikasi('');
      setDimensi('');
      setPemasokUtama('PT Indo Laundry Jaya');
      setAsalPemasok('Jakarta Barat (Lead 3 Hari)');
      setStokAktual(5);
      setBatasMin(2);
      setSatuan('Unit');
      setNilaiSatuan(25000000);
      setFoto('washer');
      setDeskripsiLengkap('');
    }
  }, [editItem, isOpen]);

  if (!isOpen) return null;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();

    let statusStok: 'Normal' | 'Menipis' | 'Kritis' = 'Normal';
    if (stokAktual <= batasMin / 2) {
      statusStok = 'Kritis';
    } else if (stokAktual <= batasMin) {
      statusStok = 'Menipis';
    }

    if (editItem) {
      updateBarang({
        ...editItem,
        nama,
        merek,
        kategori,
        subKategori,
        spesifikasi,
        dimensi,
        pemasokUtama,
        asalPemasok,
        stokAktual,
        batasMin,
        satuan,
        nilaiSatuan,
        statusStok,
        foto,
        deskripsiLengkap,
      });
    } else {
      addBarang({
        nama,
        merek,
        kategori,
        subKategori,
        spesifikasi,
        dimensi,
        pemasokUtama,
        asalPemasok,
        stokAktual,
        stokAwal: stokAktual,
        batasMin,
        satuan,
        statusStok,
        nilaiSatuan,
        foto,
        totalMasukBulanIni: 0,
        totalKeluarBulanIni: 0,
        deskripsiLengkap,
      });
    }

    onClose();
  };

  return (
    <div className="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 overflow-y-auto">
      <div className="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-100 my-8 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        {/* Header */}
        <div className="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
          <div className="flex items-center space-x-2.5">
            <div className="w-8 h-8 rounded-xl bg-[#181a1e] text-white flex items-center justify-center font-bold">
              <Boxes className="w-4 h-4" />
            </div>
            <div>
              <h3 className="font-extrabold text-slate-900 text-base">
                {editItem ? `Edit Data Barang [${editItem.id}]` : 'Tambah Barang Baru ke Katalog'}
              </h3>
              <p className="text-[11px] text-slate-500">
                Lengkapi spesifikasi teknis dan parameter inventaris
              </p>
            </div>
          </div>
          <button
            onClick={onClose}
            className="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/70"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        {/* Form Body */}
        <form onSubmit={handleSubmit} className="p-6 space-y-4 text-xs max-h-[75vh] overflow-y-auto">
          {/* Nama & Merek */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="font-bold text-slate-700 block mb-1">Nama Barang *</label>
              <input
                type="text"
                required
                value={nama}
                onChange={(e) => setNama(e.target.value)}
                placeholder="Contoh: Huebsch Front Load Washer 15kg"
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
              />
            </div>
            <div>
              <label className="font-bold text-slate-700 block mb-1">Merek / Seri *</label>
              <input
                type="text"
                required
                value={merek}
                onChange={(e) => setMerek(e.target.value)}
                placeholder="Contoh: Huebsch USA Commercial"
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500"
              />
            </div>
          </div>

          {/* Kategori & Sub-Kategori */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="font-bold text-slate-700 block mb-1">Kategori Barang *</label>
              <select
                value={kategori}
                onChange={(e) => {
                  const val = e.target.value as KategoriBarang;
                  setKategori(val);
                  if (val === 'Mesin Cuci Commercial' || val === 'Mesin Pengering Gas') setFoto('washer');
                  else if (val === 'Suku Cadang (Spareparts)') setFoto('valve');
                  else if (val === 'Chemical & Detergent') setFoto('chemical');
                  else if (val === 'Drive & Electrical') setFoto('inverter');
                }}
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none"
              >
                <option value="Mesin Cuci Commercial">Mesin Cuci Commercial</option>
                <option value="Mesin Pengering Gas">Mesin Pengering Gas</option>
                <option value="Suku Cadang (Spareparts)">Suku Cadang (Spareparts)</option>
                <option value="Chemical & Detergent">Chemical & Detergent</option>
                <option value="Aksesoris & Perlengkapan">Aksesoris & Perlengkapan</option>
                <option value="Drive & Electrical">Drive & Electrical</option>
              </select>
            </div>
            <div>
              <label className="font-bold text-slate-700 block mb-1">Sub Kategori / Klasifikasi</label>
              <input
                type="text"
                value={subKategori}
                onChange={(e) => setSubKategori(e.target.value)}
                placeholder="Contoh: Heavy Equipment / Fast Moving"
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none"
              />
            </div>
          </div>

          {/* Spesifikasi & Dimensi */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="font-bold text-slate-700 block mb-1">Spesifikasi Teknis *</label>
              <input
                type="text"
                required
                value={spesifikasi}
                onChange={(e) => setSpesifikasi(e.target.value)}
                placeholder="Contoh: 15.0 Kg • 950W/220V"
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none"
              />
            </div>
            <div>
              <label className="font-bold text-slate-700 block mb-1">Dimensi / Parameter Tambahan</label>
              <input
                type="text"
                value={dimensi}
                onChange={(e) => setDimensi(e.target.value)}
                placeholder="Contoh: 683×704×1027 mm"
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none"
              />
            </div>
          </div>

          {/* Pemasok Utama & Asal Pemasok */}
          <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label className="font-bold text-slate-700 block mb-1">Pemasok Utama *</label>
              <input
                type="text"
                required
                value={pemasokUtama}
                onChange={(e) => setPemasokUtama(e.target.value)}
                placeholder="Contoh: PT Indo Laundry Jaya"
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none"
              />
            </div>
            <div>
              <label className="font-bold text-slate-700 block mb-1">Lokasi Pemasok / Lead Time</label>
              <input
                type="text"
                value={asalPemasok}
                onChange={(e) => setAsalPemasok(e.target.value)}
                placeholder="Contoh: Jakarta Barat (Lead 3 Hari)"
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none"
              />
            </div>
          </div>

          {/* Stok, Batas Min, Satuan, Nilai */}
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div>
              <label className="font-bold text-slate-700 block mb-1">Stok Fisik *</label>
              <input
                type="number"
                min="0"
                required
                value={stokAktual}
                onChange={(e) => setStokAktual(parseInt(e.target.value) || 0)}
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 font-bold rounded-xl border border-slate-300 focus:outline-none"
              />
            </div>

            <div>
              <label className="font-bold text-slate-700 block mb-1">Batas Min *</label>
              <input
                type="number"
                min="1"
                required
                value={batasMin}
                onChange={(e) => setBatasMin(parseInt(e.target.value) || 1)}
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 font-bold rounded-xl border border-slate-300 focus:outline-none"
              />
            </div>

            <div>
              <label className="font-bold text-slate-700 block mb-1">Satuan *</label>
              <select
                value={satuan}
                onChange={(e) => setSatuan(e.target.value as SatuanBarang)}
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 font-medium rounded-xl border border-slate-300 focus:outline-none"
              >
                <option value="Unit">Unit</option>
                <option value="Pcs">Pcs</option>
                <option value="Roll">Roll</option>
                <option value="Jerigen">Jerigen</option>
                <option value="Pail">Pail</option>
                <option value="Set">Set</option>
              </select>
            </div>

            <div>
              <label className="font-bold text-slate-700 block mb-1">Ikon Tipe</label>
              <select
                value={foto}
                onChange={(e) => setFoto(e.target.value)}
                className="w-full px-3 py-2 bg-slate-50 text-slate-800 font-medium rounded-xl border border-slate-300 focus:outline-none"
              >
                <option value="washer">Washer (Mesin Cuci)</option>
                <option value="dryer">Dryer (Pengering)</option>
                <option value="valve">Valve (Katup)</option>
                <option value="pump">Pump (Pompa)</option>
                <option value="chemical">Chemical (Deterjen)</option>
                <option value="hose">Hose (Selang)</option>
                <option value="inverter">Inverter / PCB</option>
                <option value="belt">Belt / Bearing</option>
              </select>
            </div>
          </div>

          <div>
            <label className="font-bold text-slate-700 block mb-1">Nilai Satuan / Harga Beli (Rp) *</label>
            <input
              type="number"
              min="0"
              step="50000"
              required
              value={nilaiSatuan}
              onChange={(e) => setNilaiSatuan(parseInt(e.target.value) || 0)}
              className="w-full px-3 py-2 bg-slate-50 text-slate-800 font-mono font-bold rounded-xl border border-slate-300 focus:outline-none"
            />
          </div>

          <div>
            <label className="font-bold text-slate-700 block mb-1">Deskripsi Tambahan</label>
            <textarea
              rows={2}
              value={deskripsiLengkap}
              onChange={(e) => setDeskripsiLengkap(e.target.value)}
              placeholder="Keterangan garansi, kesesuaian unit, atau catatan servis..."
              className="w-full px-3 py-2 bg-slate-50 text-slate-800 rounded-xl border border-slate-300 focus:outline-none"
            ></textarea>
          </div>

          {/* Submit */}
          <div className="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2.5">
            <button
              type="button"
              onClick={onClose}
              className="px-4 py-2 border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-xl font-bold transition-colors"
            >
              Batal
            </button>
            <button
              type="submit"
              className="px-5 py-2 bg-[#181a1e] hover:bg-slate-800 text-white rounded-xl font-bold shadow-md transition-colors flex items-center space-x-1.5"
            >
              {editItem ? <Save className="w-4 h-4" /> : <Plus className="w-4 h-4" />}
              <span>{editItem ? 'Simpan Perubahan' : 'Tambahkan ke Katalog'}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  );
};
