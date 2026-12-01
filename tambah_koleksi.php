<?php
// ============================================================
// tambah_koleksi.php - CONTROLLER: menangani formulir (POST)
// dan menyimpan data ke MySQL dengan kueri INSERT INTO.
// ============================================================
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';
wajib_login();                       // halaman dilindungi session

$judul_halaman = 'Tambah Koleksi';
$menu_aktif    = 'tambah';
$kategori      = daftar_kategori($koneksi);
$errors        = [];

// Nilai awal formulir
$karya = [
    'nomor_inventaris' => '', 'judul_koleksi' => '', 'seniman' => '',
    'tahun_pembuatan' => '', 'tahun_perolehan' => date('Y'),
    'id_kategori_koleksi' => '', 'medium' => '', 'ruang_pamer' => '',
    'deskripsi_kuratorial' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST) && isset($_SERVER['CONTENT_LENGTH']) && (int)$_SERVER['CONTENT_LENGTH'] > 0) {
        $errors[] = 'Ukuran data yang dikirim melebihi batas server. Gunakan foto yang lebih kecil.';
    } elseif (!csrf_valid()) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    }

    // Sanitasi: ambil masukan POST, buang spasi berlebih
    $karya = [
        'nomor_inventaris'    => strtoupper(trim(isset($_POST['nomor_inventaris']) ? $_POST['nomor_inventaris'] : '')),
        'judul_koleksi'       => trim(isset($_POST['judul_koleksi']) ? $_POST['judul_koleksi'] : ''),
        'seniman'             => trim(isset($_POST['seniman']) ? $_POST['seniman'] : ''),
        'tahun_pembuatan'     => trim(isset($_POST['tahun_pembuatan']) ? $_POST['tahun_pembuatan'] : ''),
        'tahun_perolehan'     => trim(isset($_POST['tahun_perolehan']) ? $_POST['tahun_perolehan'] : ''),
        'id_kategori_koleksi' => trim(isset($_POST['id_kategori_koleksi']) ? $_POST['id_kategori_koleksi'] : ''),
        'medium'              => trim(isset($_POST['medium']) ? $_POST['medium'] : ''),
        'ruang_pamer'         => trim(isset($_POST['ruang_pamer']) ? $_POST['ruang_pamer'] : ''),
        'deskripsi_kuratorial' => trim(isset($_POST['deskripsi_kuratorial']) ? $_POST['deskripsi_kuratorial'] : ''),
    ];

    // Validasi (completeness check + format check)
    $errors = array_merge($errors, validasi_koleksi($koneksi, $karya, 'tambah'));

    // Unggah foto (opsional) hanya bila data teks sudah valid
    $nama_gambar = null;
    if (count($errors) === 0) {
        list($nama_gambar, $err_gambar) = proses_unggah_gambar(isset($_FILES['file_gambar']) ? $_FILES['file_gambar'] : null, $karya['nomor_inventaris']);
        if ($err_gambar !== null) {
            $errors[] = $err_gambar;
        }
    }

    if (count($errors) === 0) {
        $tahun_pembuatan = (int)$karya['tahun_pembuatan'];
        $tahun_perolehan = (int)$karya['tahun_perolehan'];
        $id_kategori     = (int)$karya['id_kategori_koleksi'];
        $deskripsi       = ($karya['deskripsi_kuratorial'] === '') ? null : $karya['deskripsi_kuratorial'];

        // MODEL: kueri INSERT INTO memakai prepared statement
        $sql  = "INSERT INTO koleksi_karya
                    (nomor_inventaris, judul_koleksi, seniman, tahun_pembuatan, tahun_perolehan,
                     id_kategori_koleksi, medium, ruang_pamer, deskripsi_kuratorial, file_gambar)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sssiiissss',
                $karya['nomor_inventaris'], $karya['judul_koleksi'], $karya['seniman'],
                $tahun_pembuatan, $tahun_perolehan, $id_kategori,
                $karya['medium'], $karya['ruang_pamer'], $deskripsi, $nama_gambar);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                set_flash('sukses', 'Karya "' . $karya['judul_koleksi'] . '" berhasil ditambahkan.');
                header('Location: katalog.php');   // tampilkan di katalog
                exit;
            }
            $errors[] = (mysqli_stmt_errno($stmt) === 1062)
                ? 'No. Inventaris sudah dipakai karya lain.'
                : 'Gagal menyimpan data ke database.';
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = 'Gagal menyiapkan kueri simpan.';
        }
        // Simpan gagal: buang foto yang sempat terunggah
        if ($nama_gambar !== null && is_file(FOLDER_GAMBAR . $nama_gambar)) {
            @unlink(FOLDER_GAMBAR . $nama_gambar);
        }
    }
}

$mode     = 'tambah';
$aksi_url = 'tambah_koleksi.php';
include 'layout/header.php';
?>
    <section class="form-container">
        <h2>Tambah Karya Baru</h2>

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
