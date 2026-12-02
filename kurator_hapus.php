<?php
// kurator_hapus.php - hapus karya.
// GET  : halaman konfirmasi (pengganti kotak dialog konfirmasi).
// POST : eksekusi DELETE setelah kurator menekan "Ya, Hapus Karya".
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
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
}

// ---- GET: halaman konfirmasi ----
$id    = isset($_GET['id']) ? (string)$_GET['id'] : '';
$karya = cari_by_inv($koneksi, $id);
if ($karya === null) {
    set_flash('error', 'Karya yang akan dihapus tidak ditemukan.');
    header('Location: kurator.php');
    exit;
}

$judul_halaman = 'Konfirmasi Hapus Karya';
$menu_aktif    = 'kurator';
include 'layout/header.php';
?>
    <section class="form-container">
        <h2>Konfirmasi Hapus Karya</h2>
        <p>Anda akan menghapus karya berikut. Tindakan ini tidak dapat dibatalkan.</p>
        <table>
            <tr><th>No. Inventaris</th><td><?= e($karya['nomor_inventaris']) ?></td></tr>
            <tr><th>Judul Karya</th><td><?= e($karya['judul_koleksi']) ?></td></tr>
            <tr><th>Seniman</th><td><?= e($karya['seniman']) ?></td></tr>
        </table>
        <form method="POST" action="kurator_hapus.php">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= e($karya['nomor_inventaris']) ?>">
            <div class="aksi-konfirmasi">
                <button type="submit" class="btn-bahaya">Ya, Hapus Karya</button>
                <a href="kurator.php">Batal</a>
            </div>
        </form>
    </section>
<?php include 'layout/footer.php'; ?>
