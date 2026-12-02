<?php
// bantuan.php - Bantuan & Kontak (Level 2 di bawah Layanan pada site map)
require_once __DIR__ . '/includes/init.php';
$judul_halaman = 'Bantuan & Kontak';
$menu_aktif    = 'bantuan';
include 'layout/header.php';
?>
    <section>
        <h2>Bantuan &amp; Kontak</h2>
        <h3>Kontak &amp; Lokasi</h3>
        <p>Kawasan Seni dan Budaya Dago, Kota Bandung, Jawa Barat.</p>
        <p>Email: santaravisi.gallery@gmail.com</p>
    </section>

    <section>
        <h2>Pertanyaan yang Sering Diajukan</h2>
        <h3>Bagaimana cara mencari koleksi?</h3>
        <p>Ketik judul, seniman, atau kategori pada kolom pencarian di header pada halaman
           <a href="katalog.php">Katalog</a>.</p>
        <h3>Bagaimana cara mengunduh metadata koleksi?</h3>
        <p>Buka halaman detail koleksi, lalu pilih Unduh Metadata PDF atau Unduh Metadata JSON.</p>
        <h3>Bagaimana cara mendaftar sebagai anggota?</h3>
        <p>Isi formulir pada menu <a href="keanggotaan.php">Pendaftaran Pengguna</a>.</p>
        <h3>Berapa denda keterlambatan pengembalian audio guide dan buku katalog?</h3>
        <p>Perhitungan denda tersedia pada halaman <a href="layanan.php">Layanan Peminjaman</a>.</p>
    </section>
<?php include 'layout/footer.php'; ?>
