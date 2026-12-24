<?php

if (session_status() === PHP_SESSION_ACTIVE) {
    return;
}

$isHttps = (
    !empty($_SERVER['HTTPS']) &&
    strtolower((string) $_SERVER['HTTPS']) !== 'off'
) || (
    isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https'
);

ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();
