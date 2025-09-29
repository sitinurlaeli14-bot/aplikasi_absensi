<?php
// file: login.php
session_start();

// Jika pengguna sudah login, arahkan ke halaman dashboard
if (isset($_SESSION['id_user'])) {
    header('Location: index.php?page=dashboard');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login - Aplikasi Absensi Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <style>
        body {
            background-color: #f4f5f8;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .login-card .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-card .logo img {
            width: 100px;
        }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="logo">
            <img src="assets/img/kaiadmin/logo_light.svg" alt="logo">
        </div>
        <h3 class="text-center mb-4">Silahkan Login</h3>

        <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
            <div class="alert alert-danger" role="alert">
                Username atau password salah!
            </div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] == 'nonaktif'): ?>
            <div class="alert alert-warning" role="alert">
                Akun Anda dinonaktifkan. Hubungi Administrator.
            </div>
        <?php endif; ?>

        <form action="pages/auth/login_proses.php" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="d-grid">
                <button type="submit" name="login" class="btn btn-primary">Login</button>
            </div>
        </form>
    </div>
    <script src="assets/js/core/bootstrap.min.js"></script>
</body>
</html>