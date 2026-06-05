<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
    // Menampilkan halaman utama dengan semua produk beserta Category dan Brand-nya
    public function index()
    {
        $products = Product::with(['category', 'brand'])->get();
        return view('product', compact('products'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('products.create', compact('categories', 'brands'));
    }

    // Menyimpan data produk baru ke database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,brand_id',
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

        // Simpan ke database dengan relasi category_id dan brand_id
        Product::create([
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'name' => $request->namaProduk,
            'price' => $request->hargaProduk,
            'description' => $request->deskripsiProduk,
            'image' => $imagePath,
            'stock' => 10,
        ]);

        return redirect()->route('home')->with('success', 'Produk baru berhasil ditambahkan!');
    }
}
