<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\RiwayatStok;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BarangExport;
use Barryvdh\DomPDF\Facade\Pdf;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');
        $status = $request->input('status');

        $query = Barang::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%")
                  ->orWhere('spesifikasi', 'like', "%{$search}%");
            });
        }

        if ($kategori && $kategori !== 'all') {
            $query->where('kategori', $kategori);
        }

        $allBarang = $query->orderBy('kode_barang', 'asc')->get();

        // Filter by dynamic status if requested
        if ($status && $status !== 'all') {
            $allBarang = $allBarang->filter(function ($b) use ($status) {
                return $b->status_stok === $status;
            });
        }

        // Summary Stats
        $totalItems = Barang::count();
        $totalStock = Barang::sum('stok');
        $allList = Barang::all();
        $criticalCount = $allList->filter(fn($b) => $b->status_stok === 'Kritis')->count();
        $warningCount = $allList->filter(fn($b) => $b->status_stok === 'Menipis')->count();

        // Unique categories for filter dropdown
        $categories = Barang::select('kategori')->distinct()->pluck('kategori');

        return view('barang.index', compact(
            'allBarang',
            'search',
            'kategori',
            'status',
            'totalItems',
            'totalStock',
            'criticalCount',
            'warningCount',
            'categories'
        ));
    }

    public function create()
    {
        // Auto-generate kode_barang: BRG-001, BRG-002, etc.
        $lastBarang = Barang::orderBy('id', 'desc')->first();
        $nextNum = $lastBarang ? ($lastBarang->id + 1) : 1;
        $suggestedCode = 'BRG-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        // Ensure uniqueness
        while (Barang::where('kode_barang', $suggestedCode)->exists()) {
            $nextNum++;
            $suggestedCode = 'BRG-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);
        }

        $categories = Barang::select('kategori')->distinct()->pluck('kategori');

        return view('barang.create', compact('suggestedCode', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barang,kode_barang|max:20',
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'spesifikasi' => 'nullable|string',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'batas_minimum' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $barang = Barang::create([
                'kode_barang' => strtoupper(trim($request->kode_barang)),
                'nama_barang' => trim($request->nama_barang),
                'kategori' => trim($request->kategori),
                'spesifikasi' => $request->spesifikasi,
                'satuan' => trim($request->satuan),
                'harga' => $request->harga,
                'stok' => $request->stok,
                'batas_minimum' => $request->batas_minimum,
            ]);

            // Jika stok awal > 0, catat sebagai mutasi masuk awal
            if ($barang->stok > 0) {
                RiwayatStok::create([
                    'kode_riwayat' => 'LOG-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                    'kode_barang' => $barang->kode_barang,
                    'kode_user' => Auth::id() ?? 1,
                    'jenis_transaksi' => 'Masuk',
                    'jumlah' => $barang->stok,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $barang->stok,
                    'tanggal' => now(),
                    'keterangan' => 'Pencatatan saldo awal barang baru',
                ]);
            }

            LogAktivitas::catat(
                'Data Barang',
                'Tambah',
                'Menambahkan master barang baru [' . $barang->kode_barang . '] ' . $barang->nama_barang . ' dengan stok awal ' . $barang->stok . ' ' . $barang->satuan . '.'
            );
        });

        return redirect()->route('barang.index')
            ->with('success', 'Master Barang berhasil didaftarkan ke sistem inventaris.');
    }

    public function show($id)
    {
        $barang = Barang::where('kode_barang', $id)->orWhere('id', $id)->firstOrFail();
        $riwayat = RiwayatStok::where('kode_barang', $barang->kode_barang)
            ->with('user')
            ->orderBy('tanggal', 'desc')
            ->take(15)
            ->get();

        return view('barang.show', compact('barang', 'riwayat'));
    }

    public function edit($id)
    {
        $barang = Barang::where('kode_barang', $id)->orWhere('id', $id)->firstOrFail();
        $categories = Barang::select('kategori')->distinct()->pluck('kategori');

        return view('barang.edit', compact('barang', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::where('kode_barang', $id)->orWhere('id', $id)->firstOrFail();

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'spesifikasi' => 'nullable|string',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'batas_minimum' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $barang) {
            $oldStok = $barang->stok;
            $newStok = (int) $request->stok;

            $barang->update([
                'nama_barang' => trim($request->nama_barang),
                'kategori' => trim($request->kategori),
                'spesifikasi' => $request->spesifikasi,
                'satuan' => trim($request->satuan),
                'harga' => $request->harga,
                'stok' => $newStok,
                'batas_minimum' => $request->batas_minimum,
            ]);

            // Catat perubahan stok langsung sebagai 'Penyesuaian' jika ada selisih
            if ($oldStok !== $newStok) {
                $selisih = abs($newStok - $oldStok);
                RiwayatStok::create([
                    'kode_riwayat' => 'ADJ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                    'kode_barang' => $barang->kode_barang,
                    'kode_user' => Auth::id() ?? 1,
                    'jenis_transaksi' => 'Penyesuaian',
                    'jumlah' => $selisih,
                    'stok_sebelum' => $oldStok,
                    'stok_sesudah' => $newStok,
                    'tanggal' => now(),
                    'keterangan' => 'Penyesuaian stok manual melalui form edit master barang',
                ]);
            }

            LogAktivitas::catat(
                'Data Barang',
                'Edit',
                'Mengubah master barang [' . $barang->kode_barang . '] ' . $barang->nama_barang . ' (Stok: ' . $oldStok . ' -> ' . $newStok . ').'
            );
        });

        return redirect()->route('barang.index')
            ->with('success', 'Data barang [' . $barang->kode_barang . '] berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = Barang::where('kode_barang', $id)->orWhere('id', $id)->firstOrFail();

        // Validasi integritas relasi: periksa apakah ada transaksi
        if ($barang->stokMasuk()->exists() || $barang->detailStokKeluar()->exists()) {
            return back()->with('error', 'Gagal menghapus: Barang [' . $barang->kode_barang . '] memiliki riwayat transaksi masuk/keluar aktif.');
        }

        $namaBarang = $barang->nama_barang;
        $kodeBarang = $barang->kode_barang;

        // Hapus log riwayat terkait jika ada
        RiwayatStok::where('kode_barang', $barang->kode_barang)->delete();
        $barang->delete();

        LogAktivitas::catat(
            'Data Barang',
            'Hapus',
            'Menghapus master barang [' . $kodeBarang . '] ' . $namaBarang . '.'
        );

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus dari basis data.');
    }

    public function exportExcel(Request $request)
    {
        $kategori = $request->input('kategori');
        $status = $request->input('status');
        $filename = 'Master_Barang_CV_Xentra_' . date('Ymd_His') . '.xlsx';

        return Excel::download(new BarangExport($kategori, $status), $filename);
    }

    public function exportPdf(Request $request)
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

        $pdf = Pdf::loadView('barang.pdf', [
            'barang' => $barang,
            'tanggal' => date('d F Y'),
            'kategori' => $kategori ?? 'Semua',
            'status' => $status ?? 'Semua',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Katalog_Master_Barang_CV_Xentra_' . date('Ymd') . '.pdf');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_import' => 'required|file|mimes:csv,txt,xlsx,xls',
        ]);

        $file = $request->file('file_import');
        $path = $file->getRealPath();

        // Sederhana dan reliabel: membaca baris CSV
        $imported = 0;
        if (($handle = fopen($path, 'r')) !== false) {
            $header = fgetcsv($handle, 1000, ',');
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                if (count($data) >= 7) {
                    $kode = trim($data[0]);
                    $nama = trim($data[1]);
                    $kat = trim($data[2]);
                    $satuan = trim($data[3]);
                    $harga = (float) trim($data[4]);
                    $stok = (int) trim($data[5]);
                    $min = (int) trim($data[6]);

                    Barang::updateOrCreate(
                        ['kode_barang' => $kode],
                        [
                            'nama_barang' => $nama,
                            'kategori' => $kat,
                            'satuan' => $satuan,
                            'harga' => $harga,
                            'stok' => $stok,
                            'batas_minimum' => $min,
                        ]
                    );
                    $imported++;
                }
            }
            fclose($handle);
        }

        LogAktivitas::catat(
            'Data Barang',
            'Import',
            "Mengimpor/memperbarui {$imported} data barang melalui file Excel/CSV."
        );

        return redirect()->route('barang.index')
            ->with('success', "Berhasil mengimpor/memperbarui {$imported} data barang.");
    }
}
