<?php
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';
wajib_login();

// Hapus hanya lewat POST + token CSRF (bukan link GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('error', 'Permintaan hapus tidak valid.');
    header('Location: kurator.php');
    exit;
}

$id    = isset($_POST['id']) ? (string)$_POST['id'] : '';
$karya = cari_by_inv($koneksi, $id);

if ($karya === null) {
    set_flash('error', 'Karya tidak ditemukan.');
} else {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM koleksi_karya WHERE nomor_inventaris = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 's', $id);
        if (mysqli_stmt_execute($stmt)) {
            hapus_gambar_jika_tidak_dipakai($koneksi, $karya['file_gambar']);   // buang foto bila tidak dipakai lagi
            set_flash('sukses', 'Karya "' . $karya['judul_koleksi'] . '" berhasil dihapus.');
        } else {
            set_flash('error', 'Gagal menghapus data.');
        }
        mysqli_stmt_close($stmt);
    } else {
        set_flash('error', 'Gagal menyiapkan kueri hapus.');
    }
}
header('Location: kurator.php');
exit;
