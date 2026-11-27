<nav class="bg-blue-600 text-white px-6 py-3 flex justify-between items-center mb-5 rounded">
    <div class="flex items-center gap-6">
        <a href="{{ route('products.index') }}" class="text-xl font-bold">Toko Bunga</a>
        <a href="{{ route('products.index') }}" class="hover:underline">Produk</a>
    </div>
    <div class="flex items-center gap-4">
        <span>Halo, {{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin logout?')">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded">Logout</button>
        </form>
    </div>
</nav>