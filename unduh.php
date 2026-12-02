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

$dasar_nama = preg_replace('/[^A-Za-z0-9_-]/', '_', $k['nomor_inventaris']);

// Format PDF: unduh.php?id=...&format=pdf
if (isset($_GET['format']) && $_GET['format'] === 'pdf') {
    $info = [
        'No. Inventaris'       => $k['nomor_inventaris'],
        'Judul Karya'          => $k['judul_koleksi'],
        'Seniman'              => $k['seniman'],
        'Tahun Pembuatan'      => $k['tahun_pembuatan'],
        'Tahun Perolehan'      => $k['tahun_perolehan'],
        'Kategori'             => $k['nama_kategori'],
        'Medium / Format'      => $k['medium'],
        'Ruang Pamer'          => $k['ruang_pamer'],
        'Deskripsi Kuratorial' => $k['deskripsi_kuratorial'],
    ];
    $isi_pdf = buat_pdf_metadata($k['judul_koleksi'], $info);
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $dasar_nama . '.pdf"');
    header('Content-Length: ' . strlen($isi_pdf));
    echo $isi_pdf;
    exit;
}

// Format JSON (bawaan)
$nama_berkas = $dasar_nama . '.json';
header('Content-Type: application/json; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $nama_berkas . '"');
echo json_encode($k, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
