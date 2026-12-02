SANTARA VISI 

CARA MENJALANKAN
1. Salin folder ini ke C:/xampp/htdocs/
2. Jalankan Apache dan MySQL di XAMPP
3. Pastikan database db_santaravisi sudah berisi tabel koleksi_karya dan kategori_koleksi
4. Buka http://localhost/Santara_Visi/

HALAMAN
  index.php, katalog.php, detail.php, pameran.php, layanan.php, keanggotaan.php (Pendaftaran Pengguna),
  tentang.php, bantuan.php (tautan di footer), login.php, kurator.php, tambah_koleksi.php

AKUN ANGGOTA (pengunjung)
  keanggotaan.php   : pendaftaran, data disimpan ke MySQL (tabel anggota, anggota_minat)
  login_anggota.php : login dengan email + kata sandi (disimpan sebagai hash)
  akun.php          : halaman akun anggota
  Tabel dibuat otomatis saat halaman dibuka; berkas anggota.sql disediakan untuk import manual.
