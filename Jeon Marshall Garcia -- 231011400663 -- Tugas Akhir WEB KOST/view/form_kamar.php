<?php
$ada_penghuni = !empty($edit_kamar['id_penghuni']);
$tanggal_masuk_form = $ada_penghuni ? $edit_kamar['tanggal_masuk'] : '';
$jatuh_tempo_form = $ada_penghuni ? hitung_jatuh_tempo($tanggal_masuk_form) : '';
?>
<div class="card col-form">
    <h2>Edit Kamar dan Penghuni</h2>

    <form action="controller/kamar_controller.php" method="POST">
        <input type="hidden" name="aksi" value="update_kamar">
        <input type="hidden" name="id_kamar" value="<?php echo (int) $edit_kamar['id_kamar']; ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="no_kamar">Nomor Kamar</label>
                <input
                    type="text"
                    id="no_kamar"
                    name="no_kamar"
                    value="<?php echo htmlspecialchars($edit_kamar['no_kamar'], ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="harga_bulanan">Harga per Bulan (Rp)</label>
                <input
                    type="number"
                    id="harga_bulanan"
                    name="harga_bulanan"
                    min="1000"
                    step="1000"
                    value="<?php echo (int) $edit_kamar['harga_bulanan']; ?>"
                    required
                >
            </div>

            <?php if ($mode_edit_kamar): ?>
                <div class="form-group">
                    <span class="form-label">Status Kamar</span>
                    <div>
                        <span class="badge <?php echo $ada_penghuni ? 'badge-terisi' : 'badge-kosong'; ?>">
                            <?php echo $ada_penghuni ? 'Terisi' : 'Kosong'; ?>
                        </span>
                    </div>
                </div>

                <h3 class="form-section">Penghuni</h3>

                <div class="form-group">
                    <label for="nama_penghuni">Nama Penghuni</label>
                    <input
                        type="text"
                        id="nama_penghuni"
                        name="nama_penghuni"
                        value="<?php echo $ada_penghuni ? htmlspecialchars($edit_kamar['nama_penghuni'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                        <?php echo $ada_penghuni ? 'required' : ''; ?>
                    >
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>
                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        value="<?php echo $ada_penghuni ? htmlspecialchars($edit_kamar['no_hp'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                        <?php echo $ada_penghuni ? 'required' : ''; ?>
                    >
                </div>

                <div class="form-group">
                    <label for="tanggal_masuk">Tanggal Masuk</label>
                    <input
                        type="date"
                        id="tanggal_masuk"
                        name="tanggal_masuk"
                        value="<?php echo htmlspecialchars($tanggal_masuk_form, ENT_QUOTES, 'UTF-8'); ?>"
                        <?php echo $ada_penghuni ? 'required' : ''; ?>
                    >
                </div>

                <div class="form-group">
                    <label for="tanggal_jatuh_tempo">Jatuh Tempo</label>
                    <input
                        type="date"
                        id="tanggal_jatuh_tempo"
                        value="<?php echo htmlspecialchars($jatuh_tempo_form, ENT_QUOTES, 'UTF-8'); ?>"
                        readonly
                    >
                </div>

                <div class="form-group">
                    <label for="lama_sewa">Lama Sewa (Bulan)</label>
                    <input
                        type="number"
                        id="lama_sewa"
                        name="lama_sewa"
                        min="1"
                        max="60"
                        value="<?php echo $ada_penghuni ? (int) $edit_kamar['lama_sewa'] : ''; ?>"
                        <?php echo $ada_penghuni ? 'required' : ''; ?>
                    >
                </div>
            <?php endif; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
            <?php if ($ada_penghuni): ?>
                <a
                    href="controller/penghuni_controller.php?aksi=hapus_penghuni&amp;id=<?php echo (int) $edit_kamar['id_penghuni']; ?>"
                    class="btn btn-secondary"
                    onclick="return confirm('Data penghuni akan dihapus dan kamar menjadi kosong. Lanjutkan?');"
                >Kosongkan Kamar</a>
            <?php else: ?>
                <a
                    href="controller/kamar_controller.php?aksi=hapus_kamar&amp;id=<?php echo (int) $edit_kamar['id_kamar']; ?>"
                    class="btn btn-secondary"
                    onclick="return confirm('Hapus kamar ini?');"
                >Hapus Kamar</a>
            <?php endif; ?>
        </div>
    </form>
</div>
<script>
    const tanggalMasukEdit = document.getElementById('tanggal_masuk');
    const jatuhTempoEdit = document.getElementById('tanggal_jatuh_tempo');

    if (tanggalMasukEdit && jatuhTempoEdit) {
        tanggalMasukEdit.addEventListener('input', function () {
            if (!tanggalMasukEdit.value) {
                jatuhTempoEdit.value = '';
                return;
            }

            const tanggal = new Date(tanggalMasukEdit.value + 'T00:00:00Z');
            tanggal.setUTCDate(tanggal.getUTCDate() + 30);
            jatuhTempoEdit.value = tanggal.toISOString().slice(0, 10);
        });
    }
</script>
