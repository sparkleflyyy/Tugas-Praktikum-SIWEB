<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-robot"></i>
            UMKM MAKMUR
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>
                
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>

                    <!-- Halaman Tambah Produk hanya untuk Admin -->
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('products.create') ? 'active' : '' }}" href="{{ route('products.create') }}">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Produk
                            </a>
                        </li>
                    @endif
                    
                    <!-- Tombol Wishlist dengan Badge -->
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="#" id="btnLihatWishlist" data-bs-toggle="modal" data-bs-target="#wishlistModal">
                            <i class="bi bi-heart-fill me-1"></i>Wishlist
                            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle rounded-pill" id="wishlistBadge" style="display: none;">0</span>
                        </a>
                    </li>
                @endauth

                <!-- Tombol Dark Mode -->
                <li class="nav-item d-flex align-items-center me-2">
                    <button class="btn btn-outline-light btn-sm ms-2" id="darkModeToggle">
                        <i class="bi bi-moon-fill me-1"></i><span>Dark</span>
                    </button>
                </li>

                <!-- Autentikasi / Integrasi Navbar (Auth) -->
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="bi bi-person-plus me-1"></i>Register
                        </a>
                    </li>
                @endguest

                @auth
                    <!-- Info User & Logout -->
                    <li class="nav-item d-flex align-items-center ms-2">
                        <a href="{{ route('profile.edit') }}" class="text-light text-decoration-none me-3 d-flex align-items-center">
                            @if(Auth::user()->profile_image)
                                <img src="{{ asset('storage/' . Auth::user()->profile_image) }}" alt="Avatar" class="rounded-circle me-1" style="width: 25px; height: 25px; object-fit: cover;">
                            @else
                                <i class="bi bi-person-circle me-1" style="font-size: 1.2rem;"></i>
                            @endif
                            <span>{{ Auth::user()->name }}</span>
                            <span class="badge bg-warning text-dark ms-1" style="font-size: 0.7rem;">{{ ucfirst(Auth::user()->role) }}</span>
                        </a>
                        
                        <!-- Form Logout Resmi (POST) -->
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
