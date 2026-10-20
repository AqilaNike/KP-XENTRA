<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Katalog Master Barang - CV Xentra Mesin Laundry</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 15px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0;
            color: #0f172a;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 11px;
            color: #475569;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 12px;
            font-size: 10px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
        }
        table.data-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-size: 10px;
            text-transform: uppercase;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-mono { font-family: monospace; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9px;
        }
        .badge-aman { background-color: #d1fae5; color: #065f46; }
        .badge-menipis { background-color: #fef3c7; color: #92400e; }
        .badge-kritis { background-color: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 30px;
            width: 100%;
        }
        .signature-box {
            width: 250px;
            text-align: center;
            float: right;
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
            <td><strong>Dokumen:</strong> Katalog Master Persediaan Barang</td>
            <td class="text-right"><strong>Tanggal Cetak:</strong> {{ $tanggal }}</td>
        </tr>
        <tr>
            <td><strong>Filter Kategori:</strong> {{ $kategori }}</td>
            <td class="text-right"><strong>Filter Status:</strong> {{ $status }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Kode</th>
                <th width="28%">Nama Barang</th>
                <th width="18%">Kategori</th>
                <th width="8%">Satuan</th>
                <th width="12%">Harga (Rp)</th>
                <th width="8%">Stok</th>
                <th width="9%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barang as $idx => $b)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="font-mono">{{ $b->kode_barang }}</td>
                    <td><strong>{{ $b->nama_barang }}</strong></td>
                    <td>{{ $b->kategori }}</td>
                    <td class="text-center">{{ $b->satuan }}</td>
                    <td class="text-right font-mono">{{ number_format($b->harga, 0, ',', '.') }}</td>
                    <td class="text-center font-mono"><strong>{{ $b->stok }}</strong></td>
                    <td class="text-center">
                        @if($b->status_stok === 'Kritis')
                            <span class="badge badge-kritis">Kritis</span>
                        @elseif($b->status_stok === 'Menipis')
                            <span class="badge badge-menipis">Menipis</span>
                        @else
                            <span class="badge badge-aman">Aman</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>Palembang, {{ $tanggal }}</p>
            <p>Mengetahui,</p>
            <br><br><br>
            <p><strong>Budi Santoso</strong><br>Admin Operasional Gudang</p>
        </div>
    </div>
</body>
</html>
