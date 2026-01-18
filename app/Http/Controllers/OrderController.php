<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $pesanan = Order::orderBy('created_at', 'desc')->get();
        return view('pesanan.index', compact('pesanan'));
    }

    public function create()
    {
        $products = Product::all();
        return view('pesanan.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'nullable|string|in:Pending,Processing,Completed,Cancelled',
        ]);

        $product = Product::findOrFail($request->product_id);
        $total_harga = $product->harga * $request->jumlah;

        Order::create([
            'nama_pembeli' => $request->nama_pembeli,
            'email' => $request->email,
            'nama_produk' => $product->nama_produk,
            'jumlah' => $request->jumlah,
            'total_harga' => $total_harga,
            'status' => $request->status ?? 'Pending',
        ]);

        return redirect('/pesanan')->with('success', 'Transaksi berhasil ditambahkan');
    }
}
