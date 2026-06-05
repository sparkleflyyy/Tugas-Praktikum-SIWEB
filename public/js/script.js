
document.addEventListener('DOMContentLoaded', function() {
    initDarkMode();
    initStokManagement();
    initWishlist();
    updateWishlistBadge();
});


function initDarkMode() {
    const toggleBtn = document.getElementById('darkModeToggle');
    
    const savedTheme = localStorage.getItem('theme');
    
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        updateDarkModeIcon(true);
    }
    
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            toggleDarkMode();
        });
    }
}

function toggleDarkMode() {
    const body = document.body;
    const isDarkMode = body.classList.toggle('dark-mode');
    
    if (isDarkMode) {
        localStorage.setItem('theme', 'dark');
    } else {
        localStorage.setItem('theme', 'light');
    }
    
    updateDarkModeIcon(isDarkMode);
}

/**
 * Update icon tombol dark mode sesuai state
 * @param {boolean} isDark - Status dark mode aktif atau tidak
 */
function updateDarkModeIcon(isDark) {
    const toggleBtn = document.getElementById('darkModeToggle');
    if (toggleBtn) {
        const icon = toggleBtn.querySelector('i');
        const text = toggleBtn.querySelector('span');
        
        if (isDark) {
            icon.className = 'bi bi-sun-fill me-1';
            if (text) text.textContent = 'Light';
        } else {
            icon.className = 'bi bi-moon-fill me-1';
            if (text) text.textContent = 'Dark';
        }
    }
}

function initStokManagement() {
    const tombolBeli = document.querySelectorAll('.btn-beli');
    
    tombolBeli.forEach(function(tombol) {
        tombol.addEventListener('click', function(event) {
            event.preventDefault();
            handleBeli(this);
        });
    });
}

/**
 * Handle aksi pembelian
 * Mengurangi stok secara real-time dan menampilkan konfirmasi
 * @param {HTMLElement} tombol - Tombol beli yang diklik
 */
function handleBeli(tombol) {
    const card = tombol.closest('.product-card');
    
    const stokElement = card.querySelector('.stok-value');
    const namaProduk = card.querySelector('.card-title').textContent;
    
    let stokSekarang = parseInt(stokElement.textContent);
    
    if (stokSekarang > 0) {
        const konfirmasi = confirm(`Apakah Anda yakin ingin membeli "${namaProduk}"?`);
        
        if (konfirmasi) {
            stokSekarang -= 1;
            stokElement.textContent = stokSekarang;
            
            if (stokSekarang === 0) {
                stokElement.classList.add('stok-habis');
                tombol.disabled = true;
                tombol.innerHTML = '<i class="bi bi-x-circle me-1"></i>Habis';
                tombol.classList.add('btn-disabled');
            }
            
            // Tampilkan alert sukses
            alert(`Berhasil membeli "${namaProduk}"!\nSisa stok: ${stokSekarang}`);
        }
    } else {
        // Stok habis
        alert(`Maaf, stok "${namaProduk}" sudah habis!`);
    }
}


function initWishlist() {
    // Event listener untuk tombol tambah ke wishlist
    const tombolWishlist = document.querySelectorAll('.btn-wishlist');
    
    tombolWishlist.forEach(function(tombol) {
        tombol.addEventListener('click', function(event) {
            event.preventDefault();
            handleTambahWishlist(this);
        });
    });
    
    // Event listener untuk tombol kosongkan wishlist
    const btnKosongkan = document.getElementById('btnKosongkanWishlist');
    if (btnKosongkan) {
        btnKosongkan.addEventListener('click', function() {
            kosongkanWishlist();
        });
    }
    
    // Event listener untuk tombol lihat wishlist di navbar
    const btnLihatWishlist = document.getElementById('btnLihatWishlist');
    if (btnLihatWishlist) {
        btnLihatWishlist.addEventListener('click', function() {
            tampilkanWishlistModal();
        });
    }
}

/**
 * Ambil daftar wishlist dari sessionStorage
 * @returns {Array} Array berisi nama-nama produk di wishlist
 */
function getWishlist() {
    const wishlistData = sessionStorage.getItem('wishlist');
    
    // Jika ada data, parse dari JSON. Jika tidak, kembalikan array kosong
    if (wishlistData) {
        return JSON.parse(wishlistData);
    } else {
        return [];
    }
}

/**
 * Simpan wishlist ke sessionStorage
 * @param {Array} wishlist - Array berisi nama-nama produk
 */
function saveWishlist(wishlist) {
    sessionStorage.setItem('wishlist', JSON.stringify(wishlist));
}

/**
 * Handle penambahan item ke wishlist
 * @param {HTMLElement} tombol - Tombol wishlist yang diklik
 */
function handleTambahWishlist(tombol) {
    // Ambil nama produk dari card
    const card = tombol.closest('.product-card');
    const namaProduk = card.querySelector('.card-title').textContent;
    
    // Ambil wishlist saat ini
    const wishlist = getWishlist();
    
    // Cek apakah produk sudah ada di wishlist
    if (wishlist.includes(namaProduk)) {
        // Produk sudah ada
        alert(`"${namaProduk}" sudah ada di Wishlist Anda.`);
    } else {
        // Tambahkan ke wishlist
        wishlist.push(namaProduk);
        saveWishlist(wishlist);
        
        // Update badge
        updateWishlistBadge();
        
        // Tampilkan konfirmasi
        alert(`"${namaProduk}" berhasil ditambahkan ke Wishlist!`);
    }
}

/**
 * Update badge jumlah item di wishlist (di navbar)
 */
function updateWishlistBadge() {
    const badge = document.getElementById('wishlistBadge');
    
    if (badge) {
        const wishlist = getWishlist();
        const jumlah = wishlist.length;
        
        // Update teks badge
        badge.textContent = jumlah;
        
        // Sembunyikan badge jika wishlist kosong
        if (jumlah === 0) {
            badge.style.display = 'none';
        } else {
            badge.style.display = 'inline-block';
        }
    }
}

/**
 * Tampilkan daftar wishlist di dalam modal
 */
function tampilkanWishlistModal() {
    const wishlistContainer = document.getElementById('wishlistItems');
    const wishlist = getWishlist();
    
    // Kosongkan container terlebih dahulu
    wishlistContainer.innerHTML = '';
    
    if (wishlist.length === 0) {
        // Wishlist kosong
        const emptyMessage = document.createElement('li');
        emptyMessage.className = 'list-group-item text-center text-muted';
        emptyMessage.innerHTML = '<i class="bi bi-inbox me-2"></i>Wishlist Anda masih kosong.';
        wishlistContainer.appendChild(emptyMessage);
    } else {
        // Tampilkan setiap item
        wishlist.forEach(function(namaProduk, index) {
            const listItem = document.createElement('li');
            listItem.className = 'list-group-item d-flex justify-content-between align-items-center wishlist-item';
            
            // Nama produk
            const namaSpan = document.createElement('span');
            namaSpan.textContent = namaProduk;
            
            // Tombol hapus (BONUS FITUR)
            const btnHapus = document.createElement('button');
            btnHapus.className = 'btn btn-sm btn-outline-danger btn-hapus-wishlist';
            btnHapus.innerHTML = '<i class="bi bi-trash"></i>';
            btnHapus.title = 'Hapus dari Wishlist';
            btnHapus.setAttribute('data-index', index);
            
            // Event listener untuk hapus item spesifik
            btnHapus.addEventListener('click', function() {
                hapusItemWishlist(index);
            });
            
            listItem.appendChild(namaSpan);
            listItem.appendChild(btnHapus);
            wishlistContainer.appendChild(listItem);
        });
    }
}

/**
 * 
 * @param {number} index 
 */
function hapusItemWishlist(index) {
    const wishlist = getWishlist();
    const namaProduk = wishlist[index];
    
    // Konfirmasi penghapusan
    const konfirmasi = confirm(`Hapus "${namaProduk}" dari Wishlist?`);
    
    if (konfirmasi) {
        // Hapus item dari array
        wishlist.splice(index, 1);
        
        // Simpan kembali ke sessionStorage
        saveWishlist(wishlist);
        
        // Update tampilan
        updateWishlistBadge();
        tampilkanWishlistModal();
    }
}

/**
 * Kosongkan semua item di wishlist
 */
function kosongkanWishlist() {
    const wishlist = getWishlist();
    
    if (wishlist.length === 0) {
        alert('Wishlist sudah kosong.');
        return;
    }
    
    // Konfirmasi pengosongan
    const konfirmasi = confirm('Apakah Anda yakin ingin mengosongkan Wishlist?');
    
    if (konfirmasi) {
        // Hapus data dari sessionStorage
        sessionStorage.removeItem('wishlist');
        
        // Update tampilan
        updateWishlistBadge();
        tampilkanWishlistModal();
        
        alert('Wishlist berhasil dikosongkan.');
    }
}
