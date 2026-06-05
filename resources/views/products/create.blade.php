@extends('layouts.main')

@section('title', 'Tambah Produk')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Tambah Produk Baru</h1>
            <p>Tambahkan produk Gundam baru ke dalam sistem manajemen</p>
        </div>
    </section>

    <nav class="breadcrumb-nav" aria-label="breadcrumb">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tambah Produk</li>
            </ol>
        </div>
    </nav>

    <section class="form-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    
                    <div class="form-container">
                        <div class="text-center mb-4">
                            <h3 class="text-primary-custom">
                                Form Input Produk
                            </h3>
                            <p class="text-muted">Silakan isi data produk dengan lengkap dan benar</p>
                        </div>

                        <!-- Menampilkan Error Validasi Global (Jika Ada) -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="namaProduk" class="form-label">
                                    <i class="bi bi-tag me-1"></i>Nama Produk <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('namaProduk') is-invalid @enderror" 
                                    id="namaProduk" 
                                    name="namaProduk"
                                    placeholder="Contoh: RX-78-2 Gundam HG 1/144"
                                    value="{{ old('namaProduk') }}"
                                    required
                                >
                                @error('namaProduk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Dropdown Pilihan Kategori -->
                            <div class="mb-4">
                                <label for="category_id" class="form-label">
                                    <i class="bi bi-tag-fill me-1"></i>Kategori <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                    <option value="" disabled selected>Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->nama_category }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Dropdown Pilihan Brand -->
                            <div class="mb-4">
                                <label for="brand_id" class="form-label">
                                    <i class="bi bi-award-fill me-1"></i>Brand <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('brand_id') is-invalid @enderror" id="brand_id" name="brand_id" required>
                                    <option value="" disabled selected>Pilih Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->brand_id }}" {{ old('brand_id') == $brand->brand_id ? 'selected' : '' }}>
                                            {{ $brand->nama_brand }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="hargaProduk" class="form-label">
                                    <i class="bi bi-currency-dollar me-1"></i>Harga Produk <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">Rp</span>
                                    <input 
                                        type="number" 
                                        class="form-control @error('hargaProduk') is-invalid @enderror" 
                                        id="hargaProduk" 
                                        name="hargaProduk"
                                        placeholder="Contoh: 250000"
                                        value="{{ old('hargaProduk') }}"
                                        required
                                    >
                                    @error('hargaProduk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="deskripsiProduk" class="form-label">
                                    <i class="bi bi-card-text me-1"></i>Deskripsi Produk <span class="text-danger">*</span>
                                </label>
                                <textarea 
                                    class="form-control @error('deskripsiProduk') is-invalid @enderror" 
                                    id="deskripsiProduk" 
                                    name="deskripsiProduk"
                                    rows="4"
                                    placeholder="Contoh: Model kit High Grade skala 1/144 dari seri Mobile Suit Gundam original. Cocok untuk pemula dengan tingkat kesulitan rendah."
                                    required
                                >{{ old('deskripsiProduk') }}</textarea>
                                @error('deskripsiProduk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="gambarProduk" class="form-label">
                                    <i class="bi bi-image me-1"></i>Gambar Produk <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="file" 
                                    class="form-control @error('gambarProduk') is-invalid @enderror" 
                                    id="gambarProduk" 
                                    name="gambarProduk"
                                    accept="image/jpeg, image/png, image/jpg, image/webp"
                                    required
                                >
                                @error('gambarProduk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex flex-wrap gap-3 justify-content-center mt-5">
                                <button type="submit" class="btn btn-submit">
                                    <i class="bi bi-check-circle me-2"></i>Simpan Produk
                                </button>
                                <button type="reset" class="btn btn-reset">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Form
                                </button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
