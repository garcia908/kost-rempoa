<?php
date_default_timezone_set('Asia/Jakarta');

$isProduction = getenv('VERCEL') === '1' || getenv('APP_ENV') === 'production';
$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');
$db = getenv('DB_NAME');
$configuredPort = getenv('DB_PORT');
$sslCaPath = getenv('DB_SSL_CA_PATH');

if ($isProduction) {
    foreach (['DB_HOST' => $host, 'DB_USER' => $user, 'DB_PASSWORD' => $pass, 'DB_NAME' => $db] as $name => $value) {
        if ($value === false || $value === '') {
            error_log("Required environment variable {$name} is missing.");
            http_response_code(503);
            exit('Database configuration is incomplete.');
        }
    }
}

$host = ($host === false || $host === '') ? 'localhost' : $host;
$user = ($user === false || $user === '') ? 'root' : $user;
$pass = ($pass === false) ? '' : $pass;
$db = ($db === false || $db === '') ? 'db_kost' : $db;

$ports = [3306, 3307];
if ($configuredPort !== false && $configuredPort !== '') {
    $port = filter_var($configuredPort, FILTER_VALIDATE_INT);
    if ($port === false || $port < 1 || $port > 65535) {
        error_log('DB_PORT must be a valid TCP port.');
        http_response_code(503);
        exit('Database configuration is invalid.');
    }
    $ports = [$port];
}

if ($isProduction) {
    if ($sslCaPath === false || $sslCaPath === '') {
        $sslCaPath = __DIR__ . '/tidb-ca.pem';
    }

    if (!is_file($sslCaPath) || !is_readable($sslCaPath)) {
        error_log('The MySQL TLS CA certificate is missing or unreadable.');
        http_response_code(503);
        exit('Database TLS is not configured.');
    }
}

// Nonaktifkan lemparan exception otomatis agar error ditangani secara prosedural
mysqli_report(MYSQLI_REPORT_OFF);

$con = null;
foreach ($ports as $port) {
    $connection = mysqli_init();
    if (!$connection) {
        continue;
    }

    $clientFlags = 0;
    if ($isProduction) {
        mysqli_ssl_set($connection, null, null, $sslCaPath, null, null);
        $clientFlags = MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_VERIFY_SERVER_CERT;
    }

    if (@mysqli_real_connect($connection, $host, $user, $pass, $db, $port, null, $clientFlags)) {
        $con = $connection;
        break;
    }
}

if (!$con) {
    error_log('MySQL connection failed: ' . (mysqli_connect_error() ?: 'unknown connection error'));
    http_response_code(503);
    exit('Database is temporarily unavailable.');
}

if (!mysqli_set_charset($con, 'utf8mb4')) {
    error_log('Could not set the MySQL connection character set to utf8mb4.');
    http_response_code(503);
    exit('Database connection is unavailable.');
}
?>
