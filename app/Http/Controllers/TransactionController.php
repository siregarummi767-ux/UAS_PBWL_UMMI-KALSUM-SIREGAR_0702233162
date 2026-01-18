<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function create($id)
    {
        $product = Product::findOrFail($id);
        return view('transaksi.create', compact('product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'qty' => 'required|numeric|min:1',
        ]);

        // hitung total
        $product = Product::findOrFail($request->product_id);
        $total = $product->harga * $request->qty;

        return view('transaksi.success', [
            'product' => $product,
            'qty' => $request->qty,
            'total' => $total
        ]);
    }
}
