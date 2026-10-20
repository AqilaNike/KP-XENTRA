<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'spesifikasi',
        'satuan',
        'harga',
        'stok',
        'batas_minimum',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
        'batas_minimum' => 'integer',
    ];

    protected $appends = ['status_stok', 'status_badge', 'estimasi_nilai'];

    /**
     * Hitung status stok secara dinamis berdasarkan batas_minimum:
     * - Aman: Stok > Batas Minimum
     * - Menipis: Stok <= Batas Minimum DAN Stok > (50% x Batas Minimum)
     * - Kritis: Stok <= (50% x Batas Minimum) atau Stok == 0
     */
    public function getStatusStokAttribute(): string
    {
        $batas = $this->batas_minimum;
        $stok = $this->stok;

        if ($stok <= 0 || $stok <= ($batas * 0.5)) {
            return 'Kritis';
        } elseif ($stok <= $batas) {
            return 'Menipis';
        }

        return 'Aman';
    }

    public function getStatusBadgeAttribute(): array
    {
        $status = $this->status_stok;

        return match ($status) {
            'Kritis' => [
                'label' => 'Kritis',
                'class' => 'bg-red-100 text-red-700 border-red-200',
                'dot' => 'bg-red-500',
            ],
            'Menipis' => [
                'label' => 'Menipis',
                'class' => 'bg-amber-100 text-amber-700 border-amber-200',
                'dot' => 'bg-amber-500',
            ],
            default => [
                'label' => 'Aman',
                'class' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                'dot' => 'bg-emerald-500',
            ],
        };
    }

    /**
     * Estimasi Nilai Persediaan = Stok Akhir x Harga Satuan Barang
     */
    public function getEstimasiNilaiAttribute(): float
    {
        return (float) ($this->stok * $this->harga);
    }

    public function stokMasuk()
    {
        return $this->hasMany(StokMasuk::class, 'kode_barang', 'kode_barang');
    }

    public function detailStokKeluar()
    {
        return $this->hasMany(DetailStokKeluar::class, 'kode_barang', 'kode_barang');
    }

    public function riwayatStok()
    {
        return $this->hasMany(RiwayatStok::class, 'kode_barang', 'kode_barang');
    }
}
