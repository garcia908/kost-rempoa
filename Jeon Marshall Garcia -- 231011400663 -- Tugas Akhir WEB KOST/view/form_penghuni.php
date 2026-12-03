<?php
$mode_edit_penghuni = ($edit_penghuni !== null);
$tanggal_masuk_form = $mode_edit_penghuni ? $edit_penghuni['tanggal_masuk'] : date('Y-m-d');
$jatuh_tempo_form = hitung_jatuh_tempo($tanggal_masuk_form);

$pilihan_kamar = [];
if ($mode_edit_penghuni) {
    $kamar_saat_ini = get_kamar_by_id($con, $edit_penghuni['id_kamar']);
    if ($kamar_saat_ini) {
        $pilihan_kamar[] = $kamar_saat_ini;
    }
}
foreach ($daftar_kamar_kosong as $kamar_kosong) {
    $pilihan_kamar[] = $kamar_kosong;
}
?>
<div class="card">
    <h2><?php echo $mode_edit_penghuni ? 'Edit Penghuni' : 'Tambah Penghuni'; ?></h2>

    <form action="controller/penghuni_controller.php" method="POST">
        <?php if ($mode_edit_penghuni): ?>
            <input type="hidden" name="aksi" value="update_penghuni">
            <input type="hidden" name="id_penghuni" value="<?php echo (int) $edit_penghuni['id_penghuni']; ?>">
        <?php else: ?>
            <input type="hidden" name="aksi" value="tambah_penghuni">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="nama_penghuni">Nama Penghuni</label>
                <input
                    type="text"
                    id="nama_penghuni"
                    name="nama_penghuni"
                    value="<?php echo $mode_edit_penghuni ? htmlspecialchars($edit_penghuni['nama_penghuni'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    value="<?php echo $mode_edit_penghuni ? htmlspecialchars($edit_penghuni['no_hp'], ENT_QUOTES, 'UTF-8') : ''; ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="id_kamar">Pilih Nomor Kamar</label>
                <select id="id_kamar" name="id_kamar" required>
                    <option value="">
                        <?php echo empty($pilihan_kamar) ? 'Tidak ada kamar kosong' : 'Pilih kamar kosong'; ?>
                    </option>
                    <?php foreach ($pilihan_kamar as $pk): ?>
                        <?php
                        $selected = ($mode_edit_penghuni && (int) $edit_penghuni['id_kamar'] === (int) $pk['id_kamar']) ? 'selected' : '';
                        $label_kamar = $pk['no_kamar'] . ' - Rp ' . number_format((int) $pk['harga_bulanan'], 0, ',', '.') . '/bln';
                        if ($mode_edit_penghuni && (int) $edit_penghuni['id_kamar'] === (int) $pk['id_kamar']) {
                            $label_kamar .= ' (saat ini)';
                        }
                        ?>
                        <option value="<?php echo (int) $pk['id_kamar']; ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($label_kamar, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="baru">Buat kamar baru</option>
                </select>
            </div>

            <div class="form-group" id="form-kamar-baru" hidden>
                <label for="no_kamar_baru">Nomor Kamar Baru</label>
                <input type="text" id="no_kamar_baru" name="no_kamar_baru">
            </div>

            <div class="form-group" id="form-harga-kamar-baru" hidden>
                <label for="harga_kamar_baru">Harga per Bulan (Rp)</label>
                <input type="number" id="harga_kamar_baru" name="harga_kamar_baru" min="1000" step="1000">
            </div>

            <div class="form-group">
                <label for="tanggal_masuk">Tanggal Masuk</label>
                <input
                    type="date"
                    id="tanggal_masuk"
                    name="tanggal_masuk"
                    value="<?php echo htmlspecialchars($tanggal_masuk_form, ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tanggal_jatuh_tempo">Jatuh Tempo</label>
                <input type="date" id="tanggal_jatuh_tempo" value="<?php echo htmlspecialchars($jatuh_tempo_form, ENT_QUOTES, 'UTF-8'); ?>" readonly>
            </div>

            <div class="form-group">
                <label for="lama_sewa">Lama Sewa (Bulan)</label>
                <input
                    type="number"
                    id="lama_sewa"
                    name="lama_sewa"
                    min="1"
                    max="60"
                    value="<?php echo $mode_edit_penghuni ? (int) $edit_penghuni['lama_sewa'] : 1; ?>"
                    required
                >
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <?php echo $mode_edit_penghuni ? 'Simpan Perubahan' : 'Simpan'; ?>
            </button>
            <?php if ($mode_edit_penghuni): ?>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            <?php endif; ?>
        </div>
    </form>
</div>
<script>
    const tanggalMasuk = document.getElementById('tanggal_masuk');
    const tanggalJatuhTempo = document.getElementById('tanggal_jatuh_tempo');
    const pilihanKamar = document.getElementById('id_kamar');
    const formKamarBaru = document.getElementById('form-kamar-baru');
    const formHargaKamarBaru = document.getElementById('form-harga-kamar-baru');
    const noKamarBaru = document.getElementById('no_kamar_baru');
    const hargaKamarBaru = document.getElementById('harga_kamar_baru');

    function aturFormKamarBaru() {
        const buatKamarBaru = pilihanKamar.value === 'baru';
        formKamarBaru.hidden = !buatKamarBaru;
        formHargaKamarBaru.hidden = !buatKamarBaru;
        noKamarBaru.required = buatKamarBaru;
        hargaKamarBaru.required = buatKamarBaru;
    }

    pilihanKamar.addEventListener('change', aturFormKamarBaru);
    aturFormKamarBaru();

    tanggalMasuk.addEventListener('input', function () {
        if (!tanggalMasuk.value) {
            tanggalJatuhTempo.value = '';
            return;
        }

        const tanggal = new Date(tanggalMasuk.value + 'T00:00:00Z');
        tanggal.setUTCDate(tanggal.getUTCDate() + 30);
        tanggalJatuhTempo.value = tanggal.toISOString().slice(0, 10);
    });
</script>
