<?php
// ============================================================
// layanan.php - Logika Bisnis: Perhitungan Denda Keterlambatan
// Pengembalian Perangkat Audio Guide & Buku Katalog Pameran
// ============================================================
require_once __DIR__ . '/includes/init.php';
$judul_halaman = 'Layanan - Denda Keterlambatan';
$menu_aktif    = 'layanan';

/* ---------- 1. SEQUENCE: inisialisasi variabel & aturan bisnis ---------- */
$tarif_denda    = 2000;    // Integer: tarif denda per hari (Rp)
$batas_pinjam   = 7;       // Integer: lama peminjaman gratis (hari)
$denda_maksimal = 50000;   // Integer: batas atas denda (Rp)

// Persentase potongan denda berdasarkan kategori anggota
$daftar_diskon = [
    'Pelajar'   => 50,
    'Mahasiswa' => 50,
    'Peneliti'  => 25,
    'Umum'      => 0,
];

// Variabel input (nilai awal sebelum formulir dikirim)
$nama_pengunjung = '';
$kategori        = 'Umum';
$tgl_pinjam      = '';
$tgl_kembali     = '';

// Anggota yang sudah login: nama dan kategori terisi otomatis dari akunnya
if (anggota_login()) {
    $nama_pengunjung = $_SESSION['anggota']['nama'];
    $kategori        = $_SESSION['anggota']['kategori'];
}

// Variabel hasil pemrosesan
$hasil  = null;
$error  = '';

/* ---------- 2. Baca input & proses ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pengunjung = trim(isset($_POST['nama']) ? $_POST['nama'] : '');
    $kategori        = isset($_POST['kategori']) ? $_POST['kategori'] : 'Umum';
    $tgl_pinjam      = tanggal_dari_form('', isset($_POST['tgl_pinjam']) ? $_POST['tgl_pinjam'] : '');
    $tgl_kembali     = tanggal_dari_form('', isset($_POST['tgl_kembali']) ? $_POST['tgl_kembali'] : '');

    $d_pinjam  = DateTime::createFromFormat('!d/m/Y', $tgl_pinjam);
    $d_kembali = DateTime::createFromFormat('!d/m/Y', $tgl_kembali);

    if ($nama_pengunjung === '' || $tgl_pinjam === '' || $tgl_kembali === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!isset($daftar_diskon[$kategori])) {
        $error = 'Kategori anggota tidak valid.';
    } elseif (!$d_pinjam || !$d_kembali
              || $d_pinjam->format('d/m/Y') !== $tgl_pinjam
              || $d_kembali->format('d/m/Y') !== $tgl_kembali) {
        $error = 'Tanggal tidak valid. Pilih tanggal dari kalender.';
    } elseif ($d_kembali < $d_pinjam) {
        $error = 'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.';
    } else {
        $lama_pinjam    = (int)$d_pinjam->diff($d_kembali)->days;
        $hari_terlambat = $lama_pinjam - $batas_pinjam;   // Integer

        /* ---------- 3. SELECTION: IF ... ELSE ---------- */
        if ($hari_terlambat > 0) {
            $denda_kotor = $hari_terlambat * $tarif_denda;
            if ($denda_kotor > $denda_maksimal) {          // IF bersarang: batas atas
                $denda_kotor = $denda_maksimal;
            }
            $persen_diskon = $daftar_diskon[$kategori];
            $potongan      = (int)round($denda_kotor * $persen_diskon / 100);
            $total_denda   = $denda_kotor - $potongan;

            $hasil = [
                'terlambat'      => true,
                'lama_pinjam'    => $lama_pinjam,
                'hari_terlambat' => $hari_terlambat,
                'denda_kotor'    => $denda_kotor,
                'persen_diskon'  => $persen_diskon,
                'potongan'       => $potongan,
                'total_denda'    => $total_denda,
            ];
        } else {
            $hasil = [
                'terlambat'   => false,
                'lama_pinjam' => $lama_pinjam,
            ];
        }
    }
}

/* ---------- 4. ITERATION: simulasi data jamak (foreach) ---------- */
$data_simulasi = [
    ['Rina Putri',   'Mahasiswa', 0],
    ['Budi Santoso', 'Umum',      3],
    ['Dr. Hendra',   'Peneliti',  5],
    ['Maya Aulia',   'Pelajar',   40],
];
$baris_simulasi = [];
foreach ($data_simulasi as $row) {
    $nama_s = $row[0];
    $kat_s  = $row[1];
    $hari_s = $row[2];

    if ($hari_s > 0) {
        $kotor = $hari_s * $tarif_denda;
        if ($kotor > $denda_maksimal) {
            $kotor = $denda_maksimal;
        }
        $total_s = $kotor - (int)round($kotor * $daftar_diskon[$kat_s] / 100);
        $status  = 'Terlambat';
    } else {
        $total_s = 0;
        $status  = 'Tepat Waktu';
    }
    $baris_simulasi[] = [$nama_s, $kat_s, $hari_s, $status, $total_s];
}

include 'layout/header.php';
?>
    <section>
        <h2>Layanan: Denda Keterlambatan Pengembalian</h2>
        <p>
            Pengunjung dapat meminjam <strong>audio guide</strong> dan <strong>buku katalog pameran</strong>
            selama <strong><?= $batas_pinjam ?> hari</strong>. Keterlambatan dikenai denda
            <strong><?= rupiah($tarif_denda) ?>/hari</strong> (maksimal <?= rupiah($denda_maksimal) ?>).
            Potongan denda: Pelajar &amp; Mahasiswa 50%, Peneliti 25%, Umum 0%.
        </p>
    </section>

    <section class="form-container">
        <h2>Hitung Denda</h2>
        <?php if (anggota_login()): ?>
            <p class="helper-text">Nama dan kategori diisi otomatis dari akun Anda.</p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="layanan.php">
            <label for="nama">Nama Pengunjung</label>
            <input type="text" id="nama" name="nama" value="<?= e($nama_pengunjung) ?>" required>

            <label for="kategori">Kategori Anggota</label>
            <select id="kategori" name="kategori" required>
                <?php foreach ($daftar_diskon as $nama_kat => $persen): ?>
                    <option value="<?= e($nama_kat) ?>"<?= $kategori === $nama_kat ? ' selected' : '' ?>><?= e($nama_kat) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="tgl_pinjam">Tanggal Pinjam</label>
            <input type="date" id="tgl_pinjam" name="tgl_pinjam" value="<?= e(tanggal_ke_iso($tgl_pinjam)) ?>" required>

            <label for="tgl_kembali">Tanggal Kembali</label>
            <input type="date" id="tgl_kembali" name="tgl_kembali" value="<?= e(tanggal_ke_iso($tgl_kembali)) ?>" required>

            <button type="submit">Hitung Denda</button>
        </form>
    </section>

    <?php if ($hasil !== null): ?>
    <section>
        <h2>Hasil Perhitungan</h2>
        <p>Nama: <strong><?= e($nama_pengunjung) ?></strong> (<?= e($kategori) ?>)<br>
           Lama peminjaman: <?= $hasil['lama_pinjam'] ?> hari</p>

        <?php if ($hasil['terlambat']): ?>
            <div class="alert alert-error">
                <strong>Terlambat <?= $hasil['hari_terlambat'] ?> hari.</strong>
                Total Denda: <strong><?= rupiah($hasil['total_denda']) ?></strong>
            </div>
            <table>
                <tr><th>Denda sebelum potongan</th><td><?= rupiah($hasil['denda_kotor']) ?></td></tr>
                <tr><th>Potongan (<?= $hasil['persen_diskon'] ?>%)</th><td>- <?= rupiah($hasil['potongan']) ?></td></tr>
                <tr><th>Total Denda</th><td><strong><?= rupiah($hasil['total_denda']) ?></strong></td></tr>
            </table>
        <?php else: ?>
            <div class="alert alert-sukses"><strong>Pengembalian Tepat Waktu.</strong> Tidak ada denda.</div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <section>
        <h2>Simulasi Beberapa Anggota (Perulangan)</h2>
        <div class="tabel-scroll">
        <table>
            <thead><tr><th>Nama</th><th>Kategori</th><th>Hari Terlambat</th><th>Status</th><th>Total Denda</th></tr></thead>
            <tbody>
            <?php foreach ($baris_simulasi as $b): ?>
                <tr>
                    <td><?= e($b[0]) ?></td>
                    <td><?= e($b[1]) ?></td>
                    <td><?= e($b[2]) ?></td>
                    <td><?= e($b[3]) ?></td>
                    <td><?= rupiah($b[4]) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </section>
<?php include 'layout/footer.php'; ?>
