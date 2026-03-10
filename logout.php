<?php
// ========================================
// Logout - UMKM MAKMUR
// Menghapus session dan redirect ke login
// ========================================

session_start();

// Hapus semua data session
$_SESSION = [];

// Hancurkan session
session_destroy();

// Redirect ke halaman login
header('Location: login.php');
exit;
