<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\RiwayatStok;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPersediaanExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');
        $bulan = $request->input('bulan', 'November 2026');
        $sort = $request->input('sort', 'desc');

        $query = RiwayatStok::with(['barang', 'user'])
            ->where('jenis_transaksi', 'Keluar');

        $monthMap = [
            'November 2026' => ['year' => 2026, 'month' => 11],
            'Mei 2026' => ['year' => 2026, 'month' => 5],
            'April 2026' => ['year' => 2026, 'month' => 4],
            'Maret 2026' => ['year' => 2026, 'month' => 3],
            'Februari 2026' => ['year' => 2026, 'month' => 2],
            'Januari 2026' => ['year' => 2026, 'month' => 1],
            'Oktober 2026' => ['year' => 2026, 'month' => 10],
        ];

        $exportStartDate = null;
        $exportEndDate = null;
        if (isset($monthMap[$bulan])) {
            $period = Carbon::createFromDate($monthMap[$bulan]['year'], $monthMap[$bulan]['month'], 1);
            $exportStartDate = $period->copy()->startOfMonth()->toDateString();
            $exportEndDate = $period->copy()->endOfMonth()->toDateString();
        }

        if ($bulan && $bulan !== 'all' && isset($monthMap[$bulan])) {
            $query->whereYear('tanggal', $monthMap[$bulan]['year'])
                  ->whereMonth('tanggal', $monthMap[$bulan]['month']);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_riwayat', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%")
                  ->orWhereHas('barang', function ($b) use ($search) {
                      $b->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('spesifikasi', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%");
                  });
            });
        }

        if ($kategori && $kategori !== 'all') {
            $query->whereHas('barang', function ($b) use ($kategori) {
                $b->where('kategori', $kategori);
            });
        }

        if ($sort === 'asc') {
            $query->orderBy('tanggal', 'asc')->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('tanggal', 'desc')->orderBy('created_at', 'desc');
        }

        $pengeluaranList = $query->paginate(20)->withQueryString();

        $totalKeluar = $query->sum('jumlah');
        $totalTransaksi = $pengeluaranList->total();

        $categories = Barang::select('kategori')->distinct()->pluck('kategori');

        return view('laporan.index', compact(
            'pengeluaranList',
            'search',
            'kategori',
            'bulan',
            'sort',
            'totalKeluar',
            'totalTransaksi',
            'categories',
            'exportStartDate',
            'exportEndDate'
        ));
    }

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
