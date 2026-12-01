<?php
// ============================================================
// functions.php - fungsi bantu (helper) proyek Santara Visi
// Berisi fungsi Model (akses MySQL), session, CSRF, dan flash.
// ============================================================

/** Escape output agar aman dari XSS. */
function e($teks)
{
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

/** Format angka menjadi Rupiah, contoh: Rp 12.000 */
function rupiah($angka)
{
    return 'Rp ' . number_format((int)$angka, 0, ',', '.');
}

/* ---------------- MODEL: DATA KOLEKSI (MySQL) ---------------- */

/** Kueri dasar: koleksi_karya digabung (JOIN) dengan kategori_koleksi. */
function sql_dasar_koleksi()
{
    return "SELECT koleksi_karya.id_koleksi, koleksi_karya.nomor_inventaris,
                   koleksi_karya.judul_koleksi, koleksi_karya.seniman,
                   koleksi_karya.tahun_pembuatan, koleksi_karya.tahun_perolehan,
                   kategori_koleksi.nama_kategori, koleksi_karya.medium,
                   koleksi_karya.ruang_pamer, koleksi_karya.deskripsi_kuratorial,
                   koleksi_karya.file_gambar
            FROM koleksi_karya
            JOIN kategori_koleksi
                ON koleksi_karya.id_kategori_koleksi = kategori_koleksi.id_kategori_koleksi";
}

/**
 * Opsi filter katalog: koleksi galeri hanya Lukisan dan Digital Art.
 */
function opsi_filter_katalog()
{
    return [
        'kategori' => [
            'lukisan'     => ['label' => 'Lukisan',     'isi' => ['Lukisan']],
            'digital-art' => ['label' => 'Digital Art', 'isi' => ['Digital Art']],
        ],
    ];
}

/** Membaca dan menyaring parameter filter dari $_GET (hanya kunci yang dikenal). */
function baca_filter(array $get)
{
    $opsi   = opsi_filter_katalog();
    $filter = ['kategori' => [], 'seniman' => ''];

    foreach (['kategori'] as $jenis) {
        if (isset($get[$jenis]) && is_array($get[$jenis])) {
            foreach ($get[$jenis] as $kunci) {
                if (is_string($kunci) && isset($opsi[$jenis][$kunci])) {
                    $filter[$jenis][] = $kunci;
                }
            }
        }
    }
    if (isset($get['seniman']) && is_string($get['seniman'])) {
        $filter['seniman'] = trim($get['seniman']);
    }
    return $filter;
}

/**
 * Mengambil daftar koleksi. Parameter:
 *  $kata   : kata kunci (judul, seniman, kategori, tahun pembuatan, nomor inventaris)
 *  $batas  : jumlah baris maksimal (0 = semua)
 *  $filter : hasil baca_filter() (+ opsional 'nama_kategori')
 *  $kecuali: nomor inventaris yang dikeluarkan dari hasil
 * Mengembalikan mysqli_result (dibaca dengan mysqli_fetch_assoc) atau false.
 */
function ambil_koleksi($koneksi, $kata = '', $batas = 0, array $filter = [], $kecuali = '')
{
    $opsi  = opsi_filter_katalog();
    $where = [];
    $tipe  = '';
    $param = [];
    $kata  = trim((string)$kata);

    if ($kata !== '') {
        $where[] = "(koleksi_karya.judul_koleksi LIKE ?
                  OR koleksi_karya.seniman LIKE ?
                  OR kategori_koleksi.nama_kategori LIKE ?
                  OR CAST(koleksi_karya.tahun_pembuatan AS CHAR) LIKE ?
                  OR koleksi_karya.nomor_inventaris LIKE ?)";
        // Escape karakter khusus LIKE (% dan _) agar dibaca sebagai teks biasa
        $like  = '%' . addcslashes($kata, '%_\\') . '%';
        $tipe .= 'sssss';
        array_push($param, $like, $like, $like, $like, $like);
    }

    // Filter kategori (dipetakan ke nama kategori)
    if (!empty($filter['kategori'])) {
        $nama = [];
        foreach ($filter['kategori'] as $kunci) {
            if (isset($opsi['kategori'][$kunci])) {
                $nama = array_merge($nama, $opsi['kategori'][$kunci]['isi']);
            }
        }
        $nama = array_values(array_unique($nama));
        if (count($nama) > 0) {
            $where[] = "kategori_koleksi.nama_kategori IN (" . implode(',', array_fill(0, count($nama), '?')) . ")";
            $tipe   .= str_repeat('s', count($nama));
            $param   = array_merge($param, $nama);
        }
    }

    if (!empty($filter['seniman'])) {
        $where[]  = "koleksi_karya.seniman LIKE ?";
        $tipe    .= 's';
        $param[]  = '%' . addcslashes($filter['seniman'], '%_\\') . '%';
    }
    if (!empty($filter['nama_kategori'])) {
        $where[]  = "kategori_koleksi.nama_kategori = ?";
        $tipe    .= 's';
        $param[]  = $filter['nama_kategori'];
    }
    if ($kecuali !== '') {
        $where[]  = "koleksi_karya.nomor_inventaris <> ?";
        $tipe    .= 's';
        $param[]  = $kecuali;
    }

    $sql = sql_dasar_koleksi();
    if (count($where) > 0) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }
    $sql .= " ORDER BY koleksi_karya.id_koleksi ASC";
    if ((int)$batas > 0) {
        $sql .= " LIMIT " . (int)$batas;
    }

    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) {
        return false;
    }
    if ($tipe !== '') {
        mysqli_stmt_bind_param($stmt, $tipe, ...$param);
    }
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_get_result($stmt);
}

/* ---------------- UNGGAH FOTO KARYA ---------------- */

define('FOLDER_GAMBAR', __DIR__ . '/../koleksi_unggulan/');
define('MAKS_UKURAN_GAMBAR', 3 * 1024 * 1024);   // 3 MB

/**
 * Memproses berkas foto dari formulir ($_FILES['file_gambar']).
 * Mengembalikan [nama_berkas | null, pesan_error | null].
 * Tidak ada berkas dipilih => [null, null] (foto bersifat opsional).
 */
function proses_unggah_gambar($berkas, $nomor_inventaris)
{
    if (!is_array($berkas) || !isset($berkas['error']) || $berkas['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if ($berkas['error'] === UPLOAD_ERR_INI_SIZE || $berkas['error'] === UPLOAD_ERR_FORM_SIZE) {
        return [null, 'Ukuran foto melebihi batas server (maksimal 3 MB).'];
    }
    if ($berkas['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Foto gagal diunggah (kode kesalahan ' . (int)$berkas['error'] . ').'];
    }
    if ($berkas['size'] > MAKS_UKURAN_GAMBAR) {
        return [null, 'Ukuran foto maksimal 3 MB.'];
    }
    if (!is_uploaded_file($berkas['tmp_name'])) {
        return [null, 'Berkas foto tidak valid.'];
    }

    // Periksa isi berkas yang sebenarnya (bukan hanya ekstensi)
    $info     = @getimagesize($berkas['tmp_name']);
    $ekstensi = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if ($info === false || !isset($ekstensi[$info[2]])) {
        return [null, 'Format foto harus JPG, PNG, atau WEBP.'];
    }

    if (!is_dir(FOLDER_GAMBAR)) {
        @mkdir(FOLDER_GAMBAR, 0755, true);
    }
    // Nama aman buatan sistem: nomor inventaris + kode acak
    $dasar = trim(strtolower(preg_replace('/[^A-Za-z0-9]+/', '_', $nomor_inventaris)), '_');
    $nama  = $dasar . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi[$info[2]];

    if (!move_uploaded_file($berkas['tmp_name'], FOLDER_GAMBAR . $nama)) {
        return [null, 'Foto gagal disimpan ke folder koleksi_unggulan.'];
    }
    return [$nama, null];
}

/**
 * Menghapus berkas foto hasil unggahan bila tidak dipakai koleksi lain.
 * Foto bawaan (Interchange.webp, dsb.) tidak pernah dihapus.
 */
function hapus_gambar_jika_tidak_dipakai($koneksi, $nama)
{
    $nama = basename((string)$nama);
    if (!preg_match('/_[0-9a-f]{8}\.(jpg|png|webp)$/', $nama)) {
        return;
    }
    $stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS jml FROM koleksi_karya WHERE file_gambar = ?");
    if (!$stmt) {
        return;
    }
    mysqli_stmt_bind_param($stmt, 's', $nama);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $baris = $hasil ? mysqli_fetch_assoc($hasil) : null;
    mysqli_stmt_close($stmt);
    if ($baris && (int)$baris['jml'] === 0 && is_file(FOLDER_GAMBAR . $nama)) {
        @unlink(FOLDER_GAMBAR . $nama);
    }
}

/** Mengambil satu koleksi berdasarkan nomor inventaris (array asosiatif atau null). */
function cari_by_inv($koneksi, $no)
{
    $sql  = sql_dasar_koleksi() . " WHERE koleksi_karya.nomor_inventaris = ? LIMIT 1";
    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) {
        return null;
    }
    mysqli_stmt_bind_param($stmt, 's', $no);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $baris = $hasil ? mysqli_fetch_assoc($hasil) : null;
    mysqli_stmt_close($stmt);
    return $baris ? $baris : null;
}

/** Daftar kategori dari tabel kategori_koleksi: [id => nama]. */
function daftar_kategori($koneksi)
{
    $daftar = [];
    $hasil  = mysqli_query($koneksi,
        "SELECT id_kategori_koleksi, nama_kategori FROM kategori_koleksi ORDER BY id_kategori_koleksi");
    if ($hasil) {
        while ($row = mysqli_fetch_assoc($hasil)) {
            $daftar[(int)$row['id_kategori_koleksi']] = $row['nama_kategori'];
        }
    }
    return $daftar;
}

/** Validasi masukan formulir koleksi. Mengembalikan array pesan kesalahan. */
function validasi_koleksi($koneksi, array $in, $mode)
{
    $errors = [];

    if ($mode === 'tambah') {
        if ($in['nomor_inventaris'] === '') {
            $errors[] = 'No. Inventaris wajib diisi.';
        } elseif (!preg_match('/^[A-Z0-9\-\/]{3,30}$/', $in['nomor_inventaris'])) {
            $errors[] = 'No. Inventaris hanya boleh huruf, angka, "-" atau "/" (3-30 karakter).';
        } elseif (cari_by_inv($koneksi, $in['nomor_inventaris']) !== null) {
            $errors[] = 'No. Inventaris sudah dipakai karya lain.';
        }
    }
    if ($in['judul_koleksi'] === '')  { $errors[] = 'Judul karya wajib diisi.'; }
    if ($in['seniman'] === '')        { $errors[] = 'Nama seniman wajib diisi.'; }
    if ($in['medium'] === '')         { $errors[] = 'Medium/teknik wajib diisi.'; }
    if ($in['ruang_pamer'] === '')    { $errors[] = 'Ruang pamer wajib diisi.'; }

    if (strlen($in['judul_koleksi']) > 150) { $errors[] = 'Judul maksimal 150 karakter.'; }
    if (strlen($in['seniman']) > 100)       { $errors[] = 'Nama seniman maksimal 100 karakter.'; }
    if (strlen($in['medium']) > 100)        { $errors[] = 'Medium maksimal 100 karakter.'; }
    if (strlen($in['ruang_pamer']) > 60)    { $errors[] = 'Ruang pamer maksimal 60 karakter.'; }

    $tahun_ini = (int)date('Y');
    if (!ctype_digit($in['tahun_pembuatan'])
        || (int)$in['tahun_pembuatan'] < 1000 || (int)$in['tahun_pembuatan'] > $tahun_ini) {
        $errors[] = 'Tahun pembuatan harus berupa angka antara 1000 dan ' . $tahun_ini . '.';
    }
    if (!ctype_digit($in['tahun_perolehan'])
        || (int)$in['tahun_perolehan'] < 1901 || (int)$in['tahun_perolehan'] > $tahun_ini) {
        $errors[] = 'Tahun perolehan harus berupa angka antara 1901 dan ' . $tahun_ini . '.';
    }
    if (!array_key_exists((int)$in['id_kategori_koleksi'], daftar_kategori($koneksi))) {
        $errors[] = 'Kategori tidak valid.';
    }
    return $errors;
}

/* ---------------- SESSION, LOGIN, CSRF, FLASH ---------------- */

function sudah_login()
{
    return !empty($_SESSION['kurator']);
}

function wajib_login()
{
    if (!sudah_login()) {
        set_flash('error', 'Silakan login sebagai Kurator terlebih dahulu.');
        header('Location: login.php');
        exit;
    }
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid()
{
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function ambil_flash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}
