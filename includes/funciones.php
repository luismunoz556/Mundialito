<?php


function debuguear($variable) : string {
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

// Escapa / Sanitizar el HTML
function s($html) : string {
    $s = htmlspecialchars($html);
    return $s;
}

function app_script_dir(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');

    // Con php -S y router, SCRIPT_NAME a veces es /login en lugar de /index.php
    if (php_sapi_name() === 'cli-server') {
        $script = '/index.php';
    }

    $dir = str_replace('\\', '/', dirname($script));

    if ($dir === '/' || $dir === '.' || $dir === '') {
        return '';
    }

    return rtrim($dir, '/');
}

function app_necesita_prefijo_public(): bool
{
    if (php_sapi_name() !== 'cli-server') {
        return false;
    }

    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    $publicDir = str_replace('\\', '/', realpath(__DIR__ . '/../public') ?: '');

    if ($publicDir === '' || $docRoot === '') {
        return false;
    }

    return $docRoot !== $publicDir && str_starts_with($publicDir, rtrim($docRoot, '/') . '/');
}

function app_base_url(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $fromEnv = $_ENV['APP_BASE_URL'] ?? $_SERVER['APP_BASE_URL'] ?? '';
    if ($fromEnv !== '') {
        $cached = rtrim((string) $fromEnv, '/');
        return $cached;
    }

    if (app_necesita_prefijo_public()) {
        $cached = '/public';
        return $cached;
    }

    $dir = app_script_dir();
    if ($dir === '/public' || str_ends_with($dir, '/public')) {
        $cached = '';
        return $cached;
    }

    $cached = $dir;
    $cached = str_replace('\\', '/', $cached);
    if ($cached === '/') {
        $cached = '';
    }
    return $cached;
}

/** Base URL para css, js e imágenes (distinto de rutas limpias /login) */
function app_asset_url(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $fromEnv = $_ENV['APP_ASSET_URL'] ?? $_SERVER['APP_ASSET_URL'] ?? '';
    if ($fromEnv !== '') {
        $cached = rtrim((string) $fromEnv, '/');
        return $cached;
    }

    if (app_necesita_prefijo_public()) {
        $cached = '/public';
        return $cached;
    }

    if (php_sapi_name() !== 'cli-server') {
        $dir = app_script_dir();
        if ($dir === '/public' || str_ends_with($dir, '/public')) {
            $cached = '/public';
            return $cached;
        }
    }

    $cached = app_base_url();
    return $cached;
}

function app_current_path(): string
{
    if (!empty($_SERVER['PATH_INFO'])) {
        $path = (string) $_SERVER['PATH_INFO'];
    } else {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $scriptDir = app_script_dir();

        if ($scriptDir !== '' && str_starts_with($uri, $scriptDir)) {
            $uri = substr($uri, strlen($scriptDir)) ?: '/';
        }

        if (str_starts_with($uri, '/index.php')) {
            $uri = substr($uri, strlen('/index.php')) ?: '/';
        }

        $path = $uri;
    }

    $path = '/' . trim((string) $path, '/');
    return $path === '/' ? '/' : rtrim($path, '/');
}

function app_url(string $path = '/'): string
{
    $base = str_replace('\\', '/', app_base_url());
    $path = '/' . ltrim($path, '/');

    if ($base === '' || $base === '/') {
        return $path;
    }

    return rtrim($base, '/') . $path;
}

function app_redirect(string $path): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Location: ' . app_url($path));
    exit;
}