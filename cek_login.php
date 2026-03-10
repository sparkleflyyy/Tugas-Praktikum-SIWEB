<?php
// ========================================
// Cek Login - UMKM MAKMUR
// File proteksi halaman (guard/middleware)
// Include file ini di setiap halaman yang
// membutuhkan autentikasi
// ========================================

session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    // Belum login - redirect ke halaman login
    header('Location: login.php');
    exit;
}
