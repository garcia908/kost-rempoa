<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../model/kamar_model.php';
require_once __DIR__ . '/../model/penghuni_model.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';

    if ($aksi === 'tambah_kamar') {
        $no_kamar = isset($_POST['no_kamar']) ? trim($_POST['no_kamar']) : '';
        $harga_bulanan = isset($_POST['harga_bulanan']) ? (int) $_POST['harga_bulanan'] : 0;

        if ($no_kamar === '' || $harga_bulanan <= 0) {
            header("Location: ../index.php?status=validasi_kamar_gagal");
            exit;
        }

        if (cek_duplikat_no_kamar($con, $no_kamar)) {
            header("Location: ../index.php?status=kamar_duplikat");
            exit;
        }

        if (insert_kamar($con, $no_kamar, $harga_bulanan)) {
            header("Location: ../index.php?status=kamar_tambah_sukses");
        } else {
            header("Location: ../index.php?status=kamar_gagal");
        }
        exit;
    }

    if ($aksi === 'update_kamar') {
        $id_kamar = isset($_POST['id_kamar']) ? (int) $_POST['id_kamar'] : 0;
        $no_kamar = isset($_POST['no_kamar']) ? trim($_POST['no_kamar']) : '';
        $harga_bulanan = isset($_POST['harga_bulanan']) ? (int) $_POST['harga_bulanan'] : 0;
        $nama_penghuni = isset($_POST['nama_penghuni']) ? trim($_POST['nama_penghuni']) : '';
        $no_hp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
        $tanggal_masuk = isset($_POST['tanggal_masuk']) ? trim($_POST['tanggal_masuk']) : '';
        $lama_sewa = isset($_POST['lama_sewa']) ? (int) $_POST['lama_sewa'] : 0;

        if ($id_kamar <= 0 || $no_kamar === '' || $harga_bulanan <= 0) {
            header("Location: ../index.php?status=validasi_kamar_gagal");
            exit;
        }

        $kamar_lama = get_kamar_with_penghuni_by_id($con, $id_kamar);
        if (!$kamar_lama) {
            header("Location: ../index.php?status=kamar_tidak_ditemukan");
            exit;
        }

        if (cek_duplikat_no_kamar($con, $no_kamar, $id_kamar)) {
            header("Location: ../index.php?status=kamar_duplikat");
            exit;
        }

        $ada_input_penghuni = ($nama_penghuni !== '' || $no_hp !== '' || $tanggal_masuk !== '' || $lama_sewa > 0);
        $data_penghuni_lengkap = (
            $nama_penghuni !== '' && $no_hp !== '' &&
            hitung_jatuh_tempo($tanggal_masuk) !== false && $lama_sewa > 0
        );
        $id_penghuni = !empty($kamar_lama['id_penghuni']) ? (int) $kamar_lama['id_penghuni'] : 0;

        if (($id_penghuni > 0 && !$data_penghuni_lengkap) ||
            ($ada_input_penghuni && !$data_penghuni_lengkap)
        ) {
            header("Location: ../index.php?status=validasi_penghuni_gagal");
            exit;
        }

        if (!mysqli_begin_transaction($con)) {
            header("Location: ../index.php?status=kamar_gagal");
            exit;
        }

        $berhasil = update_kamar($con, $id_kamar, $no_kamar, $harga_bulanan);

        if ($berhasil && $data_penghuni_lengkap) {
            $tanggal_jatuh_tempo = hitung_jatuh_tempo($tanggal_masuk);
            $total_bayar = hitung_total_bayar($harga_bulanan, $lama_sewa);
            $status_bayar = hitung_status_bayar_db($tanggal_jatuh_tempo);

            if ($id_penghuni > 0) {
                $berhasil = update_penghuni(
                    $con,
                    $id_penghuni,
                    $id_kamar,
                    $nama_penghuni,
                    $no_hp,
                    $tanggal_masuk,
                    $lama_sewa,
                    $total_bayar,
                    $tanggal_jatuh_tempo,
                    $status_bayar
                );
            } else {
                $berhasil = insert_penghuni(
                    $con,
                    $id_kamar,
                    $nama_penghuni,
                    $no_hp,
                    $tanggal_masuk,
                    $lama_sewa,
                    $total_bayar,
                    $tanggal_jatuh_tempo,
                    $status_bayar
                );
                if ($berhasil) {
                    $berhasil = update_status_kamar($con, $id_kamar, 'Terisi');
                }
            }
        }

        if ($berhasil && mysqli_commit($con)) {
            header("Location: ../index.php?status=kamar_update_sukses");
        } else {
            mysqli_rollback($con);
            header("Location: ../index.php?status=kamar_gagal");
        }
        exit;
    }
}

if (isset($_GET['aksi']) && $_GET['aksi'] === 'hapus_kamar') {
    $id_kamar = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    if ($id_kamar <= 0) {
        header("Location: ../index.php?status=kamar_gagal");
        exit;
    }

    $kamar = get_kamar_by_id($con, $id_kamar);
    if (!$kamar) {
        header("Location: ../index.php?status=kamar_tidak_ditemukan");
        exit;
    }

    if ($kamar['status_kamar'] === 'Terisi') {
        header("Location: ../index.php?status=kamar_terisi_gagal");
        exit;
    }

    if (delete_kamar($con, $id_kamar)) {
        header("Location: ../index.php?status=kamar_hapus_sukses");
    } else {
        header("Location: ../index.php?status=kamar_gagal");
    }
    exit;
}

header("Location: ../index.php");
exit;
?>
