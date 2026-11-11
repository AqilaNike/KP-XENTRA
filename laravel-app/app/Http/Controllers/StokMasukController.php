<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokMasuk;
use App\Models\Barang;
use App\Models\Pemasok;
use App\Models\RiwayatStok;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StokMasukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = StokMasuk::with(['barang', 'pemasok', 'user'])
            ->orderBy('tanggal_masuk', 'desc')
            ->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_masuk', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhereHas('barang', fn($b) => $b->where('nama_barang', 'like', "%{$search}%"))
                  ->orWhereHas('pemasok', fn($p) => $p->where('nama_pemasok', 'like', "%{$search}%"));
            });
        }

        if ($startDate) {
            $query->whereDate('tanggal_masuk', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('tanggal_masuk', '<=', $endDate);
        }

        $transaksi = $query->paginate(15)->withQueryString();

        // Stats summary
        $totalMasukBulanIni = StokMasuk::whereMonth('tanggal_masuk', now()->month)
            ->whereYear('tanggal_masuk', now()->year)
            ->sum('jumlah');

        $totalTransaksiBulanIni = StokMasuk::whereMonth('tanggal_masuk', now()->month)
            ->whereYear('tanggal_masuk', now()->year)
            ->count();

        return view('stok-masuk.index', compact(
            'transaksi',
            'search',
            'startDate',
            'endDate',
            'totalMasukBulanIni',
            'totalTransaksiBulanIni'
        ));
    }

    public function create()
    {
        // Generate kode_masuk: MSK-YYYYMMDD-XXX
        $prefix = 'MSK-' . date('Ymd') . '-';
        $todayCount = StokMasuk::whereDate('created_at', today())->count();
        $kodeMasuk = $prefix . str_pad($todayCount + 1, 3, '0', STR_PAD_LEFT);

        while (StokMasuk::where('kode_masuk', $kodeMasuk)->exists()) {
            $todayCount++;
            $kodeMasuk = $prefix . str_pad($todayCount + 1, 3, '0', STR_PAD_LEFT);
        }

        $barangList = Barang::orderBy('nama_barang', 'asc')->get();
        $pemasokList = Pemasok::orderBy('nama_pemasok', 'asc')->get();

        return view('stok-masuk.create', compact('kodeMasuk', 'barangList', 'pemasokList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_masuk' => 'required|unique:stok_masuk,kode_masuk',
            'kode_barang' => 'required|exists:barang,kode_barang',
            'kode_pemasok' => 'required|exists:pemasok,kode_pemasok',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
            'bukti_invoice' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'bukti_invoice.image' => 'File bukti invoice harus berupa gambar.',
            'bukti_invoice.mimes' => 'Format file yang didukung: JPG, JPEG, PNG, WEBP.',
            'bukti_invoice.max' => 'Ukuran file foto bukti maksimal 10 MB.',
        ]);

        $buktiInvoicePath = null;
        if ($request->hasFile('bukti_invoice') && $request->file('bukti_invoice')->isValid()) {
            $file = $request->file('bukti_invoice');
            $filename = 'invoice_' . date('Ymd_His') . '_' . uniqid() . '.' . $file->extension();
            $targetDir = public_path('uploads/transaksi');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $file->move($targetDir, $filename);
            $buktiInvoicePath = 'uploads/transaksi/' . $filename;
        }

        try {
            DB::transaction(function () use ($request, $buktiInvoicePath) {
                $barang = Barang::where('kode_barang', $request->kode_barang)->lockForUpdate()->firstOrFail();
                $oldStok = $barang->stok;
                $jumlah = (int) $request->jumlah;
                $newStok = $oldStok + $jumlah;

                // 1. Simpan Transaksi Stok Masuk
                StokMasuk::create([
                    'kode_masuk' => $request->kode_masuk,
                    'kode_barang' => $barang->kode_barang,
                    'kode_pemasok' => $request->kode_pemasok,
                    'kode_user' => Auth::id() ?? 1,
                    'tanggal_masuk' => $request->tanggal_masuk,
                    'jumlah' => $jumlah,
                    'keterangan' => $request->keterangan ?? 'Penerimaan stok dari pemasok',
                    'bukti_invoice' => $buktiInvoicePath,
                ]);

                // 2. Perbarui Stok Fisik Barang
                $barang->update(['stok' => $newStok]);

                // 3. Catat di Riwayat Audit Trail Mutasi
                RiwayatStok::create([
                    'kode_riwayat' => 'LOG-' . date('Ymd') . '-' . Str::upper(Str::random(6)),
                    'kode_barang' => $barang->kode_barang,
                    'kode_user' => Auth::id() ?? 1,
                    'jenis_transaksi' => 'Masuk',
                    'jumlah' => $jumlah,
                    'stok_sebelum' => $oldStok,
                    'stok_sesudah' => $newStok,
                    'tanggal' => now(),
                    'keterangan' => "Penerimaan [{$request->kode_masuk}] dari {$request->kode_pemasok}: " . ($request->keterangan ?? '-'),
                ]);

                LogAktivitas::catat(
                    'Stok Masuk',
                    'Tambah',
                    "Mencatat stok masuk [{$request->kode_masuk}] sebanyak {$jumlah} unit untuk barang [{$barang->kode_barang}] {$barang->nama_barang}."
                );
            });
        } catch (\Throwable $exception) {
            if ($buktiInvoicePath && is_file(public_path($buktiInvoicePath)) && !unlink(public_path($buktiInvoicePath))) {
                \Log::error('Gagal menghapus file bukti invoice setelah transaksi stok masuk gagal.', [
                    'path' => $buktiInvoicePath,
                    'exception' => $exception->getMessage(),
                ]);
            }

            throw $exception;
        }

        return redirect()->route('stok-masuk.index')
            ->with('success', 'Stok masuk berhasil dicatat. Stok barang otomatis bertambah.');
    }

    public function show($id)
    {
        $masuk = StokMasuk::where('kode_masuk', $id)->orWhere('id', $id)
            ->with(['barang', 'pemasok', 'user'])
            ->firstOrFail();

        return view('stok-masuk.show', compact('masuk'));
    }
}
