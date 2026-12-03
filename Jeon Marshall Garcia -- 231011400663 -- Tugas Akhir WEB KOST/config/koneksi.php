<?php
date_default_timezone_set('Asia/Jakarta');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_kost";

// Nonaktifkan lemparan exception otomatis agar error ditangani secara prosedural
mysqli_report(MYSQLI_REPORT_OFF);

// Coba port default (3306); jika gagal, otomatis coba port 3307 (sesuai my.ini XAMPP)
$con = @mysqli_connect($host, $user, $pass, $db);
if (!$con) {
    $con = @mysqli_connect($host, $user, $pass, $db, 3307);
}

if (!$con) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8mb4");
?>
