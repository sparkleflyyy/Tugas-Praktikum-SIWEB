<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UMKM MAKMUR - Toko Gundam Terpercaya. Jual berbagai model kit Gundam berkualitas dengan harga terjangkau.">
    <meta name="keywords" content="Gundam, Model Kit, UMKM, Toko Gundam, Action Figure">
    <meta name="author" content="UMKM MAKMUR">
    <title>@yield('title') - UMKM MAKMUR</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Include Navbar Partial -->
    @include('layouts.navbar')

    <!-- Main Content -->
    @yield('content')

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

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- JavaScript Eksternal -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
