<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Item</title>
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

    <h1 class="text-2xl font-bold mb-5">Tabel Item Toko Bunga</h1>

    <div class="flex gap-2">
        <button onclick="bukaTambah()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            + Tambah Item
        </button>
        <a href="{{ route('products.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm8 1.5V8h4.5L14 3.5zM8 13v2h8v-2H8zm0 4v2h5v-2H8z"/>
            </svg>
            Simpan Sebagai Pdf
        </a>
    </div>

    <table class="w-full mt-5">
        <thead class="bg-gray-300">
            <tr>
                <th class="border p-2">Nama Item</th>
                <th class="border p-2">Harga</th>
                <th class="border p-2">Stok</th>
                <th class="border p-2">Deskripsi</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="border p-2">{{ $product->nama_barang }}</td>
                    <td class="border p-2">Rp. {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td class="border p-2">{{ $product->stok }}</td>
                    <td class="border p-2">{{ $product->deskripsi }}</td>
                    <td class="border p-2">
                        <div class="flex gap-2 justify-center">
                            <button type="button" onclick='bukaEdit(@json($product))'
                                    class="bg-yellow-400 text-white px-3 py-1 rounded">Edit</button>
                            <button type="button"
                                    onclick='konfirmasiHapus("{{ route('products.destroy', $product->id) }}", @json($product->nama_barang))'
                                    class="bg-red-500 text-white px-3 py-1 rounded">Hapus</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="border p-2 text-center text-gray-500">Belum ada data item</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Modal tambah / edit --}}
    <div id="modalForm" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-40">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6">
            <h2 id="judulModal" class="text-lg font-semibold mb-4">Tambah Item Baru</h2>

            <form id="formItem" action="{{ route('products.store') }}" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="edit_id" id="editId" value="{{ old('edit_id') }}">

                <label class="block font-medium mb-1">Nama Item</label>
                <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang') }}" required class="w-full border rounded p-2 mb-1">
                @error('nama_barang') <p class="text-red-500 text-sm mb-2">{{ $message }}</p> @enderror

                <label class="block font-medium mb-1 mt-3">Harga</label>
                <input type="number" name="harga" id="harga" value="{{ old('harga') }}" min="0" required class="w-full border rounded p-2 mb-1">
                @error('harga') <p class="text-red-500 text-sm mb-2">{{ $message }}</p> @enderror

                <label class="block font-medium mb-1 mt-3">Stok</label>
                <input type="number" name="stok" id="stok" value="{{ old('stok') }}" min="0" required class="w-full border rounded p-2 mb-1">
                @error('stok') <p class="text-red-500 text-sm mb-2">{{ $message }}</p> @enderror

                <label class="block font-medium mb-1 mt-3">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" required class="w-full border rounded p-2 mb-1">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <p class="text-red-500 text-sm mb-2">{{ $message }}</p> @enderror

                <div class="flex justify-end gap-2 mt-5">
                    <button type="button" onclick="tutupModal()" class="border px-4 py-2 rounded">Batal</button>
                    <button type="submit" id="tombolSimpan" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    <div id="modalHapus" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-sm p-6 text-center">
            <div class="mx-auto mb-4 w-14 h-14 rounded-full bg-red-100 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.87 12.14A2 2 0 0 1 16.14 21H7.86a2 2 0 0 1-1.99-1.86L5 7m5 4v6m4-6v6M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3M4 7h16"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold mb-2">Hapus Item?</h2>
            <p class="text-gray-600 mb-6">Kamu mau hapus data <b id="namaHapus"></b>?</p>
            <form id="formHapus" method="POST" class="flex justify-center gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="tutupHapus()" class="border px-4 py-2 rounded">Batal</button>
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Ya, Hapus</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalForm');
        const form = document.getElementById('formItem');
        const urlStore = "{{ route('products.store') }}";
        const urlUpdate = "{{ url('products') }}/";

        function bukaModal() { modal.classList.remove('hidden'); modal.classList.add('flex'); }
        function tutupModal() { modal.classList.add('hidden'); modal.classList.remove('flex'); }

        function bukaTambah() {
            form.reset();
            form.action = urlStore;
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('editId').value = '';
            document.getElementById('judulModal').innerText = 'Tambah Item Baru';
            document.getElementById('tombolSimpan').innerText = 'Simpan';
            ['nama_barang', 'harga', 'stok', 'deskripsi'].forEach(id => document.getElementById(id).value = '');
            bukaModal();
        }

        function bukaEdit(item) {
            form.action = urlUpdate + item.id;
            document.getElementById('formMethod').value = 'PUT';
            document.getElementById('editId').value = item.id;
            document.getElementById('judulModal').innerText = 'Edit Item';
            document.getElementById('tombolSimpan').innerText = 'Update';
            document.getElementById('nama_barang').value = item.nama_barang;
            document.getElementById('harga').value = item.harga;
            document.getElementById('stok').value = item.stok;
            document.getElementById('deskripsi').value = item.deskripsi;
            bukaModal();
        }

        @if ($errors->any())
            @if (old('edit_id'))
                form.action = urlUpdate + "{{ old('edit_id') }}";
                document.getElementById('formMethod').value = 'PUT';
                document.getElementById('judulModal').innerText = 'Edit Item';
                document.getElementById('tombolSimpan').innerText = 'Update';
            @endif
            bukaModal();
        @endif

        const modalHapus = document.getElementById('modalHapus');
        function konfirmasiHapus(url, nama) {
            document.getElementById('formHapus').action = url;
            document.getElementById('namaHapus').innerText = nama;
            modalHapus.classList.remove('hidden');
            modalHapus.classList.add('flex');
        }
        function tutupHapus() { modalHapus.classList.add('hidden'); modalHapus.classList.remove('flex'); }

        // toast hilang setelah 3 detik
        setTimeout(() => {
            document.querySelectorAll('.toast').forEach(t => {
                t.style.opacity = '0';
                setTimeout(() => t.remove(), 500);
            });
        }, 3000);
    </script>
</body>
</html>