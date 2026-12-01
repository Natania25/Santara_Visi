<?php
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';
wajib_login();

$judul_halaman = 'Dasbor Kurator';
$menu_aktif    = 'kurator';

$kata  = isset($_GET['q']) ? trim($_GET['q']) : '';
$semua  = ambil_koleksi($koneksi);
$total  = $semua ? mysqli_num_rows($semua) : 0;
$result = ambil_koleksi($koneksi, $kata);
$jumlah = $result ? mysqli_num_rows($result) : 0;

include 'layout/header.php';
?>
    <section>
        <h2>Dasbor Kurator - Kelola Koleksi</h2>
        <p>Total koleksi: <strong><?= $total ?></strong>.
           <a class="btn" href="tambah_koleksi.php">+ Tambah Karya</a></p>

        <form class="search-form" method="GET" action="kurator.php">
            <input type="text" name="q" value="<?= e($kata) ?>" placeholder="Cari judul, seniman, kategori, atau tahun">
            <button type="submit" class="btn">Cari</button>
        </form>

        <?php if ($kata !== ''): ?>
            <p><strong><?= $jumlah ?></strong> hasil untuk "<?= e($kata) ?>". <a href="kurator.php">Reset</a></p>
        <?php endif; ?>

        <div class="tabel-scroll">
        <table>
            <thead>
                <tr><th>Foto</th><th>No. Inventaris</th><th>Judul</th><th>Seniman</th><th>Tahun</th>
                    <th>Medium</th><th>Ruang Pamer</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if ($jumlah === 0): ?>
                <tr><td colspan="8">Data tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php while ($k = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php if (!empty($k['file_gambar'])): ?><img class="thumb-kecil" src="koleksi_unggulan/<?= e($k['file_gambar']) ?>" alt="Foto <?= e($k['judul_koleksi']) ?>"><?php else: ?>-<?php endif; ?></td>
                    <td><?= e($k['nomor_inventaris']) ?></td>
                    <td><?= e($k['judul_koleksi']) ?></td>
                    <td><?= e($k['seniman']) ?></td>
                    <td><?= e($k['tahun_pembuatan']) ?></td>
                    <td><?= e($k['medium']) ?></td>
                    <td><?= e($k['ruang_pamer']) ?></td>
                    <td class="aksi">
                        <a href="kurator_form.php?id=<?= urlencode($k['nomor_inventaris']) ?>">Edit</a>
                        <form method="POST" action="kurator_hapus.php"
                              onsubmit="return confirm('Hapus karya &quot;<?= e(addslashes($k['judul_koleksi'])) ?>&quot;?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= e($k['nomor_inventaris']) ?>">
                            <button type="submit" class="btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        </div>
    </section>
<?php include 'layout/footer.php'; ?>
