<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BarangExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $category;
    protected $status;

    public function __construct($category = null, $status = null)
    {
        $this->category = $category;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Barang::query();

        if ($this->category && $this->category !== 'all') {
            $query->where('kategori', $this->category);
        }

        $items = $query->get();

        if ($this->status && $this->status !== 'all') {
            $items = $items->filter(function ($b) {
                return $b->status_stok === $this->status;
            });
        }

        return $items;
    }

    public function headings(): array
    {
        return [
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Spesifikasi',
            'Satuan',
            'Harga Satuan (Rp)',
            'Stok Fisik',
            'Batas Minimum',
            'Status Stok',
            'Estimasi Nilai Persediaan (Rp)',
        ];
    }

    /**
     * @param Barang $barang
     */
    public function map($barang): array
    {
        return [
            $barang->kode_barang,
            $barang->nama_barang,
            $barang->kategori,
            $barang->spesifikasi ?? '-',
            $barang->satuan,
            $barang->harga,
            $barang->stok,
            $barang->batas_minimum,
            $barang->status_stok,
            $barang->estimasi_nilai,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1E3A8A'], // Navy Blue
                ],
            ],
        ];
    }
}
