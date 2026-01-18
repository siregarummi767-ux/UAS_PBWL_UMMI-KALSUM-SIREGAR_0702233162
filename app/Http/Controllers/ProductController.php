<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
         $products = \App\Models\Product::all();
    return view('products.index', compact('products'));
}

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable',
            'kategori' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['nama_produk', 'harga', 'stok', 'deskripsi', 'kategori']);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('produk', $filename, 'public');
            $data['gambar'] = $filename;
        }

        Product::create($data);

        return redirect('/products')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'deskripsi' => 'nullable',
            'kategori' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['nama_produk', 'harga', 'stok', 'deskripsi', 'kategori']);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($product->gambar && Storage::disk('public')->exists('produk/' . $product->gambar)) {
                Storage::disk('public')->delete('produk/' . $product->gambar);
            }
            
            $file = $request->file('gambar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('produk', $filename, 'public');
            $data['gambar'] = $filename;
        }

        $product->update($data);

        return redirect('/products')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        // Hapus gambar jika ada
        if ($product->gambar && Storage::disk('public')->exists('produk/' . $product->gambar)) {
            Storage::disk('public')->delete('produk/' . $product->gambar);
        }

        $product->delete();

        return redirect('/products')->with('success', 'Produk berhasil dihapus');
    }

    public function kategori()
    {
        $products = Product::all();
        return view('kategori.index', compact('products'));
    }
}

