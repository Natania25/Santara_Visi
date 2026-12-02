<?php
// akun.php - halaman akun anggota (hanya untuk anggota yang sudah login)
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';
siapkan_tabel_anggota($koneksi);
wajib_login_anggota();

$id_anggota = (int)$_SESSION['anggota']['id'];

// Ambil data anggota dari database
$anggota = null;
$stmt = mysqli_prepare($koneksi,
    "SELECT nama_lengkap, email, telepon, tanggal_lahir, jenis_kelamin, kategori_anggota, tanggal_daftar
     FROM anggota WHERE id_anggota = ? LIMIT 1");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $id_anggota);
    mysqli_stmt_execute($stmt);
    $hasil   = mysqli_stmt_get_result($stmt);
    $anggota = $hasil ? mysqli_fetch_assoc($hasil) : null;
    mysqli_stmt_close($stmt);
}

// Akun sudah tidak ada di database: akhiri sesi anggota
if ($anggota === null) {
    unset($_SESSION['anggota']);
    set_flash('error', 'Akun tidak ditemukan. Silakan login kembali.');
    header('Location: login_anggota.php');
    exit;
}

// Minat koleksi (tabel anggota_minat)
$minat = [];
$stmt  = mysqli_prepare($koneksi, "SELECT minat FROM anggota_minat WHERE id_anggota = ? ORDER BY minat");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $id_anggota);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    while ($hasil && ($row = mysqli_fetch_assoc($hasil))) {
        $minat[] = $row['minat'];
    }
    mysqli_stmt_close($stmt);
}

$judul_halaman = 'Akun Saya';
$menu_aktif    = 'akun';
include 'layout/header.php';
?>
    <section>
        <h2>Halo, <?= e($anggota['nama_lengkap']) ?></h2>
        <p>Berikut data akun anggota Santara Visi Anda.</p>

        <table>
            <tr><th>Nama Lengkap</th><td><?= e($anggota['nama_lengkap']) ?></td></tr>
            <tr><th>Email</th><td><?= e($anggota['email']) ?></td></tr>
            <tr><th>Nomor Telepon</th><td><?= e($anggota['telepon']) ?></td></tr>
            <tr><th>Tanggal Lahir</th><td><?= e(tanggal_dari_form('', $anggota['tanggal_lahir'])) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= e($anggota['jenis_kelamin']) ?></td></tr>
            <tr><th>Kategori Anggota</th><td><?= e($anggota['kategori_anggota']) ?></td></tr>
            <tr><th>Minat Koleksi</th><td><?= count($minat) > 0 ? e(implode(', ', $minat)) : '-' ?></td></tr>
            <tr><th>Terdaftar Sejak</th><td><?= e(date('d/m/Y', strtotime($anggota['tanggal_daftar']))) ?></td></tr>
        </table>

        <p>
            <a class="btn" href="layanan.php">Hitung Denda Peminjaman</a>
            <a href="katalog.php">Jelajahi Katalog</a>
        </p>
    </section>
<?php include 'layout/footer.php'; ?>
