<?php
require_once 'config/koneksi.php';

// Pastikan hanya user dengan level 'guru' yang bisa mengakses
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'guru') {
    header('Location: login.php');
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Dashboard Guru - Aplikasi Absensi Digital</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["assets/css/fonts.min.css"],
            },
            active: function() {
                sessionStorage.fonts = true;
            },
        });
    </script>
</head>
<body>
    <div class="wrapper">
        <?php include 'templates/guru_sidebar.php'; ?>

        <div class="main-panel">
            <?php include 'templates/guru_topbar.php'; ?>

            <div class="container">
                <div class="page-inner">
                    <?php
                    // Router sederhana untuk halaman guru
                    $allowed_pages = ['dashboard', 'absensi', 'rekap_absen', 'profil']; // Daftar halaman yg boleh diakses guru
                    if (in_array($page, $allowed_pages) && file_exists("pages/guru_pages/$page.php")) {
                        require_once "pages/guru_pages/$page.php";
                    } else {
                        require_once "pages/guru_pages/dashboard.php"; // Halaman default jika tidak ditemukan
                    }
                    ?>
                </div>
            </div>

            <?php include 'templates/footer.php'; ?>
        </div>
    </div>
    </body>
</html>