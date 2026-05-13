<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
{
    // 1. Validasi pastikan field sesuai migrasi
    $request->validate([
        'products_name' => 'required',
        'stock' => 'required|integer',
        'price' => 'required|integer',
    ]);

    // 2. Simpan ke Database
    Product::create($request->all());

    // 3. Harus redirect ke index supaya data terbaru muncul
    return redirect()->route('products.index');
}

    public function edit(Product $product)
{
    // Mengirim data produk yang mau diedit ke view
    return view('products.edit', compact('product'));
}

public function update(Request $request, Product $product)
{
    // Validasi data baru
    $request->validate([
        'products_name' => 'required|string|max:255',
        'stock'         => 'required|integer',
        'price'         => 'required|integer',
    ]);

    // Update data di database
    $product->update($request->all());

    // Kembali ke halaman utama
    return redirect()->route('products.index')->with('success', 'Entry updated successfully.');
}

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
}