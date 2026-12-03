<div class="card">
    <h2>Data Penghuni</h2>

    <form action="index.php" method="GET" class="search-bar">
        <input
            type="text"
            name="cari"
            placeholder="Nama penghuni atau kamar"
            value="<?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>"
        >
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($keyword !== ''): ?>
            <a href="index.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama Penghuni</th>
                    <th>Nomor HP</th>
                    <th class="text-center">Kamar</th>
                    <th class="text-right">Harga / Bulan</th>
                    <th class="text-center">Tanggal Masuk</th>
                    <th class="text-center">Lama Sewa</th>
                    <th class="text-right">Total</th>
                    <th class="text-center">Jatuh Tempo</th>
                    <th class="text-center">Status Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_penghuni)): ?>
                    <tr>
                        <td colspan="9" class="text-center">
                            <?php echo $keyword !== '' ? 'Data penghuni tidak ditemukan untuk pencarian "' . htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') . '".' : 'Belum ada data penghuni kost.'; ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftar_penghuni as $p): ?>
                        <?php
                        $status_tampil = cek_keterangan_status_bayar($p['jatuh_tempo']);
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['nama_penghuni'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($p['no_hp'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($p['no_kamar'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-right">
                                Rp <?php echo number_format((int) $p['harga_bulanan'], 0, ',', '.'); ?>
                            </td>
                            <td class="text-center"><?php echo date('d-m-Y', strtotime($p['tanggal_masuk'])); ?></td>
                            <td class="text-center"><?php echo (int) $p['lama_sewa']; ?> bulan</td>
                            <td class="text-right">
                                Rp <?php echo number_format((int) $p['total_bayar'], 0, ',', '.'); ?>
                            </td>
                            <td class="text-center"><?php echo date('d-m-Y', strtotime($p['jatuh_tempo'])); ?></td>
                            <td class="text-center">
                                <?php if ($status_tampil === 'Jatuh Tempo'): ?>
                                    <span class="badge badge-tempo">Jatuh Tempo</span>
                                <?php else: ?>
                                    <span class="badge badge-lunas">Aktif/Lunas</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="text-right">
                        <?php echo $keyword !== '' ? 'Total Pemasukan (Hasil Pencarian):' : 'Total Seluruh Pemasukan Kost:'; ?>
                    </td>
                    <td class="text-right">
                        Rp <?php echo number_format($total_pemasukan, 0, ',', '.'); ?>
                    </td>
                    <td colspan="2">
                        Kamar Terisi: <?php echo $rekap_kamar['kamar_terisi']; ?> |
                        Kamar Kosong: <?php echo $rekap_kamar['kamar_kosong']; ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
