<?php
$isProduction = getenv('VERCEL') === '1' || getenv('APP_ENV') === 'production';

if ($isProduction) {
    $username = getenv('APP_AUTH_USER');
    $password = getenv('APP_AUTH_PASSWORD');

    if ($username === false || $username === '' || $password === false || $password === '') {
        error_log('Production basic authentication is not configured.');
        http_response_code(503);
        exit('Application authentication is not configured.');
    }

    $providedUsername = $_SERVER['PHP_AUTH_USER'] ?? '';
    $providedPassword = $_SERVER['PHP_AUTH_PW'] ?? '';

    if (!hash_equals($username, $providedUsername) || !hash_equals($password, $providedPassword)) {
        header('WWW-Authenticate: Basic realm="Kost Rempoa", charset="UTF-8"');
        http_response_code(401);
        exit('Authentication required.');
    }
}
?>
