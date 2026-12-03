<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../model/kamar_model.php';
require_once __DIR__ . '/../model/penghuni_model.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = isset($_POST['aksi']) ? $_POST['aksi'] : '';

    if ($aksi === 'tambah_penghuni') {
        $pilihan_kamar = isset($_POST['id_kamar']) ? trim($_POST['id_kamar']) : '';
        $buat_kamar_baru = ($pilihan_kamar === 'baru');
        $id_kamar      = $buat_kamar_baru ? 0 : (int) $pilihan_kamar;
        $nama_penghuni = isset($_POST['nama_penghuni']) ? trim($_POST['nama_penghuni']) : '';
        $no_hp         = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
        $tanggal_masuk = isset($_POST['tanggal_masuk']) ? trim($_POST['tanggal_masuk']) : '';
        $lama_sewa     = isset($_POST['lama_sewa']) ? (int) $_POST['lama_sewa'] : 0;
        $no_kamar_baru = isset($_POST['no_kamar_baru']) ? trim($_POST['no_kamar_baru']) : '';
        $harga_baru    = isset($_POST['harga_kamar_baru']) ? (int) $_POST['harga_kamar_baru'] : 0;

        if ($buat_kamar_baru && ($no_kamar_baru === '' || $harga_baru <= 0)) {
            header("Location: ../index.php?status=validasi_kamar_gagal");
            exit;
        }

        if (
            (!$buat_kamar_baru && $id_kamar <= 0) ||
            $nama_penghuni === '' || $no_hp === '' ||
            $tanggal_masuk === '' || !hitung_jatuh_tempo($tanggal_masuk) || $lama_sewa <= 0
        ) {
            header("Location: ../index.php?status=validasi_penghuni_gagal");
            exit;
        }

        if ($buat_kamar_baru) {
            if (cek_duplikat_no_kamar($con, $no_kamar_baru)) {
                header("Location: ../index.php?status=kamar_duplikat");
                exit;
            }
            $harga_bulanan = $harga_baru;
        } else {
            $kamar = get_kamar_by_id($con, $id_kamar);
            if (!$kamar || $kamar['status_kamar'] !== 'Kosong') {
                header("Location: ../index.php?status=kamar_sudah_terisi");
                exit;
            }
            $harga_bulanan = (int) $kamar['harga_bulanan'];
        }

        $total_bayar         = hitung_total_bayar($harga_bulanan, $lama_sewa);
        $tanggal_jatuh_tempo = hitung_jatuh_tempo($tanggal_masuk);
        $status_bayar        = hitung_status_bayar_db($tanggal_jatuh_tempo);

        if (!mysqli_begin_transaction($con)) {
            header("Location: ../index.php?status=penghuni_gagal");
            exit;
        }

        $berhasil = true;
        if ($buat_kamar_baru) {
            $berhasil = insert_kamar($con, $no_kamar_baru, $harga_bulanan);
            if ($berhasil) {
                $id_kamar = (int) mysqli_insert_id($con);
                $berhasil = ($id_kamar > 0);
            }
        }

        if ($berhasil) {
            $berhasil = insert_penghuni($con, $id_kamar, $nama_penghuni, $no_hp, $tanggal_masuk, $lama_sewa, $total_bayar, $tanggal_jatuh_tempo, $status_bayar);
        }
        if ($berhasil) {
            $berhasil = update_status_kamar($con, $id_kamar, 'Terisi');
        }

        if ($berhasil && mysqli_commit($con)) {
            header("Location: ../index.php?status=penghuni_tambah_sukses");
        } else {
            mysqli_rollback($con);
            header("Location: ../index.php?status=penghuni_gagal");
        }
        exit;
    }

    if ($aksi === 'update_penghuni') {
        $id_penghuni   = isset($_POST['id_penghuni']) ? (int) $_POST['id_penghuni'] : 0;
        $id_kamar_baru = isset($_POST['id_kamar']) ? (int) $_POST['id_kamar'] : 0;
        $nama_penghuni = isset($_POST['nama_penghuni']) ? trim($_POST['nama_penghuni']) : '';
        $no_hp         = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
        $tanggal_masuk = isset($_POST['tanggal_masuk']) ? trim($_POST['tanggal_masuk']) : '';
        $lama_sewa     = isset($_POST['lama_sewa']) ? (int) $_POST['lama_sewa'] : 0;

        if (
            $id_penghuni <= 0 || $id_kamar_baru <= 0 || $nama_penghuni === '' ||
            $no_hp === '' || $tanggal_masuk === '' || !hitung_jatuh_tempo($tanggal_masuk) || $lama_sewa <= 0
        ) {
            header("Location: ../index.php?status=validasi_penghuni_gagal");
            exit;
        }

        $penghuni_lama = get_penghuni_by_id($con, $id_penghuni);
        if (!$penghuni_lama) {
            header("Location: ../index.php?status=penghuni_gagal");
            exit;
        }

        $id_kamar_lama = (int) $penghuni_lama['id_kamar'];
        $kamar_baru = get_kamar_by_id($con, $id_kamar_baru);
        if (!$kamar_baru) {
            header("Location: ../index.php?status=penghuni_gagal");
            exit;
        }

        if ($id_kamar_baru !== $id_kamar_lama && $kamar_baru['status_kamar'] !== 'Kosong') {
            header("Location: ../index.php?status=kamar_sudah_terisi");
            exit;
        }

        $total_bayar         = hitung_total_bayar($kamar_baru['harga_bulanan'], $lama_sewa);
        $tanggal_jatuh_tempo = hitung_jatuh_tempo($tanggal_masuk);
        $status_bayar        = hitung_status_bayar_db($tanggal_jatuh_tempo);

        if (update_penghuni($con, $id_penghuni, $id_kamar_baru, $nama_penghuni, $no_hp, $tanggal_masuk, $lama_sewa, $total_bayar, $tanggal_jatuh_tempo, $status_bayar)) {
            if ($id_kamar_baru !== $id_kamar_lama) {
                update_status_kamar($con, $id_kamar_lama, 'Kosong');
                update_status_kamar($con, $id_kamar_baru, 'Terisi');
            }
            header("Location: ../index.php?status=penghuni_update_sukses");
        } else {
            header("Location: ../index.php?status=penghuni_gagal");
        }
        exit;
    }
}

if (isset($_GET['aksi']) && $_GET['aksi'] === 'hapus_penghuni') {
    $id_penghuni = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    if ($id_penghuni <= 0) {
        header("Location: ../index.php?status=penghuni_gagal");
        exit;
    }

    $penghuni = get_penghuni_by_id($con, $id_penghuni);
    if (!$penghuni) {
        header("Location: ../index.php?status=penghuni_gagal");
        exit;
    }

    $id_kamar = (int) $penghuni['id_kamar'];

    if (delete_penghuni($con, $id_penghuni)) {
        update_status_kamar($con, $id_kamar, 'Kosong');
        header("Location: ../index.php?status=penghuni_hapus_sukses");
    } else {
        header("Location: ../index.php?status=penghuni_gagal");
    }
    exit;
}

header("Location: ../index.php");
exit;
?>
