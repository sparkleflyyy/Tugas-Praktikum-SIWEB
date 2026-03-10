<?php
// ========================================
// Halaman Tambah Produk - UMKM MAKMUR
// Proteksi: Hanya bisa diakses setelah login
// ========================================
require_once 'cek_login.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tambah Produk Baru - UMKM MAKMUR. Form untuk menambahkan produk Gundam baru ke dalam sistem.">
    <meta name="keywords" content="Tambah Produk, Gundam, UMKM, Form Input">
    <meta name="author" content="UMKM MAKMUR">
    <title>Tambah Produk - UMKM MAKMUR</title>
    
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
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#produk">
                            <i class="bi bi-box-seam me-1"></i>Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#kontak">
                            <i class="bi bi-envelope me-1"></i>Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="tambah-produk.php">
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

    <section class="page-header">
        <div class="container">
            <h1>Tambah Produk Baru</h1>
            <p>Tambahkan produk Gundam baru ke dalam sistem manajemen</p>
        </div>
    </section>

    <nav class="breadcrumb-nav" aria-label="breadcrumb">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house-door me-1"></i>Beranda</a></li>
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

                        <form action="#" method="post">
                            
                            <div class="mb-4">
                                <label for="namaProduk" class="form-label">
                                    <i class="bi bi-tag me-1"></i>Nama Produk
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="namaProduk" 
                                    name="namaProduk"
                                    placeholder="Contoh: RX-78-2 Gundam HG 1/144"
                                    required
                                >
                            </div>

                            <div class="mb-4">
                                <label for="hargaProduk" class="form-label">
                                    <i class="bi bi-currency-dollar me-1"></i>Harga Produk <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">Rp</span>
                                    <input 
                                        type="number" 
                                        class="form-control" 
                                        id="hargaProduk" 
                                        name="hargaProduk"
                                        placeholder="Contoh: 250000"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="deskripsiProduk" class="form-label">
                                    <i class="bi bi-card-text me-1"></i>Deskripsi Produk <span class="text-danger">*</span>
                                </label>
                                <textarea 
                                    class="form-control" 
                                    id="deskripsiProduk" 
                                    name="deskripsiProduk"
                                    rows="4"
                                    placeholder="Contoh: Model kit High Grade skala 1/144 dari seri Mobile Suit Gundam original. Cocok untuk pemula dengan tingkat kesulitan rendah."
                                    required
                                ></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="gambarProduk" class="form-label">
                                    <i class="bi bi-image me-1"></i>Gambar Produk <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="file" 
                                    class="form-control" 
                                    id="gambarProduk" 
                                    name="gambarProduk"
                                    accept="image/jpeg, image/png, image/jpg, image/webp"
                                    required
                                >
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

    <!-- Footer -->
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
