<?php
// kurator_form.php - mengubah (UPDATE) data karya yang sudah ada di MySQL.
// Penambahan karya baru ada di tambah_koleksi.php.
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';
wajib_login();

$id_edit = isset($_GET['id']) ? (string)$_GET['id'] : '';
$karya   = ($id_edit !== '') ? cari_by_inv($koneksi, $id_edit) : null;

if ($karya === null) {
    set_flash('error', 'Data karya yang akan diedit tidak ditemukan.');
    header('Location: kurator.php');
    exit;
}

$kategori = daftar_kategori($koneksi);
$errors   = [];
$gambar_saat_ini = (string)$karya['file_gambar'];   // foto yang sedang dipakai

// Cocokkan id kategori dari hasil JOIN untuk nilai awal pilihan kategori
$karya['id_kategori_koleksi'] = (int)array_search($karya['nama_kategori'], $kategori, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST) && isset($_SERVER['CONTENT_LENGTH']) && (int)$_SERVER['CONTENT_LENGTH'] > 0) {
        $errors[] = 'Ukuran data yang dikirim melebihi batas server. Gunakan foto yang lebih kecil.';
    } elseif (!csrf_valid()) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    }

    $input = [
        'nomor_inventaris'    => $karya['nomor_inventaris'],   // kunci, tidak diubah
        'judul_koleksi'       => trim(isset($_POST['judul_koleksi']) ? $_POST['judul_koleksi'] : ''),
        'seniman'             => trim(isset($_POST['seniman']) ? $_POST['seniman'] : ''),
        'tahun_pembuatan'     => trim(isset($_POST['tahun_pembuatan']) ? $_POST['tahun_pembuatan'] : ''),
        'tahun_perolehan'     => trim(isset($_POST['tahun_perolehan']) ? $_POST['tahun_perolehan'] : ''),
        'id_kategori_koleksi' => trim(isset($_POST['id_kategori_koleksi']) ? $_POST['id_kategori_koleksi'] : ''),
        'medium'              => trim(isset($_POST['medium']) ? $_POST['medium'] : ''),
        'ruang_pamer'         => trim(isset($_POST['ruang_pamer']) ? $_POST['ruang_pamer'] : ''),
        'deskripsi_kuratorial' => trim(isset($_POST['deskripsi_kuratorial']) ? $_POST['deskripsi_kuratorial'] : ''),
    ];

    $errors = array_merge($errors, validasi_koleksi($koneksi, $input, 'edit'));

    // Foto baru (opsional): bila tidak dipilih, foto lama dipertahankan
    $nama_gambar = null;
    if (count($errors) === 0) {
        list($nama_gambar, $err_gambar) = proses_unggah_gambar(isset($_FILES['file_gambar']) ? $_FILES['file_gambar'] : null, $input['nomor_inventaris']);
        if ($err_gambar !== null) {
            $errors[] = $err_gambar;
        }
    }

    if (count($errors) === 0) {
        $tahun_pembuatan = (int)$input['tahun_pembuatan'];
        $tahun_perolehan = (int)$input['tahun_perolehan'];
        $id_kategori     = (int)$input['id_kategori_koleksi'];
        $deskripsi       = ($input['deskripsi_kuratorial'] === '') ? null : $input['deskripsi_kuratorial'];

        $sql  = "UPDATE koleksi_karya
                 SET judul_koleksi = ?, seniman = ?, tahun_pembuatan = ?, tahun_perolehan = ?,
                     id_kategori_koleksi = ?, medium = ?, ruang_pamer = ?, deskripsi_kuratorial = ?,
                     file_gambar = COALESCE(?, file_gambar)
                 WHERE nomor_inventaris = ?";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssiiisssss',
                $input['judul_koleksi'], $input['seniman'], $tahun_pembuatan, $tahun_perolehan,
                $id_kategori, $input['medium'], $input['ruang_pamer'], $deskripsi,
                $nama_gambar, $input['nomor_inventaris']);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                if ($nama_gambar !== null) {
                    hapus_gambar_jika_tidak_dipakai($koneksi, $gambar_saat_ini);   // buang foto lama
                }
                set_flash('sukses', 'Data karya "' . $input['judul_koleksi'] . '" berhasil diperbarui.');
                header('Location: kurator.php');
                exit;
            }
            $errors[] = 'Gagal memperbarui data di database.';
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = 'Gagal menyiapkan kueri ubah.';
        }
        // Ubah gagal: buang foto baru yang sempat terunggah
        if ($nama_gambar !== null && is_file(FOLDER_GAMBAR . $nama_gambar)) {
            @unlink(FOLDER_GAMBAR . $nama_gambar);
        }
    }
    $karya = $input;   // tampilkan kembali isian pengguna
}

$judul_halaman = 'Edit Karya';
$menu_aktif    = 'kurator';
$mode          = 'edit';
$aksi_url      = 'kurator_form.php?id=' . urlencode($id_edit);
include 'layout/header.php';
?>
    <section class="form-container">
        <h2>Edit Data Karya</h2>

        <?php if (count($errors) > 0): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php include 'layout/form_koleksi.php'; ?>
    </section>
<?php include 'layout/footer.php'; ?>
