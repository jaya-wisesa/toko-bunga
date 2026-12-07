<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    /**
     * Menampilkan semua item.
     */
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Simpan daftar item sebagai PDF.
     */
    public function exportPdf()
    {
        $products = Product::all();

        $pdf = Pdf::loadView('products.pdf', compact('products'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('daftar-item-toko-bunga.pdf');
    }

    /**
     * Form tambah item (pakai modal di halaman index).
     */
    public function create()
    {
        return redirect()->route('products.index');
    }

    /**
     * Simpan item baru.
     */
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Item berhasil ditambahkan');
    }

    public function show(string $id)
    {
        return redirect()->route('products.index');
    }

    /**
     * Form edit item (pakai modal di halaman index).
     */
    public function edit(string $id)
    {
        return redirect()->route('products.index');
    }

    /**
     * Simpan perubahan item.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $data = $this->validasi($request);

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Item berhasil diubah');
    }

    /**
     * Hapus item.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Item berhasil dihapus');
    }

    /**
     * Aturan validasi yang dipakai tambah & edit.
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'required|string',
        ]);
    }
}