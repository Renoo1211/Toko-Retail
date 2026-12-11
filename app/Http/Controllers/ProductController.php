<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function index()
    {
        // Tampilkan produk
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    public function exportPdf(): Response
    {
        // unduh tabel item sebagai PDF
        $products = Product::all();

        return Pdf::loadView('products.pdf', compact('products'))
            ->setPaper('a4')
            ->download('tabel-item-'.now()->format('Y-m-d').'.pdf');
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // menyimpan data
        $request->validate([
            'nama_barang' => 'required',
            'harga_barang' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'required',
        ]);
        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'barang berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        // validasi
        $request->validate([
            'nama_barang' => 'required',
            'harga_barang' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'required',
        ]);

        // cari produk berdasarkan ID
        $product = Product::findOrFail($id);

        // update
        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'barang berhasil diupdate');
    }

    public function destroy(string $id)
    {
        // hapus data berdasarkan id
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'barang berhasil dihapus');
    }
}
