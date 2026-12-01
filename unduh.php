<?php
// Unduh metadata satu koleksi dalam format JSON (fitur #4 pada Tugas 4)
require_once __DIR__ . '/includes/init.php';

$id = isset($_GET['id']) ? (string)$_GET['id'] : '';
include_once 'service/database.php';
$k  = cari_by_inv($koneksi, $id);

if ($k === null) {
    http_response_code(404);
    echo 'Koleksi tidak ditemukan.';
    exit;
}

$nama_berkas = preg_replace('/[^A-Za-z0-9_-]/', '_', $k['nomor_inventaris']) . '.json';
header('Content-Type: application/json; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $nama_berkas . '"');
echo json_encode($k, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
