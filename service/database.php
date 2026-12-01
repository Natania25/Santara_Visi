<?php
// ============================================================
// service/database.php - Modul koneksi basis data terpusat
// Dipanggil oleh setiap halaman yang membutuhkan data MySQL:
//     include_once 'service/database.php';
// ============================================================

// Kredensial server MySQL (XAMPP default)
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_santaravisi';

// Nonaktifkan mode exception mysqli (default PHP 8.1+) agar kesalahan
// koneksi dapat ditangani dengan mysqli_connect_error() di bawah.
mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Penanganan kesalahan koneksi
if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// Gunakan UTF-8 agar karakter khusus tersimpan dan tampil dengan benar
mysqli_set_charset($koneksi, 'utf8mb4');
