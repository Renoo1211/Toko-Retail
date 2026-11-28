<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Tampilkan produk
        $products = \App\Models\Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // menyimpan data
        $request->validate([
            'nama_barang'  => 'required',
            'harga_barang' => 'required|numeric',
            'stok'         => 'required|numeric',
            'deskripsi'    => 'required',
        ]);
        \App\Models\Product::create($request->all());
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
            'nama_barang'  => 'required',
            'harga_barang' => 'required|numeric',
            'stok'         => 'required|numeric',
            'deskripsi'    => 'required',
        ]);

        // cari produk berdasarkan ID
        $product = \App\Models\Product::findOrFail($id);

        // update
        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'barang berhasil diupdate');
    }

    public function destroy(string $id)
    {
        // hapus data berdasarkan id
        $product = \App\Models\Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'barang berhasil dihapus');
    }
}