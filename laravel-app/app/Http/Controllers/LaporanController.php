<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\RiwayatStok;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPersediaanExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function persediaan(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');
        $status = $request->input('status');

        $query = Barang::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($kategori && $kategori !== 'all') {
            $query->where('kategori', $kategori);
        }

        $allBarang = $query->orderBy('kode_barang', 'asc')->get();

        if ($status && $status !== 'all') {
            $allBarang = $allBarang->filter(fn($b) => $b->status_stok === $status);
        }

        // Summary Calculations
        $totalValuasi = $allBarang->sum(fn($b) => $b->stok * $b->harga);
        $totalUnit = $allBarang->sum('stok');
        $totalItems = $allBarang->count();
        $criticalCount = $allBarang->filter(fn($b) => $b->status_stok === 'Kritis')->count();
        $warningCount = $allBarang->filter(fn($b) => $b->status_stok === 'Menipis')->count();

        $categories = Barang::select('kategori')->distinct()->pluck('kategori');

        $isOwner = Auth::user()->role === 'Owner';

        return view('laporan.persediaan', compact(
            'allBarang',
            'search',
            'kategori',
            'status',
            'totalValuasi',
            'totalUnit',
            'totalItems',
            'criticalCount',
            'warningCount',
            'categories',
            'isOwner'
        ));
    }

    public function cetakPdf(Request $request)
    {
        $kategori = $request->input('kategori');
        $status = $request->input('status');

        $query = Barang::query();
        if ($kategori && $kategori !== 'all') {
            $query->where('kategori', $kategori);
        }
        $barang = $query->orderBy('kode_barang', 'asc')->get();

        if ($status && $status !== 'all') {
            $barang = $barang->filter(fn($b) => $b->status_stok === $status);
        }

        $totalValuasi = $barang->sum(fn($b) => $b->stok * $b->harga);
        $totalUnit = $barang->sum('stok');

        $pdf = Pdf::loadView('laporan.pdf_persediaan', [
            'barang' => $barang,
            'tanggal' => date('d F Y'),
            'kategori' => $kategori ?? 'Semua',
            'status' => $status ?? 'Semua',
            'totalValuasi' => $totalValuasi,
            'totalUnit' => $totalUnit,
            'dicetakOleh' => Auth::user()?->name ?? 'Admin Operasional',
            'rolePencetak' => Auth::user()?->role ?? 'Admin',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Persediaan_CV_Xentra_' . date('Ymd_His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $kategori = $request->input('kategori');
        $status = $request->input('status');

        $filename = 'Laporan_Persediaan_CV_Xentra_' . date('Ymd_His') . '.xlsx';
        return Excel::download(new LaporanPersediaanExport($kategori, $status), $filename);
    }

    public function laporanTransaksiOwner(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $jenis = $request->input('jenis', 'all');

        $query = RiwayatStok::with(['barang', 'user'])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc');

        if ($jenis && $jenis !== 'all') {
            $query->where('jenis_transaksi', $jenis);
        }

        if ($startDate) {
            $query->whereDate('tanggal', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('tanggal', '<=', $endDate);
        }

        $transaksi = $query->paginate(20)->withQueryString();

        $totalMasuk = RiwayatStok::where('jenis_transaksi', 'Masuk')->sum('jumlah');
        $totalKeluar = RiwayatStok::where('jenis_transaksi', 'Keluar')->sum('jumlah');

        return view('owner.laporan', compact(
            'transaksi',
            'startDate',
            'endDate',
            'jenis',
            'totalMasuk',
            'totalKeluar'
        ));
    }
}
