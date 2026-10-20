<?php

namespace App\Exports;

use App\Models\RiwayatStok;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RiwayatExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $jenis;
    protected $startDate;
    protected $endDate;

    public function __construct($jenis = null, $startDate = null, $endDate = null)
    {
        $this->jenis = $jenis;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = RiwayatStok::with(['barang', 'user'])->orderBy('tanggal', 'desc');

        if ($this->jenis && $this->jenis !== 'all') {
            $query->where('jenis_transaksi', $this->jenis);
        }

        if ($this->startDate) {
            $query->whereDate('tanggal', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('tanggal', '<=', $this->endDate);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No. Log Mutasi',
            'Waktu Transaksi',
            'Kode Barang',
            'Nama Barang',
            'Tipe Mutasi',
            'Jumlah',
            'Stok Sebelum',
            'Stok Sesudah',
            'Operator / User',
            'Keterangan / Referensi',
        ];
    }

    /**
     * @param RiwayatStok $row
     */
    public function map($row): array
    {
        return [
            $row->kode_riwayat,
            $row->tanggal ? $row->tanggal->format('d/m/Y H:i') : '-',
            $row->kode_barang,
            $row->barang ? $row->barang->nama_barang : '-',
            $row->jenis_transaksi,
            $row->jumlah,
            $row->stok_sebelum,
            $row->stok_sesudah,
            $row->user ? $row->user->name : 'Sistem',
            $row->keterangan ?? '-',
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
