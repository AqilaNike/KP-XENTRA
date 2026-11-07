<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LaporanPersediaanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithColumnFormatting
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

        $items = $query->orderBy('kode_barang', 'asc')->get();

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
            (int) $b->stok,
            (int) $b->batas_minimum,
            $b->status_stok,
            (float) $b->harga,
            (float) $b->estimasi_nilai,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => '#,##0',
            'G' => '#,##0',
            'I' => '#,##0',
            'J' => '#,##0',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $highestRow = $sheet->getHighestRow();
        $highestCol = 'J';

        // Header Row Style
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFDC2626'], // Merah CV Xentra
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        if ($highestRow > 1) {
            // Style All Data Rows
            for ($row = 2; $row <= $highestRow; $row++) {
                $sheet->getRowDimension($row)->setRowHeight(20);
            }

            // Alignments
            $sheet->getStyle("A2:A{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B2:B{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E2:E{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F2:F{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G2:G{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("H2:H{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("I2:I{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("J2:J{$highestRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            // Vertical Center for All Data Cells
            $sheet->getStyle("A2:{$highestCol}{$highestRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

            // Thin Borders
            $sheet->getStyle("A1:{$highestCol}{$highestRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FFD1D5DB'],
                    ],
                ],
            ]);
        }

        return [];
    }
}
