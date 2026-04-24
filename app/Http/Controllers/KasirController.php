<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();
        $transactions = Transaction::with('product')->latest()->take(5)->get(); // Ambil 5 terakhir saja untuk halaman kasir
        return view('kasir.index', compact('products', 'transactions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah_beli' => 'required|numeric|min:1',
        ]);

        $product = Product::find($request->product_id);

        if ($product->stok < $request->jumlah_beli) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $total_bayar = $product->harga * $request->jumlah_beli;

        Transaction::create([
            'product_id' => $product->id,
            'jumlah_beli' => $request->jumlah_beli,
            'total_bayar' => $total_bayar,
        ]);

        $product->decrement('stok', $request->jumlah_beli);

        return redirect()->route('kasir.index')->with('success', 'Transaksi Berhasil!');
    }

    // FUNGSI BARU UNTUK LAPORAN
    public function laporan()
    {
        $transactions = Transaction::with('product')->latest()->get();
        $total_pendapatan = Transaction::sum('total_bayar');
        $total_terjual = Transaction::sum('jumlah_beli');

        return view('kasir.laporan', compact('transactions', 'total_pendapatan', 'total_terjual'));
    }
}