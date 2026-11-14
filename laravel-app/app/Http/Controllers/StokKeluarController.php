<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokKeluar;
use App\Models\DetailStokKeluar;
use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\RiwayatStok;
use App\Models\LogAktivitas;
use App\Exceptions\StockChangedException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StokKeluarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = StokKeluar::with(['pelanggan', 'user', 'details.barang'])
            ->orderBy('tanggal_keluar', 'desc')
            ->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_keluar', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhereHas('pelanggan', fn($p) => $p->where('nama_pelanggan', 'like', "%{$search}%"))
                  ->orWhereHas('details.barang', fn($b) => $b->where('nama_barang', 'like', "%{$search}%"));
            });
        }

        if ($startDate) {
            $query->whereDate('tanggal_keluar', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('tanggal_keluar', '<=', $endDate);
        }

        $transaksi = $query->paginate(15)->withQueryString();

        $totalKeluarBulanIni = DetailStokKeluar::whereHas('stokKeluar', function ($q) {
            $q->whereMonth('tanggal_keluar', now()->month)
              ->whereYear('tanggal_keluar', now()->year);
        })->sum('jumlah');

        $totalFakturBulanIni = StokKeluar::whereMonth('tanggal_keluar', now()->month)
            ->whereYear('tanggal_keluar', now()->year)
            ->count();

        return view('stok-keluar.index', compact(
            'transaksi',
            'search',
            'startDate',
            'endDate',
            'totalKeluarBulanIni',
            'totalFakturBulanIni'
        ));
    }

    public function create()
    {
        $prefix = 'KLR-' . date('Ymd') . '-';
        $todayCount = StokKeluar::whereDate('created_at', today())->count();
        $kodeKeluar = $prefix . str_pad($todayCount + 1, 3, '0', STR_PAD_LEFT);

        while (StokKeluar::where('kode_keluar', $kodeKeluar)->exists()) {
            $todayCount++;
            $kodeKeluar = $prefix . str_pad($todayCount + 1, 3, '0', STR_PAD_LEFT);
        }

        $barangList = Barang::orderBy('nama_barang', 'asc')->get();
        // Pastikan akun UMUM untuk transaksi non-member tersedia
        Pelanggan::firstOrCreate(
            ['kode_pelanggan' => 'UMUM'],
            [
                'nama_pelanggan' => 'Pelanggan Umum (Non-Member)',
                'kontak' => '-',
                'alamat' => 'Pelanggan Umum / Non-Member',
                'status_member' => 'Non-member',
                'potongan_persen' => 0,
                'tanggal_join' => null,
            ]
        );
        $pelangganList = Pelanggan::where('kode_pelanggan', '!=', 'UMUM')->orderBy('nama_pelanggan', 'asc')->get();

        return view('stok-keluar.create', compact('kodeKeluar', 'barangList', 'pelangganList'));
    }

    public function store(Request $request)
    {
        // Pastikan akun UMUM dibuat jika belum ada saat store
        if ($request->kode_pelanggan === 'UMUM') {
            Pelanggan::firstOrCreate(
                ['kode_pelanggan' => 'UMUM'],
                [
                    'nama_pelanggan' => 'Pelanggan Umum (Non-Member)',
                    'kontak' => '-',
                    'alamat' => 'Pelanggan Umum / Non-Member',
                    'status_member' => 'Non-member',
                    'potongan_persen' => 0,
                    'tanggal_join' => null,
                ]
            );
        }

        $request->validate([
            'kode_keluar' => 'required|unique:stok_keluar,kode_keluar',
            'kode_pelanggan' => 'required|exists:pelanggan,kode_pelanggan',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
            'foto_bukti' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'items' => 'required|array|min:1',
            'items.*.kode_barang' => 'required|exists:barang,kode_barang',
            'items.*.jumlah' => 'required|integer|min:1',
        ], [
            'foto_bukti.image' => 'File bukti serah terima / surat jalan harus berupa gambar.',
            'foto_bukti.mimes' => 'Format file yang didukung: JPG, JPEG, PNG, WEBP.',
            'foto_bukti.max' => 'Ukuran file foto bukti maksimal 10 MB.',
        ]);

        $items = collect($request->items)
            ->groupBy('kode_barang')
            ->map(fn ($rows, $kodeBarang) => [
                'kode_barang' => $kodeBarang,
                'jumlah' => $rows->sum(fn ($row) => (int) $row['jumlah']),
            ])
            ->values()
            ->all();

        // 1. Validasi Pra-Cek Kecukupan Stok untuk Seluruh Barang
        foreach ($items as $item) {
            $barang = Barang::where('kode_barang', $item['kode_barang'])->first();
            $jumlah = (int) $item['jumlah'];

            if ($barang->stok < $jumlah) {
                return back()->withInput()->with('error', "Stok tidak mencukupi untuk [{$barang->kode_barang}] {$barang->nama_barang}! Stok tersedia: {$barang->stok} {$barang->satuan}, Jumlah diminta: {$jumlah} {$barang->satuan}. Transaksi dibatalkan.");
            }
        }

        $fotoBuktiPath = null;
        if ($request->hasFile('foto_bukti') && $request->file('foto_bukti')->isValid()) {
            $file = $request->file('foto_bukti');
            $filename = 'surat_jalan_' . date('Ymd_His') . '_' . uniqid() . '.' . $file->extension();
            $targetDir = public_path('uploads/transaksi');
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $file->move($targetDir, $filename);
            $fotoBuktiPath = 'uploads/transaksi/' . $filename;
        }

        // 2. Eksekusi Transaksi Database Atomik
        try {
            DB::transaction(function () use ($request, $items, $fotoBuktiPath) {
            $pelanggan = Pelanggan::where('kode_pelanggan', $request->kode_pelanggan)
                ->lockForUpdate()
                ->firstOrFail();
            $lockedItems = [];
            $subtotal = 0;
            $jerigenQuantity = 0;

            foreach ($items as $item) {
                $barang = Barang::where('kode_barang', $item['kode_barang'])->lockForUpdate()->firstOrFail();
                $jumlah = (int) $item['jumlah'];

                if ($barang->stok < $jumlah) {
                    throw new StockChangedException('Stok barang berubah sebelum transaksi selesai.');
                }

                $lineSubtotal = $jumlah * (float) $barang->harga;
                $subtotal = round($subtotal + $lineSubtotal, 2);
                if (strcasecmp(trim($barang->satuan), 'Jerigen') === 0) {
                    $jerigenQuantity += $jumlah;
                }
                $lockedItems[] = ['barang' => $barang, 'jumlah' => $jumlah];
            }

            $discount = $pelanggan->status_member === 'Member'
                ? $jerigenQuantity * Pelanggan::MEMBER_DISCOUNT_PER_JERIGEN
                : 0;

            $stokKeluar = StokKeluar::create([
                'kode_keluar' => $request->kode_keluar,
                'kode_pelanggan' => $request->kode_pelanggan,
                'kode_user' => Auth::id() ?? 1,
                'tanggal_keluar' => $request->tanggal_keluar,
                'keterangan' => $request->keterangan ?? 'Pengeluaran stok barang',
                'foto_bukti' => $fotoBuktiPath,
                'subtotal' => $subtotal,
                'potongan_persen' => 0,
                'potongan' => $discount,
                'total' => $subtotal - $discount,
            ]);

            $detailIndex = 1;
            foreach ($lockedItems as $lockedItem) {
                $barang = $lockedItem['barang'];
                $jumlah = $lockedItem['jumlah'];

                $oldStok = $barang->stok;
                $newStok = $oldStok - $jumlah;

                // A. Detail Stok Keluar
                $kodeDetail = 'DTL-' . date('Ymd') . '-' . str_pad($stokKeluar->id, 3, '0', STR_PAD_LEFT) . '-' . $detailIndex;
                DetailStokKeluar::create([
                    'kode_detail' => $kodeDetail,
                    'kode_keluar' => $stokKeluar->kode_keluar,
                    'kode_barang' => $barang->kode_barang,
                    'jumlah' => $jumlah,
                ]);

                // B. Kurangi Stok Fisik Barang
                $barang->update(['stok' => $newStok]);

                // C. Catat Log Audit Trail Mutasi
                RiwayatStok::create([
                    'kode_riwayat' => 'LOG-' . date('Ymd') . '-' . Str::upper(Str::random(6)),
                    'kode_barang' => $barang->kode_barang,
                    'kode_user' => Auth::id() ?? 1,
                    'jenis_transaksi' => 'Keluar',
                    'jumlah' => $jumlah,
                    'stok_sebelum' => $oldStok,
                    'stok_sesudah' => $newStok,
                    'tanggal' => now(),
                    'keterangan' => "Pengeluaran [{$stokKeluar->kode_keluar}] ke {$stokKeluar->kode_pelanggan}: " . ($stokKeluar->keterangan ?? '-'),
                ]);

                $detailIndex++;
            }

                LogAktivitas::catat(
                    'Stok Keluar',
                    'Tambah',
                    "Mencatat transaksi pengeluaran stok [{$stokKeluar->kode_keluar}] untuk pelanggan [{$stokKeluar->kode_pelanggan}] berisi " . count($items) . " jenis barang."
                );
            });
        } catch (StockChangedException $exception) {
            if ($fotoBuktiPath && is_file(public_path($fotoBuktiPath)) && !unlink(public_path($fotoBuktiPath))) {
                \Log::error('Gagal menghapus file bukti setelah stok berubah saat transaksi stok keluar.', [
                    'path' => $fotoBuktiPath,
                    'exception' => $exception->getMessage(),
                ]);
            }

            return back()->withInput()->with('error', 'Stok barang baru saja berubah. Silakan coba lagi.');
        } catch (\Throwable $exception) {
            if ($fotoBuktiPath && is_file(public_path($fotoBuktiPath)) && !unlink(public_path($fotoBuktiPath))) {
                \Log::error('Gagal menghapus file bukti setelah transaksi stok keluar gagal.', [
                    'path' => $fotoBuktiPath,
                    'exception' => $exception->getMessage(),
                ]);
            }

            throw $exception;
        }

        return redirect()->route('stok-keluar.index')
            ->with('success', 'Transaksi pengeluaran stok [' . $request->kode_keluar . '] berhasil diproses dan stok telah diperbarui.');
    }

    public function show($id)
    {
        $keluar = StokKeluar::where('kode_keluar', $id)->orWhere('id', $id)
            ->with(['pelanggan', 'user', 'details.barang'])
            ->firstOrFail();

        return view('stok-keluar.show', compact('keluar'));
    }
}
