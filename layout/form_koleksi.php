<?php
// layout/form_koleksi.php - formulir koleksi (dipakai tambah_koleksi.php & kurator_form.php)
// Variabel dari halaman pemanggil: $mode, $aksi_url, $karya (array), $kategori (array id => nama)
?>
        <form method="POST" action="<?= e($aksi_url) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <p class="helper-text">
                Kolom bertanda <span class="wajib">*</span> wajib diisi.
            </p>

            <label for="nomor_inventaris">
                 No. Inventaris<?php if ($mode !== 'edit'): ?>
                <span class="wajib">*</span><?php endif; ?>
            </label>
            <input type="text" id="nomor_inventaris" name="nomor_inventaris" value="<?= e($karya['nomor_inventaris']) ?>"
                   placeholder="INV-2026-011" maxlength="30" <?= $mode === 'edit' ? 'readonly' : 'required' ?>>

           <label for="judul_koleksi">Judul Karya <span class="wajib">*</span></label>
            <input type="text" id="judul_koleksi" name="judul_koleksi" value="<?= e($karya['judul_koleksi']) ?>" maxlength="150" required>

            <label for="seniman">Seniman <span class="wajib">*</span></label>
            <input type="text" id="seniman" name="seniman" value="<?= e($karya['seniman']) ?>" maxlength="100" required>

            <label for="tahun_pembuatan">Tahun Pembuatan <span class="wajib">*</span></label>
            <input type="number" id="tahun_pembuatan" name="tahun_pembuatan" value="<?= e($karya['tahun_pembuatan']) ?>"
                   min="1000" max="<?= date('Y') ?>" required>

            <label for="tahun_perolehan">Tahun Perolehan <span class="wajib">*</span></label>
            <input type="number" id="tahun_perolehan" name="tahun_perolehan" value="<?= e($karya['tahun_perolehan']) ?>"
                   min="1901" max="<?= date('Y') ?>" required>

            <label for="id_kategori_koleksi">Kategori <span class="wajib">*</span></label>
            <select id="id_kategori_koleksi" name="id_kategori_koleksi" required>
                <?php foreach ($kategori as $id_kat => $nama_kat): ?>
                    <option value="<?= (int)$id_kat ?>"<?= (int)$karya['id_kategori_koleksi'] === (int)$id_kat ? ' selected' : '' ?>><?= e($nama_kat) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="medium">Medium / Teknik <span class="wajib">*</span></label>
            <input type="text" id="medium" name="medium" value="<?= e($karya['medium']) ?>"
                   placeholder="Cat minyak di atas kanvas" maxlength="100" required>

           <label for="ruang_pamer">Ruang Pamer <span class="wajib">*</span></label>
            <input type="text" id="ruang_pamer" name="ruang_pamer" value="<?= e($karya['ruang_pamer']) ?>"
                   placeholder="Ruang A - Abstrak" maxlength="60" required>

            <label for="deskripsi_kuratorial">Deskripsi Kuratorial</label>
            <textarea id="deskripsi_kuratorial" name="deskripsi_kuratorial" rows="5"><?= e($karya['deskripsi_kuratorial']) ?></textarea>

            <?php $gambar_saat_ini = isset($gambar_saat_ini) ? (string)$gambar_saat_ini : ''; ?>
            <label for="file_gambar">Foto Karya (opsional)</label>
            <?php if ($gambar_saat_ini !== ''): ?>
                <div class="foto-saat-ini">
                    <img src="koleksi_unggulan/<?= e($gambar_saat_ini) ?>" alt="Foto karya saat ini">
                    <small>Foto saat ini. Pilih berkas baru untuk menggantinya.</small>
                </div>
            <?php endif; ?>
            <input type="file" id="file_gambar" name="file_gambar" accept="image/jpeg,image/png,image/webp">
            <p class="helper-text">Format JPG, PNG, atau WEBP, maksimal 3 MB.</p>

            <button type="submit"><?= $mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Karya' ?></button>
            <p><a href="kurator.php">Batal dan kembali</a></p>
        </form>
