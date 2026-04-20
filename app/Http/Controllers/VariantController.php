<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use App\Models\Product; // Wajib dipanggil untuk mengambil daftar produk
use Illuminate\Http\Request;

class VariantController extends Controller
{
    public function create()
    {
        // Ambil semua data produk untuk dijadikan pilihan di Dropdown (Select)
        $products = Product::all(); 
        return view('variants.form', compact('products'));
    }

    public function store(Request $request)
    {
        // Validasi inputan
        $validated = $request->validate([
            'product_id'  => 'required|exists:products,id',
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'processor'   => 'required|string',
            'memory'      => 'required|string',
            'storage'     => 'required|string',
        ]);

        // Simpan ke tabel variants
        Variant::create($validated);

        // Kembalikan ke halaman daftar produk
        return redirect()->route('products.index')->with('success', 'Data Varian berhasil ditambahkan!');
    }
}

