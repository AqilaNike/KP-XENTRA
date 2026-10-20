@extends('layouts.app')

@section('title', 'Pemantauan Owner - Eksekutif')
@section('header_title', 'Pemantauan Eksekutif & Valuasi Persediaan')

@section('header_badge')
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 border border-purple-200">
        Owner (Bapak Hendra)
    </span>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Executive Greeting & Read-Only Notice -->
    <div class="bg-gradient-to-r from-purple-950 via-slate-900 to-indigo-950 rounded-2xl p-5 sm:p-6 text-white shadow-lg border border-purple-800/40 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-purple-300 text-xs font-bold uppercase tracking-wider mb-1">
                <i data-lucide="crown" class="w-4 h-4"></i>
                <span>Executive Summary &bull; CV Xentra Mesin Laundry</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white">Selamat Datang, Bapak Hendra!</h2>
            <p class="text-sm text-slate-300 mt-1 max-w-xl">
                Pantau valuasi total aset gudang, rasio mutasi masuk vs keluar, dan kontrol batas minimum persediaan tanpa risiko perubahan data operasional.
            </p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('laporan.persediaan') }}" 
               class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-semibold text-xs sm:text-sm shadow-md shadow-purple-600/30 transition-all">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                <span>Laporan Persediaan & Valuasi</span>
            </a>
            <a href="{{ route('laporan.persediaan.pdf') }}" 
               class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-purple-200 border border-purple-500/30 font-semibold text-xs sm:text-sm transition-all">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Unduh PDF</span>
            </a>
        </div>
    </div>

    <!-- 4 Top Executive KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- Valuasi Total -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Valuasi Persediaan Total</span>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight font-mono">
                    Rp {{ number_format($totalValuasi, 0, ',', '.') }}
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span class="text-emerald-600 font-semibold flex items-center">
                    <i data-lucide="trending-up" class="w-3.5 h-3.5 mr-0.5"></i> Aset Likuid
                </span>
                <span class="text-slate-400">Gudang Palembang</span>
            </div>
        </div>

        <!-- Total Master Barang -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Jenis Barang</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <i data-lucide="package" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline space-x-2">
                <span class="text-3xl font-extrabold text-slate-800 tracking-tight">{{ $totalJenisBarang }}</span>
                <span class="text-xs font-semibold text-slate-500">Item Terdaftar</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Sparepart & Unit</span>
                <span class="text-slate-400">100% Terdata</span>
            </div>
        </div>

        <!-- Unit Mesin Siap Jual -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Unit Mesin Siap Jual</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                    <i data-lucide="cpu" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline space-x-2">
                <span class="text-3xl font-extrabold text-indigo-600 tracking-tight">{{ $totalUnitMesin }}</span>
                <span class="text-xs font-semibold text-slate-500">Unit Washer & Dryer</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span class="text-emerald-600 font-semibold">Siap Pasang / Jual</span>
                <span class="text-slate-400">Maytag & SpeedQueen</span>
            </div>
        </div>

        <!-- Stok Menipis -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Perhatian Minimum Stok</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline space-x-2">
                <span class="text-3xl font-extrabold text-amber-600 tracking-tight">{{ $stokMenipisCount }}</span>
                <span class="text-xs font-semibold text-slate-500">Item Menipis / Kritis</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span class="text-red-600 font-semibold">&le; Batas Minimum</span>
                <span class="text-slate-400">Gudang Palembang</span>
            </div>
        </div>
    </div>

    <!-- Chart & Top Mutasi Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Chart.js: Mutasi Bulanan Inbound vs Outbound -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Perbandingan Mutasi Barang (5 Bulan Terakhir)</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Volume Unit Masuk (Inbound) vs Unit Keluar (Outbound)</p>
                    </div>
                    <div class="flex items-center space-x-3 text-xs font-semibold">
                        <span class="flex items-center text-emerald-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-1.5"></span> Stok Masuk
                        </span>
                        <span class="flex items-center text-purple-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-purple-500 mr-1.5"></span> Stok Keluar
                        </span>
                    </div>
                </div>

                <div class="relative h-64 sm:h-72">
                    <canvas id="ownerChart"></canvas>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-4 text-center">
                <div class="p-2 rounded-xl bg-emerald-50/60 border border-emerald-100">
                    <span class="text-[11px] font-bold text-slate-500 block uppercase">Total Masuk Periode Ini</span>
                    <span class="text-lg font-black text-emerald-700 font-mono">+{{ number_format($totalMasukPeriode) }} Unit</span>
                </div>
                <div class="p-2 rounded-xl bg-purple-50/60 border border-purple-100">
                    <span class="text-[11px] font-bold text-slate-500 block uppercase">Total Keluar Periode Ini</span>
                    <span class="text-lg font-black text-purple-700 font-mono">-{{ number_format($totalKeluarPeriode) }} Unit</span>
                </div>
            </div>
        </div>

        <!-- 5 Barang dengan Mutasi Keluar Tertinggi -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center space-x-1.5">
                        <i data-lucide="flame" class="w-4 h-4 text-orange-500"></i>
                        <span>Top 5 Barang Mutasi Tertinggi</span>
                    </h3>
                    <span class="text-[11px] text-slate-400">Fast-Moving</span>
                </div>

                <div class="space-y-3">
                    @forelse($topMutasi as $idx => $tm)
                        @php
                            $bItem = $tm->barang ?? null;
                            $keluarCount = $tm->total_keluar ?? 0;
                        @endphp
                        @if($bItem)
                            <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100 hover:bg-slate-100/60 transition-colors">
                                <div class="flex items-center space-x-3">
                                    <span class="w-6 h-6 rounded-lg bg-purple-100 text-purple-700 font-black text-xs flex items-center justify-center">
                                        {{ $idx + 1 }}
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-xs text-slate-800 line-clamp-1 max-w-[150px]">{{ $bItem->nama_barang }}</h4>
                                        <span class="text-[10px] text-slate-400 font-mono">{{ $bItem->kode_barang }}</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-extrabold text-xs font-mono text-purple-700 block">-{{ $keluarCount }} {{ $bItem->satuan }}</span>
                                    <span class="text-[10px] text-slate-400">Tersisa: {{ $bItem->stok }}</span>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-center py-8 text-xs text-slate-400">
                            Belum ada akumulasi mutasi barang.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                <span class="text-[11px] text-slate-400">Digunakan untuk proyeksi pembelian suku cadang</span>
            </div>
        </div>

    </div>

    <!-- Peringatan Batas Minimum & Log 24 Jam Terakhir -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Batas Minimum Stok Alert -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                <div class="flex items-center space-x-2 text-red-600">
                    <i data-lucide="shield-alert" class="w-4 h-4"></i>
                    <h3 class="text-sm font-bold text-slate-800">Peringatan Batas Minimum Stok (Perlu Restock)</h3>
                </div>
                <span class="text-xs text-slate-400">Pengawasan</span>
            </div>

            <div class="space-y-3">
                @forelse($minStockAlerts as $item)
                    @php
                        $isCritical = $item->status_stok === 'Kritis';
                    @endphp
                    <div class="p-3 rounded-xl border {{ $isCritical ? 'bg-red-50/40 border-red-200' : 'bg-amber-50/40 border-amber-200' }} flex items-center justify-between">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-mono text-xs font-bold text-slate-700">{{ $item->kode_barang }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isCritical ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $item->status_stok }}
                                </span>
                            </div>
                            <h4 class="font-bold text-xs text-slate-800 mt-0.5">{{ $item->nama_barang }}</h4>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-sm font-mono {{ $isCritical ? 'text-red-700' : 'text-amber-700' }}">
                                Sisa: {{ $item->stok }} {{ $item->satuan }}
                            </span>
                            <span class="text-[10px] text-slate-400 block">Min: {{ $item->batas_minimum }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-xs text-slate-400">
                        Seluruh suku cadang dalam status aman.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Log Mutasi 24 Jam Terakhir -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                <div class="flex items-center space-x-2 text-blue-600">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    <h3 class="text-sm font-bold text-slate-800">Log Mutasi Terkini (24 Jam Terakhir)</h3>
                </div>
                <span class="text-xs text-slate-400">Verifikasi Staff</span>
            </div>

            <div class="space-y-3">
                @forelse($audit24Jam as $log)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-mono font-bold text-slate-700">{{ $log->kode_riwayat }}</span>
                                <span class="text-slate-400">&bull; {{ $log->tanggal ? $log->tanggal->format('H:i WIB') : '-' }}</span>
                            </div>
                            <h4 class="font-semibold text-slate-800 mt-0.5">{{ $log->barang->nama_barang ?? $log->kode_barang }}</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Oleh: <strong>{{ $log->user->name ?? 'Admin' }}</strong> ({{ $log->keterangan ?? '-' }})</p>
                        </div>
                        <div class="text-right">
                            <span class="font-mono font-bold {{ $log->jenis_transaksi === 'Masuk' ? 'text-emerald-600' : 'text-purple-600' }}">
                                {{ $log->jenis_transaksi === 'Keluar' ? '-' : '+' }}{{ $log->jumlah }} Unit
                            </span>
                            <span class="text-[10px] text-slate-400 block">Saldo: {{ $log->stok_sesudah }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-xs text-slate-400">
                        Belum ada aktivitas mutasi dalam 24 jam terakhir.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('ownerChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [
                    {
                        label: 'Stok Masuk (Inbound)',
                        data: {!! json_encode($chartMasuk) !!},
                        backgroundColor: 'rgba(16, 185, 129, 0.85)',
                        borderColor: 'rgb(16, 185, 129)',
                        borderRadius: 6,
                    },
                    {
                        label: 'Stok Keluar (Outbound)',
                        data: {!! json_encode($chartKeluar) !!},
                        backgroundColor: 'rgba(147, 51, 234, 0.85)',
                        borderColor: 'rgb(147, 51, 234)',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                family: "'Plus Jakarta Sans', sans-serif",
                                size: 11,
                                weight: 600,
                            }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f1f5f9',
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
