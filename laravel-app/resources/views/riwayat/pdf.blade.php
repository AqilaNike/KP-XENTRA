<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Audit Trail Mutasi Stok - CV Xentra Mesin Laundry</title>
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
            border-bottom: 2px solid #0f172a;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }
        .header h1 {
            font-size: 16px;
            margin: 0;
            color: #0f172a;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #475569;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 10px;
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
        .badge-masuk { background-color: #d1fae5; color: #065f46; }
        .badge-keluar { background-color: #fef3c7; color: #92400e; }
        .badge-adj { background-color: #dbeafe; color: #1e40af; }
        .footer {
            margin-top: 25px;
            width: 100%;
        }
        .signature-box {
            width: 220px;
            text-align: center;
            float: right;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>CV XENTRA MESIN LAUNDRY PALEMBANG</h1>
        <p>Distributor Resmi Mesin Laundry Komersial, Sparepart & Kimia Laundry</p>
        <p>Jl. Residen H. Abdul Rozak No. 45, Kalidoni, Kota Palembang &bull; Telp: (0711) 561-2890</p>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>Dokumen:</strong> Audit Trail Log Mutasi Persediaan</td>
            <td class="text-right"><strong>Tanggal Cetak:</strong> {{ $tanggal }}</td>
        </tr>
        <tr>
            <td><strong>Filter Transaksi:</strong> {{ $filterJenis }}</td>
            <td class="text-right"><strong>Total Catatan:</strong> {{ count($logs) }} Baris</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="14%">No. Log Mutasi</th>
                <th width="12%">Waktu</th>
                <th width="20%">Nama Barang</th>
                <th width="8%">Tipe</th>
                <th width="8%">Jumlah</th>
                <th width="10%">Sebelum &rarr; Sesudah</th>
                <th width="10%">Operator</th>
                <th width="14%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $idx => $l)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="font-mono">{{ $l->kode_riwayat }}</td>
                    <td>{{ $l->tanggal ? $l->tanggal->format('d/m/Y H:i') : '-' }}</td>
                    <td><strong>{{ $l->barang->nama_barang ?? $l->kode_barang }}</strong></td>
                    <td class="text-center">
                        @if($l->jenis_transaksi === 'Masuk')
                            <span class="badge badge-masuk">Masuk</span>
                        @elseif($l->jenis_transaksi === 'Keluar')
                            <span class="badge badge-keluar">Keluar</span>
                        @else
                            <span class="badge badge-adj">Adj</span>
                        @endif
                    </td>
                    <td class="text-center font-mono font-bold">
                        {{ $l->jenis_transaksi === 'Keluar' ? '-' : '+' }}{{ $l->jumlah }}
                    </td>
                    <td class="text-center font-mono">
                        {{ $l->stok_sebelum }} &rarr; {{ $l->stok_sesudah }}
                    </td>
                    <td>{{ $l->user->name ?? 'Admin' }}</td>
                    <td>{{ $l->keterangan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>Palembang, {{ $tanggal }}</p>
            <p>Penanggung Jawab Gudang,</p>
            <br><br><br>
            <p><strong>Budi Santoso</strong><br>Admin Operasional CV Xentra</p>
        </div>
    </div>
</body>
</html>
