# UMKM MAKMUR - Toko Gundam

Website Sistem Manajemen Toko Gundam dengan fitur interaktivitas menggunakan JavaScript.

---

## Deskripsi Project

Project ini merupakan Tugas Akhir 2 mata kuliah Praktikum Sistem Informasi Berbasis Web. Website ini melanjutkan pengembangan dari Tugas Akhir 1 dengan menambahkan fungsionalitas JavaScript untuk meningkatkan interaktivitas pengguna.

---

## Struktur Folder

```
tugas-2/
├── index.html              # Halaman utama (daftar produk)
├── tambah-produk.html      # Halaman form tambah produk
├── README.md               # Dokumentasi project
├── css/
│   └── style.css           # Stylesheet utama
├── js/
│   └── script.js           # JavaScript eksternal
└── assets/
    ├── RG SINANJU.jpg
    ├── HG-strikefreedom.jpg
    ├── HG haze.jpg
    └── HG Naion.webp
```

---

## Fitur Baru (Tugas Akhir 2)

### 1. Pengelolaan Stok

Setiap produk memiliki informasi stok yang dapat berkurang secara real-time saat pengguna melakukan pembelian.

- Tombol "Beli" pada setiap card produk
- Konfirmasi sebelum pembelian
- Stok berkurang otomatis setelah konfirmasi
- Tombol menjadi disabled saat stok habis

### 2. Dark Mode / Light Mode

Toggle tema gelap dan terang yang tersimpan secara permanen.

- Tombol toggle di navbar
- State tersimpan di localStorage
- Tidak hilang saat halaman di-refresh
- Perubahan tema diterapkan ke seluruh halaman

### 3. Wishlist

Fitur menyimpan produk favorit menggunakan sessionStorage.

- Tombol "Wishlist" pada setiap card produk
- Cek duplikasi (produk tidak bisa ditambahkan dua kali)
- Data tersimpan di sessionStorage (hilang saat browser ditutup)
- Badge angka di navbar menunjukkan jumlah item

### 4. Modal Wishlist

Popup untuk menampilkan daftar produk yang sudah ditambahkan ke wishlist.

- Menggunakan Bootstrap Modal
- Menampilkan nama produk dalam list
- Tombol hapus untuk setiap item (fitur bonus)
- Tombol kosongkan untuk menghapus semua item

---

## Penjelasan Kode JavaScript

### Inisialisasi

```javascript
document.addEventListener('DOMContentLoaded', function() {
    initDarkMode();
    initStokManagement();
    initWishlist();
    updateWishlistBadge();
});
```

Event listener yang dijalankan saat DOM selesai dimuat. Memanggil semua fungsi inisialisasi untuk mengaktifkan fitur-fitur website.

---

### Fitur Dark Mode

#### initDarkMode()

Fungsi inisialisasi dark mode. Mengecek localStorage untuk preferensi tema yang tersimpan dan menambahkan event listener ke tombol toggle.

```javascript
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
```

Penjelasan:
- `localStorage.getItem('theme')` - Mengambil data tema dari localStorage
- `classList.add('dark-mode')` - Menambahkan class CSS untuk mode gelap
- `addEventListener('click', ...)` - Mendeteksi klik pada tombol

---

#### toggleDarkMode()

Fungsi untuk beralih antara dark mode dan light mode.

```javascript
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
```

Penjelasan:
- `classList.toggle()` - Menambah/menghapus class dan mengembalikan boolean
- `localStorage.setItem()` - Menyimpan preferensi ke localStorage (permanen)

---

#### updateDarkModeIcon(isDark)

Mengubah tampilan icon tombol sesuai dengan status tema aktif.

| Parameter | Tipe | Deskripsi |
|-----------|------|-----------|
| isDark | boolean | Status dark mode aktif atau tidak |

```javascript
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
```

Penjelasan:
- `querySelector()` - Memilih elemen pertama yang cocok dengan selector
- `className` - Mengatur class elemen secara langsung
- `textContent` - Mengubah teks di dalam elemen

---

### Fitur Pengelolaan Stok

#### initStokManagement()

Inisialisasi fitur stok dengan menambahkan event listener ke semua tombol beli.

```javascript
function initStokManagement() {
    const tombolBeli = document.querySelectorAll('.btn-beli');
    
    tombolBeli.forEach(function(tombol) {
        tombol.addEventListener('click', function(event) {
            event.preventDefault();
            handleBeli(this);
        });
    });
}
```

Penjelasan:
- `querySelectorAll()` - Mengambil semua elemen dengan class tertentu
- `forEach()` - Iterasi untuk setiap elemen
- `event.preventDefault()` - Mencegah aksi default browser
- `this` - Mengacu pada tombol yang diklik

---

#### handleBeli(tombol)

Menangani proses pembelian produk.

| Parameter | Tipe | Deskripsi |
|-----------|------|-----------|
| tombol | HTMLElement | Elemen tombol beli yang diklik |

```javascript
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
            
            alert(`Berhasil membeli "${namaProduk}"!\nSisa stok: ${stokSekarang}`);
        }
    } else {
        alert(`Maaf, stok "${namaProduk}" sudah habis!`);
    }
}
```

Penjelasan:
- `closest()` - Mencari elemen parent terdekat dengan selector tertentu
- `parseInt()` - Mengkonversi string ke integer
- `confirm()` - Menampilkan dialog konfirmasi (OK/Cancel)
- `disabled = true` - Menonaktifkan tombol
- `innerHTML` - Mengubah konten HTML elemen

---

### Fitur Wishlist

#### initWishlist()

Inisialisasi fitur wishlist dengan menambahkan event listener ke tombol-tombol terkait.

```javascript
function initWishlist() {
    const tombolWishlist = document.querySelectorAll('.btn-wishlist');
    
    tombolWishlist.forEach(function(tombol) {
        tombol.addEventListener('click', function(event) {
            event.preventDefault();
            handleTambahWishlist(this);
        });
    });
    
    const btnKosongkan = document.getElementById('btnKosongkanWishlist');
    if (btnKosongkan) {
        btnKosongkan.addEventListener('click', function() {
            kosongkanWishlist();
        });
    }
    
    const btnLihatWishlist = document.getElementById('btnLihatWishlist');
    if (btnLihatWishlist) {
        btnLihatWishlist.addEventListener('click', function() {
            tampilkanWishlistModal();
        });
    }
}
```

---

#### getWishlist()

Mengambil data wishlist dari sessionStorage.

| Return | Tipe | Deskripsi |
|--------|------|-----------|
| wishlist | Array | Array berisi nama-nama produk |

```javascript
function getWishlist() {
    const wishlistData = sessionStorage.getItem('wishlist');
    
    if (wishlistData) {
        return JSON.parse(wishlistData);
    } else {
        return [];
    }
}
```

Penjelasan:
- `sessionStorage.getItem()` - Mengambil data dari sessionStorage
- `JSON.parse()` - Mengkonversi string JSON ke object/array JavaScript

---

#### saveWishlist(wishlist)

Menyimpan data wishlist ke sessionStorage.

| Parameter | Tipe | Deskripsi |
|-----------|------|-----------|
| wishlist | Array | Array berisi nama-nama produk |

```javascript
function saveWishlist(wishlist) {
    sessionStorage.setItem('wishlist', JSON.stringify(wishlist));
}
```

Penjelasan:
- `sessionStorage.setItem()` - Menyimpan data ke sessionStorage
- `JSON.stringify()` - Mengkonversi object/array ke string JSON

---

#### handleTambahWishlist(tombol)

Menangani penambahan produk ke wishlist dengan pengecekan duplikasi.

| Parameter | Tipe | Deskripsi |
|-----------|------|-----------|
| tombol | HTMLElement | Elemen tombol wishlist yang diklik |

```javascript
function handleTambahWishlist(tombol) {
    const card = tombol.closest('.product-card');
    const namaProduk = card.querySelector('.card-title').textContent;
    const wishlist = getWishlist();
    
    if (wishlist.includes(namaProduk)) {
        alert(`"${namaProduk}" sudah ada di Wishlist Anda.`);
    } else {
        wishlist.push(namaProduk);
        saveWishlist(wishlist);
        updateWishlistBadge();
        alert(`"${namaProduk}" berhasil ditambahkan ke Wishlist!`);
    }
}
```

Penjelasan:
- `includes()` - Mengecek apakah array mengandung nilai tertentu
- `push()` - Menambahkan item baru ke akhir array

---

#### updateWishlistBadge()

Memperbarui badge angka di navbar sesuai jumlah item wishlist.

```javascript
function updateWishlistBadge() {
    const badge = document.getElementById('wishlistBadge');
    
    if (badge) {
        const wishlist = getWishlist();
        const jumlah = wishlist.length;
        
        badge.textContent = jumlah;
        
        if (jumlah === 0) {
            badge.style.display = 'none';
        } else {
            badge.style.display = 'inline-block';
        }
    }
}
```

Penjelasan:
- `length` - Properti untuk mendapatkan panjang array
- `style.display` - Mengatur CSS display secara langsung

---

#### tampilkanWishlistModal()

Menampilkan daftar wishlist di dalam modal Bootstrap.

```javascript
function tampilkanWishlistModal() {
    const wishlistContainer = document.getElementById('wishlistItems');
    const wishlist = getWishlist();
    
    wishlistContainer.innerHTML = '';
    
    if (wishlist.length === 0) {
        const emptyMessage = document.createElement('li');
        emptyMessage.className = 'list-group-item text-center text-muted';
        emptyMessage.innerHTML = '<i class="bi bi-inbox me-2"></i>Wishlist Anda masih kosong.';
        wishlistContainer.appendChild(emptyMessage);
    } else {
        wishlist.forEach(function(namaProduk, index) {
            const listItem = document.createElement('li');
            listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
            
            const namaSpan = document.createElement('span');
            namaSpan.textContent = namaProduk;
            
            const btnHapus = document.createElement('button');
            btnHapus.className = 'btn btn-sm btn-outline-danger';
            btnHapus.innerHTML = '<i class="bi bi-trash"></i>';
            
            btnHapus.addEventListener('click', function() {
                hapusItemWishlist(index);
            });
            
            listItem.appendChild(namaSpan);
            listItem.appendChild(btnHapus);
            wishlistContainer.appendChild(listItem);
        });
    }
}
```

Penjelasan:
- `document.createElement()` - Membuat elemen HTML baru
- `appendChild()` - Menambahkan elemen sebagai child
- `forEach(callback, index)` - Iterasi dengan akses ke index

---

#### hapusItemWishlist(index)

Menghapus item spesifik dari wishlist berdasarkan index.

| Parameter | Tipe | Deskripsi |
|-----------|------|-----------|
| index | number | Posisi item dalam array |

```javascript
function hapusItemWishlist(index) {
    const wishlist = getWishlist();
    const namaProduk = wishlist[index];
    
    const konfirmasi = confirm(`Hapus "${namaProduk}" dari Wishlist?`);
    
    if (konfirmasi) {
        wishlist.splice(index, 1);
        saveWishlist(wishlist);
        updateWishlistBadge();
        tampilkanWishlistModal();
    }
}
```

Penjelasan:
- `splice(index, 1)` - Menghapus 1 item pada posisi index tertentu

---

#### kosongkanWishlist()

Menghapus semua item dari wishlist.

```javascript
function kosongkanWishlist() {
    const wishlist = getWishlist();
    
    if (wishlist.length === 0) {
        alert('Wishlist sudah kosong.');
        return;
    }
    
    const konfirmasi = confirm('Apakah Anda yakin ingin mengosongkan Wishlist?');
    
    if (konfirmasi) {
        sessionStorage.removeItem('wishlist');
        updateWishlistBadge();
        tampilkanWishlistModal();
        alert('Wishlist berhasil dikosongkan.');
    }
}
```

Penjelasan:
- `sessionStorage.removeItem()` - Menghapus item dari sessionStorage
- `return` - Menghentikan eksekusi fungsi

---

## Web Storage

### localStorage vs sessionStorage

| Fitur | localStorage | sessionStorage |
|-------|--------------|----------------|
| Durasi | Permanen (tidak hilang) | Sementara (hilang saat tab ditutup) |
| Penggunaan | Dark Mode | Wishlist |
| Scope | Semua tab | Tab aktif saja |

---

## Teknologi yang Digunakan

- HTML5
- CSS3 (Custom Properties / CSS Variables)
- JavaScript (Vanilla JS / ES6+)
- Bootstrap 5.3.2
- Bootstrap Icons 1.11.1

---

## Cara Menjalankan

1. Download atau clone repository ini
2. Buka file `index.html` di browser
3. Atau gunakan Live Server di VS Code

---

## Ketentuan Teknis

- Menggunakan JavaScript eksternal (file terpisah)
- Menggunakan `let` dan `const` (tidak menggunakan `var`)
- Tidak menggunakan innerHTML dengan string concatenation panjang
- Setiap fungsi dilengkapi dengan komentar penjelasan

---

## Author

UMKM MAKMUR - Praktikum Sistem Informasi Berbasis Web
