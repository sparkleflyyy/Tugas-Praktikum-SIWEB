<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Menampilkan halaman utama dengan semua produk
    public function index()
    {
        $products = Product::all();
        return view('home', compact('products'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        return view('products.create');
    }

    // Menyimpan data produk baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'namaProduk' => 'required|string|max:255',
            'hargaProduk' => 'required|numeric|min:0',
            'deskripsiProduk' => 'required|string',
            'gambarProduk' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Proses upload gambar
        if ($request->hasFile('gambarProduk')) {
            $imageFile = $request->file('gambarProduk');
            $imageName = time() . '_' . $imageFile->getClientOriginalName();
            $imageFile->move(public_path('assets'), $imageName);
            $imagePath = 'assets/' . $imageName;
        } else {
            $imagePath = 'assets/default.jpg';
        }

        // Simpan ke database
        Product::create([
            'name' => $request->namaProduk,
            'price' => $request->hargaProduk,
            'description' => $request->deskripsiProduk,
            'image' => $imagePath,
            'stock' => 10, // Nilai default stok produk baru
        ]);

        return redirect()->route('home')->with('success', 'Produk baru berhasil ditambahkan!');
    }
}
