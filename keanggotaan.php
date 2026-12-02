<?php
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';
siapkan_tabel_anggota($koneksi);

// Anggota yang sudah masuk tidak perlu mendaftar lagi
if (anggota_login()) {
    header('Location: akun.php');
    exit;
}

$judul_halaman = 'Pendaftaran Anggota';
$menu_aktif    = 'anggota';

$errors  = [];
$v = ['nama' => '', 'email' => '', 'telepon' => '', 'tanggal' => '',
      'jenis_kelamin' => '', 'kategori' => '', 'minat' => []];

$kategori_valid = ['Pelajar', 'Mahasiswa', 'Umum', 'Peneliti'];
$minat_valid    = ['Seni Lukis', 'Digital Art'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    }

    $v['nama']          = trim(isset($_POST['nama']) ? $_POST['nama'] : '');
    $v['email']         = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $v['telepon']       = trim(isset($_POST['telepon']) ? $_POST['telepon'] : '');
    $v['tanggal']       = tanggal_dari_form('', isset($_POST['tanggal']) ? $_POST['tanggal'] : '');
    $v['jenis_kelamin'] = isset($_POST['jenis_kelamin']) ? $_POST['jenis_kelamin'] : '';
    $v['kategori']      = isset($_POST['kategori']) ? $_POST['kategori'] : '';
    $v['minat']         = (isset($_POST['minat']) && is_array($_POST['minat'])) ? $_POST['minat'] : [];
    $password           = isset($_POST['password']) ? (string)$_POST['password'] : '';

    if (strlen($v['nama']) < 3)                                   { $errors[] = 'Nama lengkap minimal 3 karakter.'; }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL))          { $errors[] = 'Format email tidak valid.'; }
    if (!preg_match('/^[0-9]{10,13}$/', $v['telepon']))           { $errors[] = 'Nomor telepon harus 10-13 angka.'; }
    $tgl = DateTime::createFromFormat('!d/m/Y', $v['tanggal']);
    if (!$tgl || $tgl->format('d/m/Y') !== $v['tanggal'] || $tgl > new DateTime('today')) {
        $errors[] = 'Tanggal lahir tidak valid.';
    }
    if (!in_array($v['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true)) { $errors[] = 'Pilih jenis kelamin.'; }
    if (!in_array($v['kategori'], $kategori_valid, true))         { $errors[] = 'Pilih kategori anggota.'; }
    if (strlen($password) < 6)                                    { $errors[] = 'Kata sandi minimal 6 karakter.'; }
    if (strlen($password) > 72)                                   { $errors[] = 'Kata sandi maksimal 72 karakter.'; }
    $v['minat'] = array_values(array_intersect($v['minat'], $minat_valid));

    // Email harus unik (disimpan huruf kecil)
    if (count($errors) === 0) {
        $email = strtolower($v['email']);
        $cek   = mysqli_prepare($koneksi, "SELECT id_anggota FROM anggota WHERE email = ? LIMIT 1");
        if ($cek) {
            mysqli_stmt_bind_param($cek, 's', $email);
            mysqli_stmt_execute($cek);
            mysqli_stmt_store_result($cek);
            if (mysqli_stmt_num_rows($cek) > 0) {
                $errors[] = 'Email sudah terdaftar. Silakan login.';
            }
            mysqli_stmt_close($cek);
        } else {
            $errors[] = 'Gagal memeriksa email. Coba lagi.';
        }
    }

    // MODEL: INSERT anggota + minat dalam satu transaksi (prepared statement)
    if (count($errors) === 0) {
        $hash     = password_hash($password, PASSWORD_DEFAULT);   // kata sandi tidak disimpan sebagai teks asli
        $tgl_iso  = tanggal_ke_iso($v['tanggal']);                // dd/mm/yyyy -> yyyy-mm-dd untuk kolom DATE
        $ok       = false;
        $duplikat = false;

        mysqli_begin_transaction($koneksi);
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO anggota (nama_lengkap, email, telepon, tanggal_lahir, jenis_kelamin, kategori_anggota, kata_sandi)
             VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sssssss',
                $v['nama'], $email, $v['telepon'], $tgl_iso, $v['jenis_kelamin'], $v['kategori'], $hash);
            if (mysqli_stmt_execute($stmt)) {
                $id_baru = mysqli_insert_id($koneksi);
                $ok      = true;
                $stmt_m  = mysqli_prepare($koneksi, "INSERT INTO anggota_minat (id_anggota, minat) VALUES (?, ?)");
                if ($stmt_m) {
                    foreach ($v['minat'] as $minat) {
                        mysqli_stmt_bind_param($stmt_m, 'is', $id_baru, $minat);
                        if (!mysqli_stmt_execute($stmt_m)) {
                            $ok = false;
                            break;
                        }
                    }
                    mysqli_stmt_close($stmt_m);
                } else {
                    $ok = false;
                }
            } else {
                $duplikat = (mysqli_stmt_errno($stmt) === 1062);   // 1062 = nilai UNIQUE ganda
            }
            mysqli_stmt_close($stmt);
        }

        if ($ok) {
            mysqli_commit($koneksi);
            set_flash('sukses', 'Pendaftaran berhasil. Silakan login dengan email dan kata sandi Anda.');
            header('Location: login_anggota.php');
            exit;
        }
        mysqli_rollback($koneksi);
        $errors[] = $duplikat ? 'Email sudah terdaftar. Silakan login.'
                              : 'Pendaftaran gagal disimpan. Silakan coba lagi.';
    }
}

include 'layout/header.php';
?>
    <section class="form-container">
        <h2>Formulir Pendaftaran Anggota</h2>
        <p>Silakan lengkapi formulir berikut untuk bergabung menjadi anggota Santara Visi.</p>

        <?php if (count($errors) > 0): ?>
            <div class="alert alert-error"><ul>
                <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
            </ul></div>
        <?php endif; ?>

        <form action="keanggotaan.php" method="POST">
            <?= csrf_field() ?>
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
            <input type="date" id="tanggal" name="tanggal" value="<?= e(tanggal_ke_iso($v['tanggal'])) ?>" max="<?= date('Y-m-d') ?>" required>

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
            <input type="password" id="password" name="password" placeholder="Buat kata sandi" minlength="6" maxlength="72" required>

            <button type="submit">Daftar Sekarang</button>
        </form>
        <p>Sudah punya akun? <a href="login_anggota.php">Login Anggota</a><br>
           Pengelola galeri? <a href="login.php">Login sebagai Kurator</a></p>
    </section>
<?php include 'layout/footer.php'; ?>
