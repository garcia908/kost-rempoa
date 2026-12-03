<?php
function hitung_total_bayar($harga_bulanan, $lama_sewa)
{
    return (int) $harga_bulanan * (int) $lama_sewa;
}

function hitung_jatuh_tempo($tanggal_masuk)
{
    $tanggal = DateTime::createFromFormat('!Y-m-d', $tanggal_masuk);
    if (!$tanggal || $tanggal->format('Y-m-d') !== $tanggal_masuk) {
        return false;
    }

    $tanggal->modify('+30 days');
    return $tanggal->format('Y-m-d');
}

function hitung_status_bayar_db($tanggal_jatuh_tempo)
{
    $hari_ini = date('Y-m-d');
    if ($hari_ini > $tanggal_jatuh_tempo) {
        return 'Jatuh Tempo';
    }
    return 'Lunas';
}

function cek_keterangan_status_bayar($tanggal_jatuh_tempo)
{
    $hari_ini = date('Y-m-d');
    if ($hari_ini > $tanggal_jatuh_tempo) {
        return 'Jatuh Tempo';
    }
    return 'Aktif/Lunas';
}

function hitung_total_pemasukan($con, $keyword = '')
{
    $sql = "SELECT COALESCE(SUM(p.total_bayar), 0) AS total_pemasukan
            FROM tb_penghuni p
            INNER JOIN tb_kamar k ON p.id_kamar = k.id_kamar";

    $keyword = trim($keyword);
    if ($keyword !== '') {
        $keyword_safe = mysqli_real_escape_string($con, $keyword);
        $sql .= " WHERE p.nama_penghuni LIKE '%$keyword_safe%'
                  OR k.no_kamar LIKE '%$keyword_safe%'";
    }

    $result = mysqli_query($con, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return (int) ($row['total_pemasukan'] ?? 0);
    }
    return 0;
}

function get_all_penghuni($con, $keyword = '')
{
    $sql = "SELECT p.*, k.no_kamar, k.harga_bulanan,
                   DATE_ADD(p.tanggal_masuk, INTERVAL 30 DAY) AS jatuh_tempo
            FROM tb_penghuni p
            INNER JOIN tb_kamar k ON p.id_kamar = k.id_kamar";

    $keyword = trim($keyword);
    if ($keyword !== '') {
        $keyword_safe = mysqli_real_escape_string($con, $keyword);
        $sql .= " WHERE p.nama_penghuni LIKE '%$keyword_safe%'
                  OR k.no_kamar LIKE '%$keyword_safe%'";
    }

    $sql .= " ORDER BY p.id_penghuni DESC";
    $result = mysqli_query($con, $sql);

    $data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    return $data;
}

function get_penghuni_by_id($con, $id_penghuni)
{
    $id_penghuni = (int) $id_penghuni;
    $sql = "SELECT p.*, k.no_kamar, k.harga_bulanan,
                   DATE_ADD(p.tanggal_masuk, INTERVAL 30 DAY) AS jatuh_tempo
            FROM tb_penghuni p
            INNER JOIN tb_kamar k ON p.id_kamar = k.id_kamar
            WHERE p.id_penghuni = $id_penghuni
            LIMIT 1";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function insert_penghuni($con, $id_kamar, $nama_penghuni, $no_hp, $tanggal_masuk, $lama_sewa, $total_bayar, $tanggal_jatuh_tempo, $status_bayar)
{
    $id_kamar = (int) $id_kamar;
    $nama_safe = mysqli_real_escape_string($con, trim($nama_penghuni));
    $hp_safe = mysqli_real_escape_string($con, trim($no_hp));
    $tgl_masuk_safe = mysqli_real_escape_string($con, trim($tanggal_masuk));
    $lama_sewa = (int) $lama_sewa;
    $total_bayar = (int) $total_bayar;
    $tgl_tempo_safe = mysqli_real_escape_string($con, trim($tanggal_jatuh_tempo));
    $status_safe = mysqli_real_escape_string($con, trim($status_bayar));

    $sql = "INSERT INTO tb_penghuni (
                id_kamar, nama_penghuni, no_hp, tanggal_masuk,
                tanggal_bayar, lama_sewa, total_bayar, tanggal_jatuh_tempo, status_bayar
            ) VALUES (
                $id_kamar, '$nama_safe', '$hp_safe', '$tgl_masuk_safe',
                '$tgl_masuk_safe', $lama_sewa, $total_bayar, '$tgl_tempo_safe', '$status_safe'
            )";

    return mysqli_query($con, $sql);
}

function update_penghuni($con, $id_penghuni, $id_kamar, $nama_penghuni, $no_hp, $tanggal_masuk, $lama_sewa, $total_bayar, $tanggal_jatuh_tempo, $status_bayar)
{
    $id_penghuni = (int) $id_penghuni;
    $id_kamar = (int) $id_kamar;
    $nama_safe = mysqli_real_escape_string($con, trim($nama_penghuni));
    $hp_safe = mysqli_real_escape_string($con, trim($no_hp));
    $tgl_masuk_safe = mysqli_real_escape_string($con, trim($tanggal_masuk));
    $lama_sewa = (int) $lama_sewa;
    $total_bayar = (int) $total_bayar;
    $tgl_tempo_safe = mysqli_real_escape_string($con, trim($tanggal_jatuh_tempo));
    $status_safe = mysqli_real_escape_string($con, trim($status_bayar));

    $sql = "UPDATE tb_penghuni SET
                id_kamar = $id_kamar,
                nama_penghuni = '$nama_safe',
                no_hp = '$hp_safe',
                tanggal_masuk = '$tgl_masuk_safe',
                tanggal_bayar = '$tgl_masuk_safe',
                lama_sewa = $lama_sewa,
                total_bayar = $total_bayar,
                tanggal_jatuh_tempo = '$tgl_tempo_safe',
                status_bayar = '$status_safe'
            WHERE id_penghuni = $id_penghuni";

    return mysqli_query($con, $sql);
}

function delete_penghuni($con, $id_penghuni)
{
    $id_penghuni = (int) $id_penghuni;
    $sql = "DELETE FROM tb_penghuni WHERE id_penghuni = $id_penghuni";
    return mysqli_query($con, $sql);
}
?>
