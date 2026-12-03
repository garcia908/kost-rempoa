<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../model/kamar_model.php';
require_once __DIR__ . '/../model/penghuni_model.php';

$keyword = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$daftar_kamar        = get_all_kamar($con);
$daftar_kamar_kosong = get_kamar_kosong($con);

$daftar_penghuni = get_all_penghuni($con, $keyword);

$rekap_kamar           = hitung_rekap_kamar($con);
$total_pemasukan       = hitung_total_pemasukan($con, $keyword);

$edit_kamar = null;
if (isset($_GET['edit_kamar'])) {
    $id_edit_kamar = (int) $_GET['edit_kamar'];
    if ($id_edit_kamar > 0) {
        $edit_kamar = get_kamar_with_penghuni_by_id($con, $id_edit_kamar);
    }
}

$edit_penghuni = null;
if (isset($_GET['edit_penghuni'])) {
    $id_edit_penghuni = (int) $_GET['edit_penghuni'];
    if ($id_edit_penghuni > 0) {
        $edit_penghuni = get_penghuni_by_id($con, $id_edit_penghuni);
        if ($edit_penghuni) {
            $edit_kamar = get_kamar_with_penghuni_by_id($con, $edit_penghuni['id_kamar']);
        }
    }
}
?>
