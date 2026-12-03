<?php
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    $pesan = '';
    $tipe = 'alert-sukses';

    switch ($status) {
        case 'kamar_tambah_sukses':
            $pesan = 'Data kamar baru berhasil ditambahkan.';
            break;
        case 'kamar_update_sukses':
            $pesan = 'Perubahan berhasil disimpan.';
            break;
        case 'kamar_hapus_sukses':
            $pesan = 'Data kamar berhasil dihapus.';
            break;
        case 'kamar_duplikat':
            $pesan = 'Gagal: Nomor kamar sudah terdaftar, gunakan nomor lain.';
            $tipe = 'alert-gagal';
            break;
        case 'kamar_terisi_gagal':
            $pesan = 'Gagal: Kamar masih berstatus Terisi. Hapus/keluarkan penghuni terlebih dahulu.';
            $tipe = 'alert-gagal';
            break;
        case 'kamar_sudah_terisi':
            $pesan = 'Gagal: Kamar yang dipilih sudah terisi penghuni lain.';
            $tipe = 'alert-gagal';
            break;
        case 'validasi_kamar_gagal':
            $pesan = 'Gagal: Nomor kamar wajib diisi dan harga bulanan harus lebih dari 0.';
            $tipe = 'alert-gagal';
            break;
        case 'kamar_gagal':
        case 'kamar_tidak_ditemukan':
            $pesan = 'Terjadi kesalahan saat memproses data kamar.';
            $tipe = 'alert-gagal';
            break;

        case 'penghuni_tambah_sukses':
            $pesan = 'Data penghuni berhasil disimpan dan status kamar otomatis berubah menjadi Terisi.';
            break;
        case 'penghuni_update_sukses':
            $pesan = 'Data penghuni dan perhitungan sewa berhasil diperbarui.';
            break;
        case 'penghuni_hapus_sukses':
            $pesan = 'Data penghuni berhasil dihapus dan status kamar otomatis kembali Kosong.';
            break;
        case 'validasi_penghuni_gagal':
            $pesan = 'Gagal: Semua field penghuni wajib diisi dengan benar (lama sewa minimal 1 bulan).';
            $tipe = 'alert-gagal';
            break;
        case 'penghuni_gagal':
            $pesan = 'Terjadi kesalahan saat memproses data penghuni.';
            $tipe = 'alert-gagal';
            break;
    }

    if ($pesan !== '') {
        echo '<div class="alert ' . $tipe . '">' . htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') . '</div>';
    }
}
?>
