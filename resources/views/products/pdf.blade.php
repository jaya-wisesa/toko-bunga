<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Item Toko Bunga</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 4px; }
        p.info { text-align: center; color: #555; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #999; padding: 6px; }
        th { background: #d1d5db; }
        td.angka { text-align: right; }
        td.tengah { text-align: center; }
    </style>
</head>
<body>
    <h2>Daftar Item Toko Bunga</h2>
    <p class="info">Dicetak oleh {{ Auth::user()->name }} pada {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Item</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $product->nama_barang }}</td>
                    <td class="angka">Rp. {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td class="tengah">{{ $product->stok }}</td>
                    <td>{{ $product->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="tengah">Belum ada data item</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Total item: {{ $products->count() }}</p>
</body>
</html>