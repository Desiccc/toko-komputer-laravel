<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan Tabel
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('products.index', compact('products'));
    }

    // Form Tambah
    public function create()
    {
        return view('products.create');
    }

    // Proses Simpan
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
        ]);

        Product::create([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
        ]);

        return redirect()->route('products.index')->with('success', 'Barang Berhasil Ditambah!');
    }

    // Form Edit
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Proses Update
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori'    => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Barang Berhasil Diperbarui!');
    }

    // Proses Hapus
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Barang Berhasil Dihapus!');
    }
}