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
        return view('products.form', [
            'title' => 'Tambah',
            'method' => 'POST',
            'route' => route('products.store'),
            'product' => new Product()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:4',
            'price' => 'required|integer|min:1000000',
        ], [
            'name.required' => 'Nama produk tidak boleh kosong!',
            'name.min' => 'Nama produk harus terdiri dari minimal 4 karakter!',
            'price.required' => 'Harga produk tidak boleh kosong!',
            'price.integer' => 'Harga harus berupa angka (tanpa titik/koma)!',
            'price.min' => 'Harga produk tidak boleh kurang dari Rp 1.000.000!',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.form', [
            'title' => 'Edit',
            'method' => 'PUT',
            'route' => route('products.update', $product->id),
            'product' => $product
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|min:4',
            'price' => 'required|integer|min:1000000',
        ], [
            'name.required' => 'Nama produk tidak boleh kosong!',
            'name.min' => 'Nama produk harus terdiri dari minimal 4 karakter!',
            'price.required' => 'Harga produk tidak boleh kosong!',
            'price.integer' => 'Harga harus berupa angka (tanpa titik/koma)!',
            'price.min' => 'Harga produk tidak boleh kurang dari Rp 1.000.000!',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}