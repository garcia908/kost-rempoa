<div class="card col-tabel">
    <h2>Daftar Kamar Kost</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nomor Kamar</th>
                    <th class="text-right">Harga / Bulan</th>
                    <th class="text-center">Status Kamar</th>
                    <th>Penghuni</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_kamar)): ?>
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data kamar.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftar_kamar as $kamar): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($kamar['no_kamar'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-right">
                                Rp <?php echo number_format((int) $kamar['harga_bulanan'], 0, ',', '.'); ?>
                            </td>
                            <td class="text-center">
                                <?php if ($kamar['status_kamar'] === 'Terisi'): ?>
                                    <span class="badge badge-terisi">Terisi</span>
                                <?php else: ?>
                                    <span class="badge badge-kosong">Kosong</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo !empty($kamar['nama_penghuni']) ? htmlspecialchars($kamar['nama_penghuni'], ENT_QUOTES, 'UTF-8') : '—'; ?></td>
                            <td class="text-center">
                                <a href="index.php?edit_kamar=<?php echo (int) $kamar['id_kamar']; ?>" class="btn btn-edit">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5">
                        Rekap Kamar:
                        Total = <?php echo $rekap_kamar['total_kamar']; ?> kamar |
                        Terisi = <?php echo $rekap_kamar['kamar_terisi']; ?> kamar |
                        Kosong = <?php echo $rekap_kamar['kamar_kosong']; ?> kamar
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
