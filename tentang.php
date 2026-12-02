<?php
// tentang.php - Tentang Kami (Level 1 site map)
// Level 2: Profil Galeri, Visi & Misi Digital, Informasi Kepemilikan
require_once __DIR__ . '/includes/init.php';
$judul_halaman = 'Tentang Kami';
$menu_aktif    = 'tentang';
include 'layout/header.php';
?>
    <section id="profil">
        <h2>Profil Galeri</h2>
        <p>
            Galeri Seni Digital &amp; Kontemporer "Santara Visi" adalah galeri hibrida (digital dan fisik) yang berlokasi
            di Kawasan Seni dan Budaya Dago, Kota Bandung, Jawa Barat. Galeri menyelenggarakan pameran seni rupa
            kontemporer dan seni digital interaktif, mempreservasi arsip kuratorial, memfasilitasi seniman lokal dan
            internasional, serta menyediakan repositori seni untuk edukasi dan riset publik.
        </p>
    </section>

    <section id="visi">
        <h2>Visi &amp; Misi Digital</h2>
        <p>
            Visi: membangun sistem informasi web berbasis platform hibrida yang berfungsi sebagai portal katalog
            interaktif, ruang pameran, dan repositori arsip seni bagi seniman, kurator, dan publik.
        </p>
        <p>Misi:</p>
        <ul class="daftar-biasa">
            <li>Menyediakan akses pameran secara terus-menerus melalui internet tanpa batas lokasi dan waktu.</li>
            <li>Mempreservasi karya melalui aset digital agar pameran tidak membahayakan kondisi karya asli.</li>
            <li>Mengolah data karya menjadi informasi terstruktur sehingga pencarian dan analisis karya lebih mudah.</li>
            <li>Menghadirkan pengalaman menelusuri galeri dengan metafora ruang pamer.</li>
        </ul>
    </section>

    <section id="kepemilikan">
        <h2>Informasi Kepemilikan</h2>
        <p>
            Informasi koleksi, metadata, dan citra digital pada situs ini dikelola oleh Galeri Seni Digital &amp;
            Kontemporer Santara Visi. Hak cipta karya tetap berada pada seniman atau pemegang hak masing-masing.
            Pemanfaatan untuk pembelajaran dan penelitian hendaknya mencantumkan sumber, yaitu nomor inventaris
            koleksi dan nama Santara Visi.
        </p>
    </section>
<?php include 'layout/footer.php'; ?>
