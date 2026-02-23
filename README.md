# UMKM MAKMUR — Sistem Manajemen Produk Gundam

Tugas Praktikum mata kuliah **ISB-310 SIWEB** — Sistem Manajemen Produk berbasis HTML, CSS, dan Bootstrap 5.

---

## Deskripsi

**UMKM MAKMUR** adalah sistem manajemen produk sederhana untuk toko Gundam. Website ini dirancang untuk mengelola dan menampilkan data produk model kit Gundam dengan tampilan yang modern, responsif, dan mobile-friendly.

---

## Struktur Folder

```
tugas-1/
│
├── index.html            ← Halaman utama (Beranda & Koleksi Produk)
├── tambah-produk.html    ← Halaman form tambah produk
├── README.md             ← Dokumentasi project
│
├── css/
│   └── style.css         ← Custom stylesheet (tema Navy-Red-Gold)
│
└── assets/
    ├── RG SINANJU.jpg
    ├── HG-strikefreedom.jpg
    ├── HG haze.jpg
    └── HG Naion.webp
```

---

## Halaman

| Halaman | File | Deskripsi |
|---|---|---|
| Beranda | `index.html` | Hero section + koleksi card produk Gundam |
| Tambah Produk | `tambah-produk.html` | Form input data produk baru |

---

## Fitur

- **Navbar** — Menu navigasi responsif (Beranda, Produk, Kontak, Tambah Produk)
- **Hero Section** — Judul dan deskripsi sistem UMKM MAKMUR
- **Section Produk** — 4 card produk Gundam dengan gambar, nama, harga, dan tombol Lihat Detail
- **Form Tambah Produk** — Input Nama Produk, Harga, Deskripsi, dan Upload Gambar
- **Footer** — Informasi kontak, menu navigasi, dan kategori produk
- **Scroll ke Kontak** — Klik menu Kontak langsung diarahkan ke footer

---

## Teknologi

| Teknologi | Versi | Keterangan |
|---|---|---|
| HTML | HTML5 | Struktur halaman |
| CSS | CSS3 | Custom styling eksternal |
| Bootstrap | 5.3.2 (CDN) | Framework CSS responsif |
| Bootstrap Icons | 1.11.1 (CDN) | Ikon UI |

---

## Tema Warna

| Nama | Hex | Penggunaan |
|---|---|---|
| Dark Navy | `#0d1b2a` | Navbar, Footer |
| Navy Blue | `#1a237e` | Warna primary, Tombol |
| Crimson Red | `#d32f2f` | Aksen, Badge, Harga |
| Gold | `#ffc107` | Highlight, Judul footer |
| Light Gray | `#f5f5f5` | Background halaman |

---

## Responsive Design

| Breakpoint | Ukuran Layar |
|---|---|
| Mobile | < 576px |
| Tablet | 576px — 991px |
| Desktop | >= 992px |

---

## Cara Menjalankan

1. Clone repository:
   ```bash
   git clone https://github.com/sparkleflyyy/Tugas-Praktikum-SIWEB.git
   ```
2. Masuk ke folder tugas:
   ```bash
   cd Tugas-Praktikum-SIWEB/tugas-1
   ```
3. Buka `index.html` di browser atau gunakan Live Server di VS Code.

---

## Informasi

| | |
|---|---|
| Mata Kuliah | Praktikum ISB-310 SIWEB |
| Tugas | Tugas 1 — HTML & CSS Dasar |
| Tema | Sistem Manajemen Produk UMKM |
