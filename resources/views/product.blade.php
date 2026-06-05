@extends('layouts.main')

@section('title', 'Koleksi Produk')

@section('content')
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 hero-content">
                    <h1 class="animate-fadeInUp">
                        Selamat Datang di UMKM MAKMUR
                    </h1>
                    <p class="lead animate-fadeInUp">
                        Toko Gundam Terpercaya dengan koleksi lengkap model kit dari berbagai seri. 
                        Kami menyediakan Gundam original berkualitas tinggi dengan harga terjangkau untuk para kolektor dan penggemar.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="product-section" id="produk">
        <div class="container">
            <div class="section-title">
                <h2><i class="bi bi-box-seam me-2"></i>Koleksi Gundam</h2>
                <p>Temukan berbagai model kit Gundam berkualitas untuk koleksi Anda</p>
            </div>

            <!-- Alert Success setelah menambahkan produk -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-lg-4 col-md-6">
                        <div class="product-card">
                            <div class="card-img-wrapper">
                                <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">{{ $product->description }}</p>
                                
                                <!-- Menampilkan Relasi Kategori & Brand -->
                                <div class="mb-3">
                                    <span class="badge bg-primary text-white me-1">
                                        <i class="bi bi-tag-fill me-1"></i>{{ $product->category->nama_category ?? 'N/A' }}
                                    </span>
                                    <span class="badge bg-dark text-white">
                                        <i class="bi bi-award-fill me-1"></i>{{ $product->brand->nama_brand ?? 'N/A' }}
                                    </span>
                                </div>

                                <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                <p class="product-stok">Stok: <span class="stok-value">{{ $product->stock }}</span></p>
                                <div class="product-actions">
                                    <button class="btn btn-beli">
                                        <i class="bi bi-cart-plus me-1"></i>Beli
                                    </button>
                                    <button class="btn btn-wishlist">
                                        <i class="bi bi-heart me-1"></i>Wishlist
                                    </button>
                                </div>
                                
                                <!-- Aksi Edit & Hapus Hanya untuk Admin -->
                                @if(Auth::user()->isAdmin())
                                    <div class="d-flex gap-2 mt-3 pt-3 border-top">
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning w-50">
                                            <i class="bi bi-pencil-square me-1"></i>Edit
                                        </a>
                                        <a href="{{ route('products.destroy', $product->id) }}" class="btn btn-sm btn-outline-danger w-50" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-box-seam text-muted" style="font-size: 3rem;"></i>
                        <p class="mt-3 text-muted">Belum ada produk yang tersedia saat ini.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>
@endsection
