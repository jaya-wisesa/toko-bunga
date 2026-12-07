<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Form input transaksi + daftar transaksi.
     */
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();
        $transactions = Transaction::with('details.product')->latest()->get();

        return view('transactions.index', compact('products', 'transactions'));
    }

    /**
     * Simpan transaksi.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->quantity > $product->stok) {
            return back()
                ->withErrors(['quantity' => 'Stok ' . $product->nama_barang . ' tidak cukup. Sisa stok: ' . $product->stok])
                ->withInput();
        }

        DB::transaction(function () use ($request, $product) {
            $subtotal = $product->harga * $request->quantity;

            $transaction = Transaction::create([
                'nomor_nota'  => 'TRX-' . now()->format('YmdHis') . '-' . rand(100, 999),
                'total_harga' => $subtotal,
            ]);

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id'     => $product->id,
                'quantity'       => $request->quantity,
                'harga_satuan'   => $product->harga,
                'subtotal'       => $subtotal,
            ]);

            $product->decrement('stok', $request->quantity);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan');
    }
}