<?php
// ========================================
// Auth Handler - UMKM MAKMUR
// Proses autentikasi login
// Validasi username & password (hardcode)
// Menyimpan session dan cookies
// ========================================

session_start();

// Data login (hardcode)
const VALID_USERNAME = 'admin';
const VALID_PASSWORD = 'admin123';

// Cek apakah form sudah disubmit via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil data dari form
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = isset($_POST['remember_me']);

    // Validasi: cek apakah field kosong
    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = 'Username dan password tidak boleh kosong.';
        header('Location: login.php');
        exit;
    }

    // Validasi: cek kecocokan username dan password
    if ($username === VALID_USERNAME && $password === VALID_PASSWORD) {

        // Login berhasil - Simpan data ke session
        $_SESSION['is_logged_in'] = true;
        $_SESSION['username'] = $username;

        // Jika Remember Me dicentang, simpan username ke cookies
        if ($remember) {
            // Cookie berlaku selama 30 hari
            setcookie('remember_username', $username, time() + (30 * 24 * 60 * 60), '/');
        } else {
            // Hapus cookie jika tidak dicentang
            setcookie('remember_username', '', time() - 3600, '/');
        }

        // Redirect ke halaman utama
        header('Location: index.php');
        exit;

    } else {
        // Login gagal - Tampilkan pesan error menggunakan session
        $_SESSION['login_error'] = 'Username atau password salah. Silakan coba lagi.';
        header('Location: login.php');
        exit;
    }

} else {
    // Jika bukan POST, redirect ke login
    header('Location: login.php');
    exit;
}
