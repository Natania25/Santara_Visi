<?php
// pameran.php - Pameran (Level 1 site map)
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';

$judul_halaman = 'Pameran';
$menu_aktif    = 'pameran';

// Kelompokkan koleksi berdasarkan ruang pamer (data dari MySQL)
$per_ruang = [];
$hasil = ambil_koleksi($koneksi);
if ($hasil) {
    while ($row = mysqli_fetch_assoc($hasil)) {
        $per_ruang[$row['ruang_pamer']][] = $row;
    }
}
ksort($per_ruang);

include 'layout/header.php';
?>
    <section>
        <h2>Pameran Berlangsung</h2>
        <p>
            Berikut karya yang sedang ditampilkan Santara Visi, dikelompokkan berdasarkan ruang pamernya.
        </p>
        <?php if (count($per_ruang) === 0): ?>
            <p>Belum ada karya yang ditampilkan.</p>
        <?php endif; ?>
        <?php foreach ($per_ruang as $ruang => $karya_ruang): ?>
            <h3><?= e($ruang) ?> <span class="badge"><?= count($karya_ruang) ?> karya</span></h3>
            <ul class="daftar-ruang">
                <?php foreach ($karya_ruang as $k): ?>
                    <li><a href="detail.php?id=<?= urlencode($k['nomor_inventaris']) ?>"><?= e($k['judul_koleksi']) ?></a>
                        &mdash; <?= e($k['seniman']) ?>, <?= e($k['tahun_pembuatan']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </section>
<?php include 'layout/footer.php'; ?>
