<?php
// ========================================
// Login Page - UMKM MAKMUR
// Halaman login dengan form username & password
// Fitur: Remember Me (Cookies), Bootstrap Alert
// ========================================

session_start();

// Jika sudah login, redirect ke halaman utama
if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true) {
    header('Location: index.php');
    exit;
}

// Cek apakah ada cookie remember me
$remembered_username = '';
if (isset($_COOKIE['remember_username'])) {
    $remembered_username = $_COOKIE['remember_username'];
}

// Ambil pesan error jika ada
$error_message = '';
if (isset($_SESSION['login_error'])) {
    $error_message = $_SESSION['login_error'];
    unset($_SESSION['login_error']); // Hapus setelah ditampilkan
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login - UMKM MAKMUR Toko Gundam Terpercaya">
    <title>Login - UMKM MAKMUR</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">

    <!-- Login Container -->
    <div class="login-wrapper">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-100">
                <div class="col-lg-5 col-md-7 col-sm-10">

                    <div class="login-card">
                        <!-- Header -->
                        <div class="login-header text-center">
                            <div class="login-logo">
                                <i class="bi bi-robot"></i>
                            </div>
                            <h2>UMKM MAKMUR</h2>
                            <p>Silakan login untuk mengakses sistem</p>
                        </div>

                        <!-- Alert Error (Bootstrap Alert, bukan JS alert) -->
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <?php echo htmlspecialchars($error_message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Form Login -->
                        <form action="auth.php" method="POST">
                            <!-- Username -->
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="bi bi-person-fill me-1"></i>Username
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="username" 
                                    name="username"
                                    placeholder="Masukkan username"
                                    value="<?php echo htmlspecialchars($remembered_username); ?>"
                                    required
                                >
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock-fill me-1"></i>Password
                                </label>
                                <input 
                                    type="password" 
                                    class="form-control" 
                                    id="password" 
                                    name="password"
                                    placeholder="Masukkan password"
                                    required
                                >
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4 form-check">
                                <input 
                                    type="checkbox" 
                                    class="form-check-input" 
                                    id="rememberMe" 
                                    name="remember_me"
                                    <?php echo (!empty($remembered_username)) ? 'checked' : ''; ?>
                                >
                                <label class="form-check-label" for="rememberMe">
                                    Remember Me
                                </label>
                            </div>

                            <!-- Tombol Login -->
                            <button type="submit" class="btn btn-login w-100">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </button>
                        </form>

                        <!-- Info Akun -->
                        <div class="login-info mt-4">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Demo: username <strong>admin</strong> | password <strong>admin123</strong>
                            </small>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
