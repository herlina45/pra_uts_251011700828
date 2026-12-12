<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk - Butik Ceria</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }
        .header {
            text-align: center;
            margin-bottom: 16px;
            border-bottom: 2px solid #333;
            padding-bottom: 8px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
        }
        .meta {
            margin-bottom: 10px;
            font-size: 10px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #999;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA PRODUK - BUTIK CERIA</h2>
        <div>Daftar Katalog Handuk, Selimut &amp; Perlengkapan Tempat Tidur</div>
    </div>

    <div class="meta">
        Tanggal Cetak: {{ $printedAt }} | Total Produk: {{ $products->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th style="width: 70px;">Kode</th>
                <th>Nama Produk</th>
                <th style="width: 85px;">Kategori</th>
                <th style="width: 95px;">Ukuran</th>
                <th style="width: 105px;">Bahan</th>
                <th class="text-right" style="width: 95px;">Harga</th>
                <th class="text-center" style="width: 55px;">Stok</th>
                <th class="text-center" style="width: 65px;">Unggulan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $product)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $product->product_code }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category }}</td>
                    <td>{{ $product->size }}</td>
                    <td>{{ $product->material }}</td>
                    <td class="text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $product->stock }}</td>
                    <td class="text-center">{{ $product->is_featured ? 'Ya' : 'Tidak' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>