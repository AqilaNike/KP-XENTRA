@extends('layouts.app')

@section('title', 'Log Aktivitas Sistem')
@section('header_title', 'Catatan Log Aktivitas & Riwayat Pengeditan')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
        {{ $logs->total() }} Log Aktivitas Tercatat
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- KPI Metric Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Total Log Tercatat</span>
            <span class="text-3xl font-extrabold text-slate-800 mt-1 block">{{ $totalLogs }} Catatan</span>
            <span class="text-xs text-slate-400 mt-1 block">Aktivitas Operasional & Master Data</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Riwayat Pengeditan (Edit)</span>
            <span class="text-3xl font-extrabold text-slate-800 mt-1 block">{{ $totalEdits }} Perubahan</span>
            <span class="text-xs text-slate-400 mt-1 block">Audit trail pembaruan data</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Penghapusan Data (Hapus)</span>
            <span class="text-3xl font-extrabold text-slate-800 mt-1 block">{{ $totalHapus }} Catatan</span>
            <span class="text-xs text-slate-400 mt-1 block">Aksi krusial yang dipantau</span>
        </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-xs space-y-3">
        <form action="{{ route('log-aktivitas.index') }}" method="GET" class="space-y-3">
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                <!-- Search Box -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" 
                           placeholder="Cari deskripsi, nama pengguna, atau modul..."
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Filter Controls Row -->
            <div class="flex flex-wrap items-center gap-2 pt-1">
                <!-- Modul Filter -->
                <div class="w-full sm:w-48">
                    <select name="modul" onchange="this.form.submit()"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:bg-white transition-all">
                        <option value="all">Semua Modul</option>
                        @foreach($modulList as $m)
                            <option value="{{ $m }}" {{ $modul === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Aksi Filter -->
                <div class="w-full sm:w-44">
                    <select name="aksi" onchange="this.form.submit()"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:bg-white transition-all">
                        <option value="all">Semua Aksi</option>
                        @foreach($aksiList as $a)
                            <option value="{{ $a }}" {{ $aksi === $a ? 'selected' : '' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Date Range -->
                <div class="flex items-center gap-1.5 w-full sm:w-auto">
                    <input type="date" name="start_date" value="{{ $startDate }}" title="Dari Tanggal"
                           class="bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:bg-white">
                    <span class="text-slate-400 text-xs">s/d</span>
                    <input type="date" name="end_date" value="{{ $endDate }}" title="Sampai Tanggal"
                           class="bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:bg-white">
                </div>

                <!-- Filter Icon & Reset Button -->
                <div class="flex items-center gap-1.5 ml-auto sm:ml-0">
                    <button type="submit" title="Terapkan Filter" class="p-2.5 bg-[#DC2626] hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-xs flex items-center justify-center transition-colors">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                    </button>
                    @if($search || ($modul && $modul !== 'all') || ($aksi && $aksi !== 'all') || $startDate || $endDate)
                        <a href="{{ route('log-aktivitas.index') }}" title="Reset Filter" class="p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse border border-gray-400">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2" width="16%">Waktu & IP</th>
                        <th class="border border-gray-300 px-4 py-2" width="18%">Pengguna</th>
                        <th class="border border-gray-300 px-4 py-2" width="15%">Modul</th>
                        <th class="border border-gray-300 px-4 py-2 text-center" width="12%">Aksi</th>
                        <th class="border border-gray-300 px-4 py-2">Deskripsi Aktivitas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <!-- Waktu & IP -->
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="font-semibold text-xs text-slate-800">
                                    {{ $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '-' }}
                                </div>
                                <div class="text-[11px] text-slate-400 font-mono mt-0.5">
                                    IP: {{ $log->ip_address ?? '127.0.0.1' }}
                                </div>
                            </td>

                            <!-- Pengguna -->
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="font-bold text-slate-800 text-xs">
                                    {{ $log->nama_user ?? ($log->user->name ?? 'Sistem') }}
                                </div>
                                <div class="text-[11px] text-slate-500">
                                    Role: <span class="font-semibold text-slate-700">{{ $log->role_user ?? ($log->user->role ?? 'Admin') }}</span>
                                </div>
                            </td>

                            <!-- Modul -->
                            <td class="border border-gray-300 px-4 py-2">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-700">
                                    {{ $log->modul }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="border border-gray-300 px-4 py-2 text-center">
                                @if($log->aksi === 'Tambah')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        <i data-lucide="plus" class="w-3 h-3 mr-1"></i> Tambah
                                    </span>
                                @elseif($log->aksi === 'Edit' || $log->aksi === 'Update Profil')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        <i data-lucide="edit-3" class="w-3 h-3 mr-1"></i> {{ $log->aksi }}
                                    </span>
                                @elseif($log->aksi === 'Hapus')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        <i data-lucide="trash-2" class="w-3 h-3 mr-1"></i> Hapus
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-800">
                                        <i data-lucide="file-text" class="w-3 h-3 mr-1"></i> {{ $log->aksi }}
                                    </span>
                                @endif
                            </td>

                            <!-- Deskripsi Aktivitas -->
                            <td class="border border-gray-300 px-4 py-2 text-xs text-slate-700 leading-relaxed">
                                {{ $log->deskripsi }}
                                @if($log->data_lama || $log->data_baru)
                                    <details class="mt-2 rounded-lg border border-slate-200 bg-slate-50 p-2">
                                        <summary class="cursor-pointer font-semibold text-slate-600">Lihat data sebelum / sesudah</summary>
                                        <div class="mt-2 space-y-2">
                                            @php
                                                $formatLogValue = static function ($value) {
                                                    if (is_array($value)) {
                                                        return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '-';
                                                    }

                                                    return $value ?? '-';
                                                };
                                            @endphp
                                            @foreach($log->data_lama ?? [] as $field => $value)
                                                <div class="rounded-md bg-white p-2">
                                                    <div class="mb-1 font-bold capitalize text-slate-700">{{ str_replace('_', ' ', $field) }}</div>
                                                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                                        <div>
                                                            <span class="font-semibold text-slate-500">Sebelum</span>
                                                            <pre class="mt-0.5 max-h-40 overflow-auto whitespace-pre-wrap break-words font-sans text-slate-600">{{ $formatLogValue($value) }}</pre>
                                                        </div>
                                                        @if($log->data_baru && array_key_exists($field, $log->data_baru))
                                                            <div>
                                                                <span class="font-semibold text-slate-500">Sesudah</span>
                                                                <pre class="mt-0.5 max-h-40 overflow-auto whitespace-pre-wrap break-words font-sans text-slate-700">{{ $formatLogValue($log->data_baru[$field]) }}</pre>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                            @foreach(array_diff_key($log->data_baru ?? [], $log->data_lama ?? []) as $field => $value)
                                                <div class="rounded-md bg-white p-2">
                                                    <div class="mb-1 font-bold capitalize text-slate-700">{{ str_replace('_', ' ', $field) }}</div>
                                                    <span class="font-semibold text-slate-500">Sesudah</span>
                                                    <pre class="mt-0.5 max-h-40 overflow-auto whitespace-pre-wrap break-words font-sans text-slate-700">{{ $formatLogValue($value) }}</pre>
                                                </div>
                                            @endforeach
                                        </div>
                                    </details>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="border border-gray-300 px-4 py-12 text-center text-slate-400">
                                <i data-lucide="shield-check" class="w-8 h-8 mx-auto text-slate-300 mb-2"></i>
                                Belum ada catatan aktivitas sistem yang terekam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
