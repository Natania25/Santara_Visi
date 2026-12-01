<?php
// ============================================================
// katalog.php - VIEW: Hasil Pencarian / Daftar Koleksi (kartu pratinjau)
// Data dibaca dari MySQL dan dicetak dengan mysqli_fetch_assoc().
// ============================================================
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';       // modul koneksi terpusat

$judul_halaman = 'Katalog Koleksi';
$menu_aktif    = 'koleksi';

$kata          = (isset($_GET['q']) && is_string($_GET['q'])) ? trim($_GET['q']) : '';
$filter_aktif  = baca_filter($_GET);
$ada_filter    = count($filter_aktif['kategori']) > 0 || $filter_aktif['seniman'] !== '';

$result = ambil_koleksi($koneksi, $kata, 0, $filter_aktif);   // kueri SELECT
$jumlah = $result ? mysqli_num_rows($result) : 0;

include 'layout/header.php';
?>
    <section>
        <h2>Katalog / Koleksi Seni</h2>
        <p>Pilih subkategori koleksi atau gunakan kolom pencarian pada header.</p>
        <p class="subkategori">
            <a class="chip" href="katalog.php?kategori[]=lukisan">Lukisan</a>
            <a class="chip" href="katalog.php?kategori[]=digital-art">Digital Art</a>
        </p>
    </section>

    <section>
        <h2>Hasil Pencarian / Daftar Koleksi</h2>

        <?php if ($kata !== ''): ?>
            <p><strong><?= $jumlah ?></strong> koleksi ditemukan untuk "<?= e($kata) ?>".
               <a href="katalog.php">Tampilkan semua</a></p>
        <?php elseif ($ada_filter): ?>
            <p><strong><?= $jumlah ?></strong> koleksi sesuai filter.
               <a href="katalog.php">Reset filter</a></p>
        <?php else: ?>
            <p>Total koleksi: <strong><?= $jumlah ?></strong></p>
        <?php endif; ?>

        <?php if ($jumlah === 0): ?>
            <p>Tidak ada koleksi yang sesuai dengan pencarian Anda.</p>
        <?php else: ?>
            <div class="grid-karya">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="karya">
                        <?php if (!empty($row['file_gambar'])): ?>
                            <img src="koleksi_unggulan/<?= e($row['file_gambar']) ?>" alt="Karya seni <?= e($row['judul_koleksi']) ?>">
                        <?php else: ?>
                            <div class="placeholder">Belum ada gambar</div>
                        <?php endif; ?>
                        <h3><?= e($row['judul_koleksi']) ?></h3>
                        <p><?= e($row['seniman']) ?> &middot; <?= e($row['tahun_pembuatan']) ?><br>
                           <span class="badge"><?= e($row['nama_kategori']) ?></span></p>
                        <a href="detail.php?id=<?= urlencode($row['nomor_inventaris']) ?>">Lihat Detail</a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </section>
<?php include 'layout/footer.php'; ?>
