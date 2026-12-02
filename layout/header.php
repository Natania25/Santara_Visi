<?php
// layout/header.php - <head>, header & identitas merek, pencarian, navigasi global
$judul_halaman = isset($judul_halaman) ? $judul_halaman : 'Beranda';
$menu_aktif    = isset($menu_aktif) ? $menu_aktif : '';

// Halaman Bantuan & Kontak menandai menu Layanan
$menu_nav = ($menu_aktif === 'bantuan') ? 'layanan' : $menu_aktif;

$kata_header = (isset($_GET['q']) && is_string($_GET['q'])) ? trim($_GET['q']) : '';

// Navigasi global sesuai wireframe
$menu = [
    'beranda' => ['index.php',   'Beranda'],
    'koleksi' => ['katalog.php', 'Katalog / Koleksi Seni'],
    'layanan' => ['layanan.php', 'Layanan'],
    'anggota' => ['keanggotaan.php', 'Pendaftaran Pengguna'],
    'tentang' => ['tentang.php', 'Tentang Kami'],
];

// Menu sisi kanan: akun anggota dan kurator
$menu_kurator = [];
if (anggota_login()) {
    $menu_kurator['akun']  = ['akun.php',          'Akun Saya'];
} else {
    $menu_kurator['masuk'] = ['login_anggota.php', 'Login Anggota'];
}
if (sudah_login()) {
    $menu_kurator['kurator'] = ['kurator.php',         'Dasbor Kurator'];
    $menu_kurator['tambah']  = ['tambah_koleksi.php',  'Tambah Koleksi'];
} else {
    $menu_kurator['login']   = ['login.php',           'Login Kurator'];
}
if (anggota_login() || sudah_login()) {
    $menu_kurator['logout']  = ['logout.php',          'Logout'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul_halaman) ?> - Santara Visi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="header-isi">
        <a class="brand" href="index.php">
            <span class="logo" aria-hidden="true">SV</span>
            <span class="brand-teks">
                <strong>SANTARA VISI</strong>
                <small>Galeri Seni Digital &amp; Kontemporer</small>
            </span>
        </a>
        <form class="cari-header" method="GET" action="katalog.php" role="search">
            <input type="search" name="q" value="<?= e($kata_header) ?>" placeholder="Cari judul / seniman / kategori" aria-label="Cari koleksi">
            <button type="submit">Cari</button>
        </form>
    </div>
</header>

<nav class="nav-global" aria-label="Navigasi utama">
    <ul class="nav-utama">
        <?php foreach ($menu as $kunci => $item): ?>
            <li><a href="<?= e($item[0]) ?>"<?= $kunci === $menu_nav ? ' class="aktif"' : '' ?>><?= e($item[1]) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <ul class="nav-kurator">
        <?php foreach ($menu_kurator as $kunci => $item): ?>
            <li><a href="<?= e($item[0]) ?>"<?= $kunci === $menu_nav ? ' class="aktif"' : '' ?>><?= e($item[1]) ?></a></li>
        <?php endforeach; ?>
    </ul>
</nav>

<div class="halaman">
<main class="konten">
<?php $flash = ambil_flash(); if ($flash): ?>
    <div class="alert alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div>
<?php endif; ?>
