<?php
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';
$menu_aktif    = 'koleksi';

$id = isset($_GET['id']) ? (string)$_GET['id'] : '';
$k  = cari_by_inv($koneksi, $id);

$terkait = [];
if ($k === null) {
    http_response_code(404);
    $judul_halaman = 'Koleksi Tidak Ditemukan';
} else {
    $judul_halaman = $k['judul_koleksi'];
    // Koleksi terkait: kategori yang sama, selain karya ini
    $hasil_terkait = ambil_koleksi($koneksi, '', 3, ['nama_kategori' => $k['nama_kategori']], $k['nomor_inventaris']);
    if ($hasil_terkait) {
        while ($baris = mysqli_fetch_assoc($hasil_terkait)) {
            $terkait[] = $baris;
        }
    }
}

include 'layout/header.php';
?>
<?php if ($k === null): ?>
    <section>
        <h2>Koleksi tidak ditemukan</h2>
        <p>Nomor inventaris yang diminta tidak ada dalam katalog.</p>
        <a href="katalog.php">Kembali ke Katalog</a>
    </section>
<?php else: ?>
    <?php $ada_gambar = !empty($k['file_gambar']); ?>
    <div class="detail-atas">
        <section class="viewer-kotak">
            <h2>High-Resolution Viewer</h2>
            <?php if ($ada_gambar): ?>
                <div class="viewer"><img id="gambar-karya" src="koleksi_unggulan/<?= e($k['file_gambar']) ?>" alt="Karya seni <?= e($k['judul_koleksi']) ?>"></div>
            <?php else: ?>
                <div class="placeholder">Belum ada gambar</div>
            <?php endif; ?>
            <p class="viewer-kontrol">
                <button type="button" class="btn" id="btn-zoom"<?= $ada_gambar ? '' : ' disabled' ?>>Zoom +</button>
                <?php if ($ada_gambar): ?>
                    <a class="btn" href="koleksi_unggulan/<?= e($k['file_gambar']) ?>" target="_blank" rel="noopener">Perbesar</a>
                <?php else: ?>
                    <button type="button" class="btn" disabled>Perbesar</button>
                <?php endif; ?>
            </p>
        </section>

        <section class="identitas-kotak">
            <h2><?= e($k['judul_koleksi']) ?></h2>
            <p><strong>Seniman:</strong> <?= e($k['seniman']) ?></p>
            <p><strong>Tahun:</strong> <?= e($k['tahun_pembuatan']) ?>
               &nbsp;<span class="badge"><?= e($k['nama_kategori']) ?></span></p>
            <h3>Deskripsi Kuratorial</h3>
            <p><?= e($k['deskripsi_kuratorial'] !== null && $k['deskripsi_kuratorial'] !== '' ? $k['deskripsi_kuratorial'] : 'Belum ada deskripsi kuratorial.') ?></p>
        </section>
    </div>

    <section class="metadata-kotak">
        <h2>Metadata Koleksi</h2>
        <table>
            <tr><th>ID / No. Inventaris</th><td><?= e($k['nomor_inventaris']) ?></td></tr>
            <tr><th>Judul Karya</th><td><?= e($k['judul_koleksi']) ?></td></tr>
            <tr><th>Seniman</th><td><?= e($k['seniman']) ?></td></tr>
            <tr><th>Tahun Pembuatan</th><td><?= e($k['tahun_pembuatan']) ?></td></tr>
            <tr><th>Tahun Perolehan</th><td><?= e($k['tahun_perolehan']) ?></td></tr>
            <tr><th>Medium / Format</th><td><?= e($k['medium']) ?></td></tr>
            <tr><th>Dimensi / Durasi</th><td>Belum tercatat</td></tr>
            <tr><th>Kategori</th><td><?= e($k['nama_kategori']) ?></td></tr>
            <tr><th>Ruang Pamer</th><td><?= e($k['ruang_pamer']) ?></td></tr>
            <tr><th>Lisensi / Hak Akses</th><td>Belum tercatat</td></tr>
            <tr><th>Riwayat Koleksi</th><td>Diperoleh galeri pada tahun <?= e($k['tahun_perolehan']) ?>; dipamerkan di <?= e($k['ruang_pamer']) ?>.</td></tr>
        </table>

        <p class="aksi-metadata">
            <button type="button" class="btn" id="btn-pdf">Unduh Metadata PDF</button>
            <a class="btn" href="unduh.php?id=<?= urlencode($k['nomor_inventaris']) ?>">Unduh Metadata JSON</a>
            <button type="button" class="btn" id="btn-bagikan">Bagikan</button>
            <a href="katalog.php">Kembali ke Katalog</a>
        </p>
        <p class="catatan-kecil">Tombol PDF membuka dialog cetak peramban; pilih "Simpan sebagai PDF".</p>
    </section>

    <?php if (count($terkait) > 0): ?>
    <section>
        <h2>Koleksi Terkait</h2>
        <ul class="daftar-ruang">
            <?php foreach ($terkait as $t): ?>
                <li><a href="detail.php?id=<?= urlencode($t['nomor_inventaris']) ?>"><?= e($t['judul_koleksi']) ?></a>
                    &mdash; <?= e($t['seniman']) ?>, <?= e($t['tahun_pembuatan']) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php endif; ?>

    <script>
    (function () {
        var img = document.getElementById('gambar-karya');
        var zoom = document.getElementById('btn-zoom');
        var skala = 1;
        if (img && zoom) {
            zoom.addEventListener('click', function () {
                skala = (skala >= 2) ? 1 : skala + 0.5;
                img.style.transform = 'scale(' + skala + ')';
                zoom.textContent = (skala >= 2) ? 'Zoom Normal' : 'Zoom +';
            });
        }
        var pdf = document.getElementById('btn-pdf');
        if (pdf) { pdf.addEventListener('click', function () { window.print(); }); }
        var bagikan = document.getElementById('btn-bagikan');
        if (bagikan) {
            bagikan.addEventListener('click', function () {
                var url = window.location.href;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(url).then(function () {
                        bagikan.textContent = 'Tautan disalin';
                    }, function () { window.prompt('Salin tautan koleksi:', url); });
                } else {
                    window.prompt('Salin tautan koleksi:', url);
                }
            });
        }
    })();
    </script>
<?php endif; ?>
<?php include 'layout/footer.php'; ?>
