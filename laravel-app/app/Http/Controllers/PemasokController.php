<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasok;
use App\Models\LogAktivitas;
use Illuminate\Support\Arr;

class PemasokController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Pemasok::withCount('stokMasuk')->orderBy('kode_pemasok', 'asc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemasok', 'like', "%{$search}%")
                  ->orWhere('kode_pemasok', 'like', "%{$search}%")
                  ->orWhere('kontak', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $pemasokList = $query->paginate(10)->withQueryString();

        // Suggested next code
        $last = Pemasok::orderBy('id', 'desc')->first();
        $nextNum = $last ? ($last->id + 1) : 1;
        $suggestedCode = 'PMS-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        return view('pemasok.index', compact('pemasokList', 'search', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_pemasok' => 'required|unique:pemasok,kode_pemasok|max:20',
            'nama_pemasok' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $pemasok = Pemasok::create([
            'kode_pemasok' => strtoupper(trim($request->kode_pemasok)),
            'nama_pemasok' => trim($request->nama_pemasok),
            'kontak' => trim($request->kontak),
            'alamat' => trim($request->alamat),
            'keterangan' => trim($request->keterangan),
        ]);

        LogAktivitas::catat(
            'Data Pemasok',
            'Tambah',
            'Menambahkan mitra pemasok baru [' . $pemasok->kode_pemasok . '] ' . $pemasok->nama_pemasok . '.'
        );

        return redirect()->route('pemasok.index')
            ->with('success', 'Data pemasok berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $pemasok = Pemasok::where('kode_pemasok', $id)->orWhere('id', $id)->firstOrFail();

        $request->validate([
            'nama_pemasok' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $fieldsToLog = ['nama_pemasok', 'kontak', 'alamat', 'keterangan'];
        $dataLama = Arr::only($pemasok->getAttributes(), $fieldsToLog);

        $pemasok->update([
            'nama_pemasok' => trim($request->nama_pemasok),
            'kontak' => trim($request->kontak),
            'alamat' => trim($request->alamat),
            'keterangan' => trim($request->keterangan),
        ]);

        LogAktivitas::catat(
            'Data Pemasok',
            'Edit',
            'Mengubah informasi data pemasok [' . $pemasok->kode_pemasok . '] ' . $pemasok->nama_pemasok . '.',
            $dataLama,
            Arr::only($pemasok->getAttributes(), $fieldsToLog)
        );

        return redirect()->route('pemasok.index')
            ->with('success', 'Data pemasok berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pemasok = Pemasok::where('kode_pemasok', $id)->orWhere('id', $id)->firstOrFail();

        if ($pemasok->stokMasuk()->exists()) {
            return back()->with('error', 'Gagal menghapus: Pemasok [' . $pemasok->nama_pemasok . '] memiliki riwayat transaksi pengiriman stok.');
        }

        $namaPms = $pemasok->nama_pemasok;
        $kodePms = $pemasok->kode_pemasok;
        $pemasok->delete();

        LogAktivitas::catat(
            'Data Pemasok',
            'Hapus',
            'Menghapus pemasok [' . $kodePms . '] ' . $namaPms . '.'
        );

        return redirect()->route('pemasok.index')
            ->with('success', 'Pemasok berhasil dihapus.');
    }
}
