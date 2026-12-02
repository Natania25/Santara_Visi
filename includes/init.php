<?php
// ============================================================
// init.php - dimuat paling awal oleh SETIAP halaman
// (session dan fungsi bantu). Koneksi database dimuat terpisah
// oleh halaman yang membutuhkannya: include_once 'service/database.php';
// ============================================================
session_start();

// Memuat konfigurasi akun Kurator
require_once __DIR__ . '/kurator_config.php';

require_once __DIR__ . '/functions.php';
