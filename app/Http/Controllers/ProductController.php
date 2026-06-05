<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Menampilkan halaman utama dengan semua produk beserta Kategori & Brand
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

        // Proses upload gambar menggunakan Storage Laravel
        if ($request->hasFile('gambarProduk')) {
            $path = $request->file('gambarProduk')->store('products', 'public');
            $imagePath = 'storage/' . $path;
        } else {
            $imagePath = 'assets/default.jpg';
        }

        // Simpan ke database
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

    // Menampilkan form edit produk
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        return view('products.edit', compact('product', 'categories', 'brands'));
    }

    // Menyimpan pembaruan data produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validasi input
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,brand_id',
            'namaProduk' => 'required|string|max:255',
            'hargaProduk' => 'required|numeric|min:0',
            'deskripsiProduk' => 'required|string',
            'gambarProduk' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $product->image;

        // Proses jika ada upload gambar baru
        if ($request->hasFile('gambarProduk')) {
            // Hapus gambar lama jika ada di storage
            if (str_starts_with($product->image, 'storage/products/')) {
                $oldPath = str_replace('storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            }

            // Simpan gambar baru ke storage
            $path = $request->file('gambarProduk')->store('products', 'public');
            $imagePath = 'storage/' . $path;
        }

        // Update ke database
        $product->update([
            'category_id' => $request->category_id,
            'brand_id' => $request->brand_id,
            'name' => $request->namaProduk,
            'price' => $request->hargaProduk,
            'description' => $request->deskripsiProduk,
            'image' => $imagePath,
        ]);

        return redirect()->route('home')->with('success', 'Produk berhasil diperbarui!');
    }

    // Menghapus data produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus file gambar dari storage jika ada
        if (str_starts_with($product->image, 'storage/products/')) {
            $oldPath = str_replace('storage/', '', $product->image);
            Storage::disk('public')->delete($oldPath);
        }

        // Hapus record produk
        $product->delete();

        return redirect()->route('home')->with('success', 'Produk berhasil dihapus!');
    }
}
