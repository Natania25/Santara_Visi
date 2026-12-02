-- ============================================================
-- Tabel anggota (pengunjung terdaftar) - Santara Visi
-- Jalankan pada database db_santaravisi (phpMyAdmin > Import / SQL)
-- ============================================================
USE `db_santaravisi`;

CREATE TABLE IF NOT EXISTS `anggota` (
  `id_anggota`       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_lengkap`     VARCHAR(100) NOT NULL,
  `email`            VARCHAR(100) NOT NULL,
  `telepon`          VARCHAR(13)  NOT NULL,
  `tanggal_lahir`    DATE         NOT NULL,
  `jenis_kelamin`    ENUM('Laki-laki','Perempuan') NOT NULL,
  `kategori_anggota` ENUM('Pelajar','Mahasiswa','Umum','Peneliti') NOT NULL,
  `kata_sandi`       VARCHAR(255) NOT NULL,   -- hasil password_hash(), bukan teks asli
  `tanggal_daftar`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_anggota`),
  UNIQUE KEY `uq_anggota_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Minat koleksi bersifat jamak (checkbox), maka dipisah ke tabel sendiri
-- agar memenuhi 1NF (tidak menyimpan beberapa nilai dalam satu kolom).
CREATE TABLE IF NOT EXISTS `anggota_minat` (
  `id_anggota` INT UNSIGNED NOT NULL,
  `minat`      VARCHAR(30)  NOT NULL,
  PRIMARY KEY (`id_anggota`, `minat`),
  CONSTRAINT `fk_minat_anggota` FOREIGN KEY (`id_anggota`)
    REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
