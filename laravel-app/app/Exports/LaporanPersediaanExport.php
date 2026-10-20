<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPersediaanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
            'No',
            'Kode Barang',
            'Nama Barang & Komponen',
            'Kategori',
            'Satuan',
            'Stok Fisik',
            'Batas Min.',
            'Status Stok',
            'Harga Satuan (Rp)',
            'Total Nilai Aset (Rp)',
        ];
    }

    private $rowNumber = 0;

    /**
     * @param Barang $b
     */
    public function map($b): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $b->kode_barang,
            $b->nama_barang,
            $b->kategori,
            $b->satuan,
            $b->stok,
            $b->batas_minimum,
            $b->status_stok,
            $b->harga,
            $b->estimasi_nilai,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1E3A8A'],
                ],
            ],
        ];
    }
}
