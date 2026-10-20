<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Persediaan Stok - CV Xentra Mesin Laundry</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 0;
            padding: 15px;
        }
        .header {
            text-align: center;
            border-bottom: 2.5px solid #0f172a;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0;
            color: #0f172a;
            text-transform: uppercase;
            font-weight: 800;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #475569;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 12px;
            font-size: 9px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
        }
        table.data-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-size: 9px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: monospace; }
        .badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
            font-size: 8px;
        }
        .badge-aman { background-color: #d1fae5; color: #065f46; }
        .badge-menipis { background-color: #fef3c7; color: #92400e; }
        .badge-kritis { background-color: #fee2e2; color: #991b1b; }
        
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
            margin-bottom: 15px;
            font-size: 10px;
        }

        .footer-signatures {
            margin-top: 30px;
            width: 100%;
        }
        .sig-col {
            width: 45%;
            float: left;
            text-align: center;
            font-size: 10px;
        }
        .sig-col.right {
            float: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>CV XENTRA MESIN LAUNDRY PALEMBANG</h1>
        <p>Distributor Resmi Peralatan Mesin Laundry Komersial, Sparepart & Kimia Laundry</p>
        <p>Jl. Residen H. Abdul Rozak No. 45, Kalidoni, Kota Palembang &bull; Telp: (0711) 561-2890</p>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>Dokumen:</strong> Laporan Persediaan Stok & Valuasi Persediaan</td>
            <td class="text-right"><strong>Tanggal Cetak:</strong> {{ $tanggal }}</td>
        </tr>
        <tr>
            <td><strong>Kategori:</strong> {{ $kategori }} | <strong>Status:</strong> {{ $status }}</td>
            <td class="text-right"><strong>Petugas:</strong> {{ $dicetakOleh }} ({{ $rolePencetak }})</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="11%">Kode</th>
                <th width="25%">Nama Barang & Komponen</th>
                <th width="16%">Kategori</th>
                <th width="7%">Satuan</th>
                <th width="7%">Stok</th>
                <th width="6%">Min</th>
                <th width="8%">Status</th>
                <th width="12%">Harga Satuan (Rp)</th>
                <th width="14%">Total Nilai Aset (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barang as $idx => $b)
                @php
                    $val = $b->stok * $b->harga;
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="font-mono"><strong>{{ $b->kode_barang }}</strong></td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori }}</td>
                    <td class="text-center">{{ $b->satuan }}</td>
                    <td class="text-center font-mono"><strong>{{ $b->stok }}</strong></td>
                    <td class="text-center font-mono">{{ $b->batas_minimum }}</td>
                    <td class="text-center">
                        @if($b->status_stok === 'Kritis')
                            <span class="badge badge-kritis">Kritis</span>
                        @elseif($b->status_stok === 'Menipis')
                            <span class="badge badge-menipis">Menipis</span>
                        @else
                            <span class="badge badge-aman">Aman</span>
                        @endif
                    </td>
                    <td class="text-right font-mono">{{ number_format($b->harga, 0, ',', '.') }}</td>
                    <td class="text-right font-mono font-bold">{{ number_format($val, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f1f5f9; font-weight: bold;">
                <td colspan="5" class="text-right" style="text-transform: uppercase;">Total Keseluruhan Valuasi Persediaan:</td>
                <td class="text-center font-mono">{{ number_format($totalUnit) }}</td>
                <td colspan="3"></td>
                <td class="text-right font-mono" style="font-size: 11px; font-weight: 800;">
                    Rp {{ number_format($totalValuasi, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="footer-signatures">
        <div class="sig-col">
            <p>Dibuat Oleh,</p>
            <p>Admin Operasional Pergudangan</p>
            <br><br><br>
            <p><strong>Budi Santoso</strong><br>Staff Operasional Gudang</p>
        </div>

        <div class="sig-col right">
            <p>Palembang, {{ $tanggal }}</p>
            <p>Disetujui Oleh,</p>
            <br><br><br>
            <p><strong>Hendra</strong><br>Pemilik / Owner CV Xentra</p>
        </div>
    </div>
</body>
</html>
