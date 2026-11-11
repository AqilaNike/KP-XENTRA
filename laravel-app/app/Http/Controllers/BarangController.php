<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\RiwayatStok;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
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
                    'kode_riwayat' => 'LOG-' . date('Ymd') . '-' . Str::upper(Str::random(6)),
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
            $fieldsToLog = ['nama_barang', 'kategori', 'spesifikasi', 'satuan', 'harga', 'stok', 'batas_minimum'];
            $dataLama = Arr::only($barang->getAttributes(), $fieldsToLog);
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
                    'kode_riwayat' => 'ADJ-' . date('Ymd') . '-' . Str::upper(Str::random(6)),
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
                'Mengubah master barang [' . $barang->kode_barang . '] ' . $barang->nama_barang . ' (Stok: ' . $oldStok . ' -> ' . $newStok . ').',
                Arr::only($dataLama, $fieldsToLog),
                Arr::only($barang->getAttributes(), $fieldsToLog)
            );
        });

        return redirect()->route('barang.index')
            ->with('success', 'Data barang [' . $barang->kode_barang . '] berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = Barang::where('kode_barang', $id)->orWhere('id', $id)->firstOrFail();

        DB::transaction(function () use ($barang) {
            $riwayat = RiwayatStok::where('kode_barang', $barang->kode_barang)
                ->orderBy('id')
                ->get()
                ->map(fn (RiwayatStok $item) => $item->getAttributes())
                ->all();
            $namaBarang = $barang->nama_barang;
            $kodeBarang = $barang->kode_barang;

            $log = LogAktivitas::catat(
                'Data Barang',
                'Hapus',
                'Mengarsipkan barang [' . $kodeBarang . '] ' . $namaBarang . '.',
                [
                    'barang' => $barang->getAttributes(),
                    'riwayat_stok' => $riwayat,
                ]
            );

            if (!$log) {
                throw new \RuntimeException('Pengarsipan barang dibatalkan karena snapshot audit gagal disimpan.');
            }

            $barang->delete();
        });

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diarsipkan. Riwayat transaksi dan mutasinya tetap tersimpan.');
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
            'file_import' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('file_import');
        $handle = fopen($file->getRealPath(), 'rb');

        if ($handle === false) {
            throw ValidationException::withMessages([
                'file_import' => 'File CSV tidak dapat dibaca.',
            ]);
        }

        $expectedHeader = [
            'kode_barang',
            'nama_barang',
            'kategori',
            'satuan',
            'harga',
            'stok',
            'batas_minimum',
        ];
        $rows = [];
        $seenCodes = [];

        try {
            $header = fgetcsv($handle, 0, ',', '"', '\\');
            if ($header === false) {
                throw ValidationException::withMessages([
                    'file_import' => 'File CSV kosong atau tidak memiliki header.',
                ]);
            }

            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
            if (array_map('trim', $header) !== $expectedHeader) {
                throw ValidationException::withMessages([
                    'file_import' => 'Header CSV harus berurutan: ' . implode(', ', $expectedHeader) . '.',
                ]);
            }

            $line = 1;
            while (($data = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                $line++;
                if ($data === [null] || (count($data) === 1 && trim((string) $data[0]) === '')) {
                    continue;
                }

                if (count($data) !== count($expectedHeader)) {
                    throw ValidationException::withMessages([
                        'file_import' => "Baris {$line} harus memiliki tepat 7 kolom.",
                    ]);
                }

                $row = array_combine($expectedHeader, array_map(
                    static fn ($value) => trim((string) $value),
                    $data
                ));
                $row['kode_barang'] = Str::upper($row['kode_barang']);

                $validator = \Illuminate\Support\Facades\Validator::make($row, [
                    'kode_barang' => 'required|string|max:20',
                    'nama_barang' => 'required|string|max:255',
                    'kategori' => 'required|string|max:100',
                    'satuan' => 'required|string|max:50',
                    'harga' => 'required|numeric|min:0',
                    'stok' => 'required|integer|min:0',
                    'batas_minimum' => 'required|integer|min:0',
                ]);

                if ($validator->fails()) {
                    throw ValidationException::withMessages([
                        'file_import' => "Data pada baris {$line} tidak valid: " . $validator->errors()->first(),
                    ]);
                }

                if (isset($seenCodes[$row['kode_barang']])) {
                    throw ValidationException::withMessages([
                        'file_import' => "Kode barang pada baris {$line} duplikat.",
                    ]);
                }

                $seenCodes[$row['kode_barang']] = true;
                $rows[] = $row;
            }
        } finally {
            fclose($handle);
        }

        if ($rows === []) {
            throw ValidationException::withMessages([
                'file_import' => 'File CSV tidak berisi data barang.',
            ]);
        }

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                $barang = Barang::where('kode_barang', $row['kode_barang'])
                    ->lockForUpdate()
                    ->first();
                $isNew = $barang === null;
                $stokSebelum = $isNew ? 0 : $barang->stok;
                $stokSesudah = (int) $row['stok'];

                $values = [
                    'nama_barang' => $row['nama_barang'],
                    'kategori' => $row['kategori'],
                    'satuan' => $row['satuan'],
                    'harga' => $row['harga'],
                    'stok' => $stokSesudah,
                    'batas_minimum' => (int) $row['batas_minimum'],
                ];

                if ($isNew) {
                    $barang = Barang::create(array_merge(
                        ['kode_barang' => $row['kode_barang']],
                        $values
                    ));
                } else {
                    $barang->update($values);
                }

                if ($stokSebelum !== $stokSesudah) {
                    RiwayatStok::create([
                        'kode_riwayat' => 'IMP-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(8)),
                        'kode_barang' => $barang->kode_barang,
                        'kode_user' => Auth::id(),
                        'jenis_transaksi' => $isNew ? 'Masuk' : 'Penyesuaian',
                        'jumlah' => $isNew ? $stokSesudah : abs($stokSesudah - $stokSebelum),
                        'stok_sebelum' => $stokSebelum,
                        'stok_sesudah' => $stokSesudah,
                        'tanggal' => now(),
                        'keterangan' => $isNew
                            ? 'Pencatatan saldo awal melalui impor CSV'
                            : 'Penyesuaian stok melalui impor CSV',
                    ]);
                }
            }
        });

        $imported = count($rows);
        LogAktivitas::catat(
            'Data Barang',
            'Import',
            "Mengimpor atau memperbarui {$imported} data barang melalui file CSV."
        );

        return redirect()->route('barang.index')
            ->with('success', "Berhasil mengimpor atau memperbarui {$imported} data barang.");
    }
}
