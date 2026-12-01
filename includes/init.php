<?php
// ============================================================
// init.php - dimuat paling awal oleh SETIAP halaman
// (session dan fungsi bantu). Koneksi database dimuat terpisah
// oleh halaman yang membutuhkannya: include_once 'service/database.php';
// ============================================================
session_start();

// Akun Kurator (prototipe). Pada tahap berikutnya dipindah ke database
// dan kata sandi disimpan dengan password_hash().
define('KURATOR_USER', 'kurator');
define('KURATOR_PASS', 'santara123');

require_once __DIR__ . '/functions.php';
