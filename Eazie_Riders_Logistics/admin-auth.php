<?php

function admin_auth_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('eazie_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function admin_auth_config_path(): string
{
    return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'eazie-admin-config.php';
}

function admin_auth_config(): ?array
{
    $path = admin_auth_config_path();
    if (!is_file($path)) {
        error_log('Eazie admin authentication config is missing: ' . $path);
        return null;
    }

    $config = require $path;
    if (
        !is_array($config)
        || !isset($config['username'], $config['password_hash'])
        || !is_string($config['username'])
        || !is_string($config['password_hash'])
        || $config['username'] === ''
        || $config['password_hash'] === ''
    ) {
        error_log('Eazie admin authentication config is invalid: ' . $path);
        return null;
    }

    return $config;
}

function admin_csrf_token(): string
{
    admin_auth_start_session();
    if (!isset($_SESSION['admin_csrf_token'])) {
        $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['admin_csrf_token'];
}

function admin_csrf_is_valid(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['admin_csrf_token'])
        && hash_equals($_SESSION['admin_csrf_token'], $token);
}

function admin_is_authenticated(): bool
{
    admin_auth_start_session();
    $lastActivity = $_SESSION['admin_last_activity'] ?? null;

    if (
        empty($_SESSION['admin_authenticated'])
        || !is_int($lastActivity)
        || time() - $lastActivity > 3600
    ) {
        unset($_SESSION['admin_authenticated'], $_SESSION['admin_last_activity']);
        return false;
    }

    $_SESSION['admin_last_activity'] = time();
    return true;
}

function require_admin_auth(): void
{
    if (!admin_is_authenticated()) {
        header('Location: admin-login.php');
        exit;
    }
}
