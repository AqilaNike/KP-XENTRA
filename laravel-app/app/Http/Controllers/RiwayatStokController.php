<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RiwayatStok;
use App\Models\Barang;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RiwayatExport;
use Barryvdh\DomPDF\Facade\Pdf;

class RiwayatStokController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jenis = $request->input('jenis');
        $barangFilter = $request->input('kode_barang');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = RiwayatStok::with(['barang', 'user'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_riwayat', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhereHas('barang', fn($b) => $b->where('nama_barang', 'like', "%{$search}%")->orWhere('kode_barang', 'like', "%{$search}%"));
            });
        }

        if ($jenis && $jenis !== 'all') {
            $query->where('jenis_transaksi', $jenis);
        }

        if ($barangFilter && $barangFilter !== 'all') {
            $query->where('kode_barang', $barangFilter);
        }

        if ($startDate) {
            $query->whereDate('tanggal', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('tanggal', '<=', $endDate);
        }

        $logs = $query->paginate(20)->withQueryString();

        // Summary Counters
        $totalMutasi = RiwayatStok::count();
        $totalMasukCount = RiwayatStok::where('jenis_transaksi', 'Masuk')->count();
        $totalKeluarCount = RiwayatStok::where('jenis_transaksi', 'Keluar')->count();
        $totalPenyesuaianCount = RiwayatStok::where('jenis_transaksi', 'Penyesuaian')->count();

        $barangList = Barang::orderBy('nama_barang', 'asc')->get();

        return view('riwayat.index', compact(
            'logs',
            'search',
            'jenis',
            'barangFilter',
            'startDate',
            'endDate',
            'totalMutasi',
            'totalMasukCount',
            'totalKeluarCount',
            'totalPenyesuaianCount',
            'barangList'
        ));
    }

    public function exportExcel(Request $request)
    {
        $jenis = $request->input('jenis');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $filename = 'Audit_Trail_Log_Mutasi_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new RiwayatExport($jenis, $startDate, $endDate), $filename);
    }

    public function exportPdf(Request $request)
    {
        $jenis = $request->input('jenis');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = RiwayatStok::with(['barang', 'user'])->orderBy('tanggal', 'desc');

        if ($jenis && $jenis !== 'all') {
            $query->where('jenis_transaksi', $jenis);
        }
        if ($startDate) {
            $query->whereDate('tanggal', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('tanggal', '<=', $endDate);
        }

        $logs = $query->take(200)->get();

        $pdf = Pdf::loadView('riwayat.pdf', [
            'logs' => $logs,
            'tanggal' => date('d F Y'),
            'filterJenis' => $jenis ?? 'Semua',
            'startDate' => $startDate,
            'endDate' => $endDate,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Audit_Trail_Mutasi_Stok_' . date('Ymd') . '.pdf');
    }
}
