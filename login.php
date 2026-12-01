<?php
require_once __DIR__ . '/includes/init.php';

if (sudah_login()) {
    header('Location: kurator.php');
    exit;
}

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(isset($_POST['username']) ? $_POST['username'] : '');
    $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

    if (!csrf_valid()) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($username === '' || $password === '') {
        $error = 'Username dan kata sandi wajib diisi.';
    } elseif (hash_equals(KURATOR_USER, $username) && hash_equals(KURATOR_PASS, $password)) {
        session_regenerate_id(true);          // cegah session fixation
        $_SESSION['kurator'] = KURATOR_USER;
        set_flash('sukses', 'Login berhasil. Selamat datang, Kurator.');
        header('Location: kurator.php');
        exit;
    } else {
        $error = 'Username atau kata sandi salah.';
    }
}

$judul_halaman = 'Login Kurator';
$menu_aktif    = 'login';
include 'layout/header.php';
?>
    <section class="form-container">
        <h2>Login Kurator Galeri</h2>
        <p>Halaman ini khusus Kurator untuk mengelola data koleksi.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <?= csrf_field() ?>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required>

            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </section>
<?php include 'layout/footer.php'; ?>
