<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function create(): View
    {
        $products = Product::orderBy('nama_barang')->get();

        return view('transactions.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($data): void {
            // kunci baris produk supaya stok tidak terpakai dua kali
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            if ($data['qty'] > $product->stok) {
                throw ValidationException::withMessages(['qty' => 'Stok tidak cukup, sisa '.$product->stok.'.']);
            }

            $subtotal = $product->harga_barang * $data['qty'];

            $transaction = Transaction::create([
                'no_nota' => 'TRX-'.strtoupper(uniqid()),
                'total' => $subtotal,
            ]);

            $transaction->details()->create([
                'product_id' => $product->id,
                'nama_barang' => $product->nama_barang,
                'harga_barang' => $product->harga_barang,
                'qty' => $data['qty'],
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stok', $data['qty']);
        });

        return redirect()->route('history.index')->with('success', 'transaksi berhasil disimpan');
    }

    public function history(): View
    {
        $transactions = Transaction::with('details')->latest()->latest('id')->get();

        return view('transactions.history', compact('transactions'));
    }
}
