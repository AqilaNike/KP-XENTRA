<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\LogAktivitas;
use Illuminate\Support\Arr;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Pelanggan::orderBy('kode_pelanggan', 'asc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('kode_pelanggan', 'like', "%{$search}%")
                  ->orWhere('kontak', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $pelangganList = $query->paginate(10)->withQueryString();

        $last = Pelanggan::orderBy('id', 'desc')->first();
        $nextNum = $last ? ($last->id + 1) : 1;
        $suggestedCode = 'PLG-' . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

        return view('pelanggan.index', compact('pelangganList', 'search', 'suggestedCode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_pelanggan' => 'required|unique:pelanggan,kode_pelanggan|max:20',
            'nama_pelanggan' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:100',
            'status_member' => 'required|in:Member,Non-member',
            'tanggal_join' => 'nullable|required_if:status_member,Member|date',
            'potongan_persen' => 'nullable|required_if:status_member,Member|numeric|min:0|max:100',
            'alamat' => 'nullable|string',
        ]);

        $isMember = $request->status_member === 'Member';
        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => strtoupper(trim($request->kode_pelanggan)),
            'nama_pelanggan' => trim($request->nama_pelanggan),
            'kontak' => trim($request->kontak),
            'tanggal_join' => $isMember ? $request->tanggal_join : null,
            'alamat' => trim($request->alamat),
            'status_member' => $request->status_member,
            'potongan_persen' => $isMember ? $request->potongan_persen : 0,
        ]);

        LogAktivitas::catat(
            'Data Pelanggan',
            'Tambah',
            'Menambahkan pelanggan baru [' . $pelanggan->kode_pelanggan . '] ' . $pelanggan->nama_pelanggan . '.'
        );

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan / mitra laundry berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $pelanggan = Pelanggan::where('kode_pelanggan', $id)->orWhere('id', $id)->firstOrFail();

        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:100',
            'status_member' => 'required|in:Member,Non-member',
            'tanggal_join' => 'nullable|required_if:status_member,Member|date',
            'potongan_persen' => 'nullable|required_if:status_member,Member|numeric|min:0|max:100',
            'alamat' => 'nullable|string',
        ]);

        $isMember = $request->status_member === 'Member';
        $fieldsToLog = [
            'nama_pelanggan',
            'kontak',
            'tanggal_join',
            'alamat',
            'status_member',
            'potongan_persen',
        ];
        $dataLama = Arr::only($pelanggan->getAttributes(), $fieldsToLog);

        $pelanggan->update([
            'nama_pelanggan' => trim($request->nama_pelanggan),
            'kontak' => trim($request->kontak),
            'tanggal_join' => $isMember ? $request->tanggal_join : null,
            'alamat' => trim($request->alamat),
            'status_member' => $request->status_member,
            'potongan_persen' => $isMember ? $request->potongan_persen : 0,
        ]);

        LogAktivitas::catat(
            'Data Pelanggan',
            'Edit',
            'Mengubah data pelanggan [' . $pelanggan->kode_pelanggan . '] ' . $pelanggan->nama_pelanggan . '.',
            $dataLama,
            Arr::only($pelanggan->getAttributes(), $fieldsToLog)
        );

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::where('kode_pelanggan', $id)->orWhere('id', $id)->firstOrFail();

        if ($pelanggan->stokKeluar()->exists()) {
            return back()->with('error', 'Gagal menghapus: Pelanggan [' . $pelanggan->nama_pelanggan . '] memiliki riwayat transaksi penerimaan barang.');
        }

        $namaPlg = $pelanggan->nama_pelanggan;
        $kodePlg = $pelanggan->kode_pelanggan;
        $pelanggan->delete();

        LogAktivitas::catat(
            'Data Pelanggan',
            'Hapus',
            'Menghapus pelanggan [' . $kodePlg . '] ' . $namaPlg . '.'
        );

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
