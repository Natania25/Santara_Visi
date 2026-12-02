<?php
// login_anggota.php - login pengunjung yang sudah mendaftar (data dari tabel anggota)
require_once __DIR__ . '/includes/init.php';
include_once 'service/database.php';
siapkan_tabel_anggota($koneksi);

if (anggota_login()) {
    header('Location: akun.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = strtolower(trim(isset($_POST['email']) ? $_POST['email'] : ''));
    $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

    if (!csrf_valid()) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($email === '' || $password === '') {
        $error = 'Email dan kata sandi wajib diisi.';
    } else {
        $baris = null;
        $stmt  = mysqli_prepare($koneksi,
            "SELECT id_anggota, nama_lengkap, kategori_anggota, kata_sandi FROM anggota WHERE email = ? LIMIT 1");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $email);
            mysqli_stmt_execute($stmt);
            $hasil = mysqli_stmt_get_result($stmt);
            $baris = $hasil ? mysqli_fetch_assoc($hasil) : null;
            mysqli_stmt_close($stmt);
        }

        // password_verify membandingkan kata sandi dengan hash di database
        if ($baris && password_verify($password, $baris['kata_sandi'])) {
            session_regenerate_id(true);          // cegah session fixation
            $_SESSION['anggota'] = [
                'id'       => (int)$baris['id_anggota'],
                'nama'     => $baris['nama_lengkap'],
                'kategori' => $baris['kategori_anggota'],
            ];
            set_flash('sukses', 'Login berhasil. Selamat datang, ' . $baris['nama_lengkap'] . '.');
            header('Location: akun.php');
            exit;
        }
        $error = 'Email atau kata sandi salah.';   // pesan sama agar tidak membocorkan email terdaftar
    }
}

$judul_halaman = 'Login Anggota';
$menu_aktif    = 'masuk';
include 'layout/header.php';
?>
    <section class="form-container">
        <h2>Login Anggota</h2>
        <p>Masuk dengan email dan kata sandi yang Anda daftarkan.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login_anggota.php">
            <?= csrf_field() ?>
            <label for="email">Alamat Email</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
        <p>Belum punya akun? <a href="keanggotaan.php">Daftar di sini</a>.<br>
           Pengelola galeri? <a href="login.php">Login sebagai Kurator</a></p>
    </section>
<?php include 'layout/footer.php'; ?>
