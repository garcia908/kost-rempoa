<?php
function get_all_kamar($con)
{
    $sql = "SELECT k.*, p.id_penghuni, p.nama_penghuni
            FROM tb_kamar k
            LEFT JOIN (
                SELECT id_kamar, MAX(id_penghuni) AS id_penghuni
                FROM tb_penghuni
                GROUP BY id_kamar
            ) latest_p ON latest_p.id_kamar = k.id_kamar
            LEFT JOIN tb_penghuni p ON p.id_penghuni = latest_p.id_penghuni
            ORDER BY k.no_kamar ASC";
    $result = mysqli_query($con, $sql);

    if (!$result) {
        error_log('Could not load rooms: ' . mysqli_error($con));
        return [];
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

function get_kamar_kosong($con)
{
    $sql = "SELECT * FROM tb_kamar WHERE status_kamar = 'Kosong' ORDER BY no_kamar ASC";
    $result = mysqli_query($con, $sql);

    $data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    return $data;
}

function get_kamar_by_id($con, $id_kamar)
{
    $id_kamar = (int) $id_kamar;
    $sql = "SELECT * FROM tb_kamar WHERE id_kamar = $id_kamar LIMIT 1";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function get_kamar_with_penghuni_by_id($con, $id_kamar)
{
    $id_kamar = (int) $id_kamar;
    $sql = "SELECT k.*, p.id_penghuni, p.nama_penghuni, p.no_hp,
                   p.tanggal_masuk, p.lama_sewa
            FROM tb_kamar k
            LEFT JOIN (
                SELECT id_kamar, MAX(id_penghuni) AS id_penghuni
                FROM tb_penghuni
                GROUP BY id_kamar
            ) latest_p ON latest_p.id_kamar = k.id_kamar
            LEFT JOIN tb_penghuni p ON p.id_penghuni = latest_p.id_penghuni
            WHERE k.id_kamar = $id_kamar
            LIMIT 1";
    $result = mysqli_query($con, $sql);

    if (!$result) {
        error_log('Could not load room with occupant: ' . mysqli_error($con));
        return null;
    }

    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function cek_duplikat_no_kamar($con, $no_kamar, $exclude_id = 0)
{
    $no_kamar_safe = mysqli_real_escape_string($con, trim($no_kamar));
    $exclude_id = (int) $exclude_id;

    $sql = "SELECT id_kamar FROM tb_kamar WHERE no_kamar = '$no_kamar_safe'";
    if ($exclude_id > 0) {
        $sql .= " AND id_kamar != $exclude_id";
    }
    $sql .= " LIMIT 1";

    $result = mysqli_query($con, $sql);
    return ($result && mysqli_num_rows($result) > 0);
}

function insert_kamar($con, $no_kamar, $harga_bulanan)
{
    $no_kamar_safe = mysqli_real_escape_string($con, trim($no_kamar));
    $harga_bulanan = (int) $harga_bulanan;

    $sql = "INSERT INTO tb_kamar (no_kamar, harga_bulanan, status_kamar)
            VALUES ('$no_kamar_safe', $harga_bulanan, 'Kosong')";
    return mysqli_query($con, $sql);
}

function update_kamar($con, $id_kamar, $no_kamar, $harga_bulanan)
{
    $id_kamar = (int) $id_kamar;
    $no_kamar_safe = mysqli_real_escape_string($con, trim($no_kamar));
    $harga_bulanan = (int) $harga_bulanan;

    $sql = "UPDATE tb_kamar
            SET no_kamar = '$no_kamar_safe', harga_bulanan = $harga_bulanan
            WHERE id_kamar = $id_kamar";
    return mysqli_query($con, $sql);
}

function update_status_kamar($con, $id_kamar, $status_kamar)
{
    $id_kamar = (int) $id_kamar;
    $status_safe = ($status_kamar === 'Terisi') ? 'Terisi' : 'Kosong';

    $sql = "UPDATE tb_kamar SET status_kamar = '$status_safe' WHERE id_kamar = $id_kamar";
    return mysqli_query($con, $sql);
}

function delete_kamar($con, $id_kamar)
{
    $id_kamar = (int) $id_kamar;
    $sql = "DELETE FROM tb_kamar WHERE id_kamar = $id_kamar";
    return mysqli_query($con, $sql);
}

function hitung_rekap_kamar($con)
{
    $sql = "SELECT
                COUNT(*) AS total_kamar,
                SUM(CASE WHEN status_kamar = 'Terisi' THEN 1 ELSE 0 END) AS kamar_terisi,
                SUM(CASE WHEN status_kamar = 'Kosong' THEN 1 ELSE 0 END) AS kamar_kosong
            FROM tb_kamar";
    $result = mysqli_query($con, $sql);

    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return [
            'total_kamar'  => (int) ($row['total_kamar'] ?? 0),
            'kamar_terisi' => (int) ($row['kamar_terisi'] ?? 0),
            'kamar_kosong' => (int) ($row['kamar_kosong'] ?? 0)
        ];
    }

    return [
        'total_kamar'  => 0,
        'kamar_terisi' => 0,
        'kamar_kosong' => 0
    ];
}
?>
