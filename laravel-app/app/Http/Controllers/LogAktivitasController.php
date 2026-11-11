<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogAktivitas;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $modul = $request->input('modul');
        $aksi = $request->input('aksi');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = LogAktivitas::with('user')->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('deskripsi', 'like', "%{$search}%")
                  ->orWhere('nama_user', 'like', "%{$search}%")
                  ->orWhere('modul', 'like', "%{$search}%");
            });
        }

        if ($modul && $modul !== 'all') {
            $query->where('modul', $modul);
        }

        if ($aksi && $aksi !== 'all') {
            $query->where('aksi', $aksi);
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $logs = $query->paginate(15)->withQueryString();

        $modulList = LogAktivitas::select('modul')->distinct()->pluck('modul');
        $aksiList = ['Tambah', 'Edit', 'Hapus', 'Import', 'Update Profil', 'Login', 'Logout'];

        $totalLogs = LogAktivitas::count();
        $totalEdits = LogAktivitas::where('aksi', 'Edit')->count();
        $totalHapus = LogAktivitas::where('aksi', 'Hapus')->count();

        return view('log-aktivitas.index', compact(
            'logs',
            'search',
            'modul',
            'aksi',
            'startDate',
            'endDate',
            'modulList',
            'aksiList',
            'totalLogs',
            'totalEdits',
            'totalHapus'
        ));
    }
}
