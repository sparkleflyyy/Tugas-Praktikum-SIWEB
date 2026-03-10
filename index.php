<?php
// ========================================
// Halaman Utama - UMKM MAKMUR
// Proteksi: Hanya bisa diakses setelah login
// ========================================
require_once 'cek_login.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UMKM MAKMUR - Toko Gundam Terpercaya. Jual berbagai model kit Gundam berkualitas dengan harga terjangkau.">
    <meta name="keywords" content="Gundam, Model Kit, UMKM, Toko Gundam, Action Figure">
    <meta name="author" content="UMKM MAKMUR">
    <title>UMKM MAKMUR - Toko Gundam Terpercaya</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-robot"></i>
                UMKM MAKMUR
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#produk">
                            <i class="bi bi-box-seam me-1"></i>Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">
                            <i class="bi bi-envelope me-1"></i>Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tambah-produk.php">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Produk
                        </a>
                    </li>
                    <!-- Tombol Wishlist dengan Badge -->
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="#" id="btnLihatWishlist" data-bs-toggle="modal" data-bs-target="#wishlistModal">
                            <i class="bi bi-heart-fill me-1"></i>Wishlist
                            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill" id="wishlistBadge" style="display: none;">0</span>
                        </a>
                    </li>
                    <!-- Tombol Dark Mode -->
                    <li class="nav-item d-flex align-items-center">
                        <button class="btn btn-outline-light btn-sm ms-2" id="darkModeToggle">
                            <i class="bi bi-moon-fill me-1"></i><span>Dark</span>
                        </button>
                    </li>
                    <!-- Info User & Logout -->
                    <li class="nav-item d-flex align-items-center ms-2">
                        <span class="navbar-text text-light me-2">
                            <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                        <a href="logout.php" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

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

            <div class="row g-4">
                
                <!-- Produk 1: RG Sinanju -->
                <div class="col-lg-4 col-md-6">
                    <div class="product-card">
                        <div class="card-img-wrapper">
                            <img src="assets/RG SINANJU.jpg" class="card-img-top" alt="RG Sinanju">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">RG Sinanju 1/144</h5>
                            <p class="card-text">Real Grade skala 1/144 dengan detail luar biasa. Mobile Suit Neo Zeon yang legendaris.</p>
                            <p class="product-price">Rp 550.000</p>
                            <p class="product-stok">Stok: <span class="stok-value">10</span></p>
                            <div class="product-actions">
                                <button class="btn btn-beli">
                                    <i class="bi bi-cart-plus me-1"></i>Beli
                                </button>
                                <button class="btn btn-wishlist">
                                    <i class="bi bi-heart me-1"></i>Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Produk 2: HG Strike Freedom -->
                <div class="col-lg-4 col-md-6">
                    <div class="product-card">
                        <div class="card-img-wrapper">
                            <img src="assets/HG-strikefreedom.jpg" class="card-img-top" alt="HG Strike Freedom">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">HG Strike Freedom 1/144</h5>
                            <p class="card-text">High Grade skala 1/144 dari seri Gundam SEED Destiny. Dilengkapi efek wing yang memukau.</p>
                            <p class="product-price">Rp 280.000</p>
                            <p class="product-stok">Stok: <span class="stok-value">7</span></p>
                            <div class="product-actions">
                                <button class="btn btn-beli">
                                    <i class="bi bi-cart-plus me-1"></i>Beli
                                </button>
                                <button class="btn btn-wishlist">
                                    <i class="bi bi-heart me-1"></i>Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Produk 3: HG Haze -->
                <div class="col-lg-4 col-md-6">
                    <div class="product-card">
                        <div class="card-img-wrapper">
                            <img src="assets/HG haze.jpg" class="card-img-top" alt="HG Haze">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">HG Haze 1/144</h5>
                            <p class="card-text">High Grade skala 1/144 dengan desain unik. Sempurna untuk menambah koleksi Anda.</p>
                            <p class="product-price">Rp 350.000</p>
                            <p class="product-stok">Stok: <span class="stok-value">5</span></p>
                            <div class="product-actions">
                                <button class="btn btn-beli">
                                    <i class="bi bi-cart-plus me-1"></i>Beli
                                </button>
                                <button class="btn btn-wishlist">
                                    <i class="bi bi-heart me-1"></i>Wishlist
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <footer class="footer" id="kontak">
        <div class="container">
            <div class="row g-4">
                
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <i class="bi bi-robot"></i>
                        UMKM MAKMUR
                    </div>
                    <p>
                        Toko Gundam terpercaya yang menyediakan berbagai model kit berkualitas. 
                        Kami berkomitmen memberikan produk original dengan harga terbaik untuk para penggemar Gundam di Indonesia.
                    </p>
                    <div class="footer-social">
                        <a href="javascript:void(0)" title="Instagram"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h5>Hubungi Kami</h5>
                    <ul class="footer-links footer-contact">
                        <li>
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>Jl. Contoh Alamat No. 123, Kota, Provinsi, Indonesia 12345</span>
                        </li>
                        <li>
                            <i class="bi bi-telephone-fill"></i>
                            <span>+62 812-3456-7890</span>
                        </li>
                        <li>
                            <i class="bi bi-envelope-fill"></i>
                            <span>info@umkmmakmur.com</span>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Modal Wishlist -->
    <div class="modal fade" id="wishlistModal" tabindex="-1" aria-labelledby="wishlistModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="wishlistModalLabel">
                        Daftar Wishlist Saya
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="list-group" id="wishlistItems">
                        <!-- Item wishlist akan ditampilkan di sini oleh JavaScript -->
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-danger" id="btnKosongkanWishlist">Kosongkan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Eksternal -->
    <script src="js/script.js"></script>

</body>
</html>
