<?php
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';

$judul_halaman = 'Beranda';
$menu_aktif    = 'beranda';

// 3 koleksi unggulan dari MySQL
$hasil_unggulan = ambil_koleksi($koneksi, '', 3);
$unggulan = [];
if ($hasil_unggulan) {
    while ($baris = mysqli_fetch_assoc($hasil_unggulan)) {
        $unggulan[] = $baris;
    }
}

// Gambar banner: gambar pertama yang tersedia pada koleksi unggulan
$gambar_banner = '';
$judul_banner  = '';
foreach ($unggulan as $u) {
    if (!empty($u['file_gambar'])) {
        $gambar_banner = $u['file_gambar'];
        $judul_banner  = $u['judul_koleksi'];
        break;
    }
}

include 'layout/header.php';
?>
    <section class="banner" id="home">
        <div class="banner-teks">
            <h2>Pameran Santara Visi</h2>
            <p>
                Galeri Seni Digital &amp; Kontemporer "Santara Visi" merupakan lembaga GLAM hibrida yang berdedikasi
                mempreservasi karya seni rupa kontemporer, digital art, serta arsip
                kuratorial. Melalui ruang pameran ini, kami hadir untuk mengatasi keterbatasan ruang fisik dan
                jarak geografis dengan menyediakan aksesibilitas pameran seni secara terus-menerus bagi publik, peneliti,
                dan penikmat seni.
            </p>
            <p>
                <a class="btn" href="pameran.php">Jelajahi Pameran</a>
                <a class="btn btn-sekunder" href="katalog.php">Jelajahi Seluruh Koleksi</a>
            </p>
        </div>
        <div class="banner-visual">
            <?php if ($gambar_banner !== ''): ?>
                <img src="koleksi_unggulan/<?= e($gambar_banner) ?>" alt="Karya seni <?= e($judul_banner) ?>">
            <?php else: ?>
                <div class="placeholder">Visual karya / ruang pamer</div>
            <?php endif; ?>
        </div>
    </section>

    <section id="koleksi">
        <h2>Koleksi Unggulan Galeri</h2>
        <p>Berikut adalah beberapa koleksi seni unggulan yang didokumentasikan dalam repositori digital Santara Visi.</p>

        <div class="grid-karya">
            <?php foreach ($unggulan as $k): ?>
                <div class="karya">
                    <?php if (!empty($k['file_gambar'])): ?>
                        <img src="koleksi_unggulan/<?= e($k['file_gambar']) ?>" alt="Karya seni <?= e($k['judul_koleksi']) ?>">
                    <?php else: ?>
                        <div class="placeholder">Belum ada gambar</div>
                    <?php endif; ?>
                    <h3><?= e($k['judul_koleksi']) ?></h3>
                    <p><?= e($k['seniman']) ?> &middot; <?= e($k['tahun_pembuatan']) ?><br>
                       <span class="badge"><?= e($k['nama_kategori']) ?></span></p>
                    <a href="detail.php?id=<?= urlencode($k['nomor_inventaris']) ?>">Lihat Detail</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php include 'layout/footer.php'; ?>
