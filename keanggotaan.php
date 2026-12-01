<?php
require_once __DIR__ . '/includes/init.php';
$judul_halaman = 'Pendaftaran Anggota';
$menu_aktif    = 'anggota';

$errors  = [];
$sukses  = false;
$v = ['nama' => '', 'email' => '', 'telepon' => '', 'tanggal' => '',
      'jenis_kelamin' => '', 'kategori' => '', 'minat' => []];

$kategori_valid = ['Pelajar', 'Mahasiswa', 'Umum', 'Peneliti'];
$minat_valid    = ['Seni Lukis', 'Digital Art'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $v['nama']          = trim(isset($_POST['nama']) ? $_POST['nama'] : '');
    $v['email']         = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $v['telepon']       = trim(isset($_POST['telepon']) ? $_POST['telepon'] : '');
    $v['tanggal']       = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
    $v['jenis_kelamin'] = isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : '';
    $v['kategori']      = isset($_POST['kategori']) ? $_POST['kategori'] : '';
    $v['minat']         = (isset($_POST['minat']) && is_array($_POST['minat'])) ? $_POST['minat'] : [];
    $password           = isset($_POST['password']) ? (string)$_POST['password'] : '';

    if (strlen($v['nama']) < 3)                                   { $errors[] = 'Nama lengkap minimal 3 karakter.'; }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL))          { $errors[] = 'Format email tidak valid.'; }
    if (!preg_match('/^[0-9]{10,13}$/', $v['telepon']))           { $errors[] = 'Nomor telepon harus 10-13 angka.'; }
    $tgl = DateTime::createFromFormat('!d/m/Y', $v['tanggal']);
    if (!$tgl || $tgl->format('d/m/Y') !== $v['tanggal'] || $tgl > new DateTime('today')) {
        $errors[] = 'Tanggal lahir tidak valid. Gunakan dd/mm/yyyy, contoh 25/11/2005.';
    }
    if (!in_array($v['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) { $errors[] = 'Pilih jenis kelamin.'; }
    if (!in_array($v['kategori'], $kategori_valid, true))         { $errors[] = 'Pilih kategori anggota.'; }
    if (strlen($password) < 6)                                    { $errors[] = 'Kata sandi minimal 6 karakter.'; }
    $v['minat'] = array_values(array_intersect($v['minat'], $minat_valid));

    if (count($errors) === 0) {
        $sukses = true; // simulasi: belum disimpan ke database
    }
}

include 'layout/header.php';
?>
    <section class="form-container">
        <h2>Formulir Pendaftaran Anggota</h2>
        <p>Silakan lengkapi formulir berikut untuk bergabung menjadi anggota Santara Visi.</p>

        <?php if ($sukses): ?>
            <div class="alert alert-sukses">
                Terima kasih, <strong><?= e($v['nama']) ?></strong>! Data pendaftaran valid
                (simulasi - data belum disimpan ke database).
            </div>
        <?php endif; ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-error"><ul>
                <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
            </ul></div>
        <?php endif; ?>

        <form action="keanggotaan.php" method="POST">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= e($v['nama']) ?>"
                   placeholder="Masukkan nama lengkap" minlength="3" required>

            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="<?= e($v['email']) ?>"
                   placeholder="contoh@email.com" required>

            <label for="telepon">Nomor Telepon</label>
            <input type="tel" id="telepon" name="telepon" value="<?= e($v['telepon']) ?>"
                   placeholder="081234567890" pattern="[0-9]{10,13}"
                   title="Masukkan 10 sampai 13 angka tanpa spasi" required>

            <label for="tanggal">Tanggal Lahir</label>
            <div class="tanggal-grup" data-max="hari-ini">
                <input type="text" id="tanggal" name="tanggal" value="<?= e($v['tanggal']) ?>"
                       pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}" placeholder="dd/mm/yyyy"
                       maxlength="10" inputmode="numeric" title="Format tanggal: dd/mm/yyyy" required>
                <button type="button" class="btn-kalender" title="Pilih dari kalender" aria-label="Pilih tanggal dari kalender"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></button>
                <input type="date" class="kalender-tersembunyi" tabindex="-1" aria-hidden="true">
            </div>

            <fieldset>
                <legend>Jenis Kelamin</legend>
                <label class="choice"><input type="radio" name="jenis_kelamin" value="Laki-laki"
                    <?= $v['jenis_kelamin'] === 'Laki-laki' ? 'checked' : '' ?> required> Laki-laki</label>
                <label class="choice"><input type="radio" name="jenis_kelamin" value="Perempuan"
                    <?= $v['jenis_kelamin'] === 'Perempuan' ? 'checked' : '' ?>> Perempuan</label>
            </fieldset>

            <fieldset>
                <legend>Minat Koleksi Seni</legend>
                <p class="helper-text">Pilih satu atau beberapa minat.</p>
                <?php foreach ($minat_valid as $m): ?>
                    <label class="choice"><input type="checkbox" name="minat[]" value="<?= e($m) ?>"
                        <?= in_array($m, $v['minat'], true) ? 'checked' : '' ?>> <?= e($m) ?></label>
                <?php endforeach; ?>
            </fieldset>

            <label for="kategori">Kategori Anggota</label>
            <select id="kategori" name="kategori" required>
                <option value="">-- Pilih Kategori Anggota --</option>
                <?php foreach ($kategori_valid as $kat): ?>
                    <option value="<?= e($kat) ?>"<?= $v['kategori'] === $kat ? ' selected' : '' ?>><?= e($kat) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" placeholder="Buat kata sandi" minlength="6" required>

            <button type="submit">Daftar Sekarang</button>
        </form>
        <p>Pengelola galeri? <a href="login.php">Login sebagai Kurator</a></p>
    </section>
<?php include 'layout/footer.php'; ?>
