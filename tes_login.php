<?php
// File: tes_login.php

echo "<h1>Memulai Tes Verifikasi Inti...</h1><hr>";

// =================================================================
// 1. TES KONEKSI DATABASE
// =================================================================
echo "<h2>Tahap 1: Tes Koneksi Database</h2>";
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_absensi_madrasah'; // Pastikan ini nama database Anda
$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("<h3 style='color:red;'>HASIL: GAGAL KONEK KE DATABASE.</h3><p>Pastikan nama database ('$db') sudah benar dan server MySQL Anda berjalan.</p>");
}
echo "<p style='color:green;'><b>HASIL: SUKSES.</b> Berhasil terhubung ke database '$db'.</p>";
echo "<hr>";


// =================================================================
// 2. TES MENGAMBIL DATA USER 'admin'
// =================================================================
echo "<h2>Tahap 2: Tes Mengambil Data User 'admin'</h2>";
$query = "SELECT password FROM users WHERE username = 'admin'";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) === 1) {
    $user_data = mysqli_fetch_assoc($result);
    $password_hash_from_db = $user_data['password'];
    echo "<p style='color:green;'><b>HASIL: SUKSES.</b> User 'admin' ditemukan.</p>";
    echo "<p><b>Password Hash dari DB:</b> " . htmlspecialchars($password_hash_from_db) . "</p>";
} else {
    die("<h3 style='color:red;'>HASIL: GAGAL MENEMUKAN USER 'admin'.</h3><p>Pastikan di tabel 'users' ada baris data dengan username persis 'admin'.</p>");
}
echo "<hr>";


// =================================================================
// 3. TES FUNGSI VERIFIKASI PASSWORD PHP
// =================================================================
echo "<h2>Tahap 3: Tes Verifikasi Password</h2>";
$password_yang_diuji = 'password';
echo "<p>Mencoba memverifikasi plain text '<b>" . $password_yang_diuji . "</b>' dengan Hash dari DB...</p>";

if (password_verify($password_yang_diuji, $password_hash_from_db)) {
    echo "<h2 style='color:green;'>HASIL AKHIR: VERIFIKASI BERHASIL!</h2>";
    echo "<p>Ini artinya, dari sisi database dan fungsi PHP, semuanya bekerja dengan benar. Jika ini berhasil tapi login tetap gagal, berarti 100% masih ada masalah karakter aneh di file <b>login_proses.php</b> Anda.</p>";
} else {
    echo "<h2 style='color:red;'>HASIL AKHIR: VERIFIKASI GAGAL!</h2>";
    echo "<p>Ini sangat aneh. Ini berarti ada ketidakcocokan antara hash di database Anda dengan fungsi verifikasi PHP. Coba jalankan kembali perintah UPDATE password di phpMyAdmin untuk terakhir kalinya.</p>";
}
echo "<hr>";

?>