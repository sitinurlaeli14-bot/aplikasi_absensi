<?php
// file: index.php

// Memanggil header.php
// Pengecekan session dan koneksi database sudah ada di dalam header
require_once 'templates/header.php';

// Memanggil sidebar.php (menu navigasi)
require_once 'templates/sidebar.php';

// Memanggil topbar.php (navigasi atas)
require_once 'templates/topbar.php';
?>

<div class="container">
    <div class="page-inner">
        <?php
        // Sistem routing sederhana
        $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
        $file = "pages/" . $page . ".php";

        if (file_exists($file)) {
            require_once $file;
        } else {
            // Jika file tidak ditemukan, tampilkan halaman 404
            echo '<div class="card"><div class="card-body text-center"><h1>404</h1><p>Halaman tidak ditemukan.</p></div></div>';
        }
        ?>
    </div>
</div>
<?php
// Memanggil footer.php
require_once 'templates/footer.php';
?>