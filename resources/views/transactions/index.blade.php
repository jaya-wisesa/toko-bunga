<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-4">
    @include('partials.navbar')

    {{-- Toast sukses --}}
    @if (session('success'))
        <div class="toast fixed top-5 left-1/2 -translate-x-1/2 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2"
             style="transition: opacity 0.5s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Toast error --}}
    @if ($errors->any())
        <div class="toast fixed top-5 left-1/2 -translate-x-1/2 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2"
             style="transition: opacity 0.5s ease;">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            {{ $errors->first() }}
        </div>
    @endif

    <h1 class="text-2xl font-bold mb-5">Input Transaksi</h1>

    {{-- Form input transaksi --}}
    <div class="max-w-xl border rounded p-6">
        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf

            <label class="block font-medium mb-1">Pilih Item</label>
            <select name="product_id" required class="w-full border rounded p-2 mb-4">
                <option value="">-- Pilih Item --</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_barang }} (stok: {{ $p->stok }}) - Rp. {{ number_format($p->harga, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>

            <label class="block font-medium mb-1">Jumlah</label>
            <input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required class="w-full border rounded p-2 mb-5">

            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Simpan Transaksi
            </button>
        </form>
    </div>

    {{-- Daftar transaksi --}}
    <h2 class="text-xl font-bold mt-8 mb-3">Daftar Transaksi</h2>

    <table class="w-full">
        <thead class="bg-gray-300">
            <tr>
                <th class="border p-2">No</th>
                <th class="border p-2">Nomor Nota</th>
                <th class="border p-2">Tanggal</th>
                <th class="border p-2">Nama Item</th>
                <th class="border p-2">Jumlah</th>
                <th class="border p-2">Harga Satuan</th>
                <th class="border p-2">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $trx)
                @foreach ($trx->details as $d)
                    <tr>
                        <td class="border p-2 text-center">{{ $loop->parent->iteration }}</td>
                        <td class="border p-2">{{ $trx->nomor_nota }}</td>
                        <td class="border p-2">{{ $trx->created_at->format('d-m-Y H:i') }}</td>
                        <td class="border p-2">{{ $d->product->nama_barang ?? '-' }}</td>
                        <td class="border p-2 text-center">{{ $d->quantity }}</td>
                        <td class="border p-2">Rp. {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td class="border p-2">Rp. {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="7" class="border p-2 text-center text-gray-500">Belum ada transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <script>
        setTimeout(() => {
            document.querySelectorAll('.toast').forEach(t => {
                t.style.opacity = '0';
                setTimeout(() => t.remove(), 500);
            });
        }, 3000);
    </script>
</body>
</html>