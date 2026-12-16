<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

date_default_timezone_set('America/La_Paz');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
}
session_name('simulador_session');
session_start();
require_once __DIR__ . '/access.php';

function ensure_storage(): void
{
    if (!is_dir(SIMULATOR_STORAGE)) {
        mkdir(SIMULATOR_STORAGE, 0700, true);
    }
    foreach (['participantes.json' => [], 'actividades.json' => [], 'configuracion.json' => ['revelada' => false]] as $name => $initial) {
        $file = SIMULATOR_STORAGE . '/' . $name;
        if (!file_exists($file)) {
            file_put_contents($file, json_encode($initial, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
            @chmod($file, 0600);
        }
    }
}

function json_read(string $name, mixed $fallback = []): mixed
{
    ensure_storage();
    $path = SIMULATOR_STORAGE . '/' . basename($name);
    $handle = fopen($path, 'c+');
    if (!$handle) return $fallback;
    try {
        if (!flock($handle, LOCK_SH)) return $fallback;
        $raw = stream_get_contents($handle);
        flock($handle, LOCK_UN);
        $decoded = json_decode($raw ?: '', true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $fallback;
    } finally { fclose($handle); }
}

function json_write(string $name, mixed $value): bool
{
    ensure_storage();
    $path = SIMULATOR_STORAGE . '/' . basename($name);
    $handle = fopen($path, 'c+');
    if (!$handle) return false;
    try {
        if (!flock($handle, LOCK_EX)) return false;
        rewind($handle);
        ftruncate($handle, 0);
        $ok = fwrite($handle, json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)) !== false;
        fflush($handle);
        flock($handle, LOCK_UN);
        @chmod($path, 0600);
        return $ok;
    } finally { fclose($handle); }
}

function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function require_consent(): void
{
    if (empty($_SESSION['consent'])) {
        header('Location: /index.php?consent=required');
        exit;
    }
}
function local_admin_device(): ?array
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (PHP_SAPI !== 'cli-server' || !in_array($ip, ['127.0.0.1', '::1'], true)) {
        return null;
    }
    return access_groups($_SERVER['HTTP_USER_AGENT'] ?? '') + ['ip' => $ip];
}

// IP desde la que se accede. Las cabeceras de proxy solo se aceptan si la
// petición llega desde un proxy local o de red privada (no se pueden falsificar desde fuera).
function client_ip(): string
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    $trusted = filter_var($ip, FILTER_VALIDATE_IP) && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    if ($trusted) {
        $forwarded = (string)($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['HTTP_X_REAL_IP'] ?? '');
        foreach (array_map('trim', explode(',', $forwarded)) as $candidate) {
            if (filter_var($candidate, FILTER_VALIDATE_IP)) return $candidate;
        }
    }
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '';
}
// Oculta la parte final de la IP, como en un log de acceso: 189.192.***.***
function mask_ip(string $ip): string
{
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
        $p = explode('.', $ip);
        return $p[0] . '.' . $p[1] . '.***.***';
    }
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
        if ($ip === '::1') return '::1';
        $p = explode(':', $ip);
        return ($p[0] ?: '0') . ':' . ($p[1] ?? '0') . ':****:****';
    }
    return '—';
}

function is_admin(): bool { return !empty($_SESSION['admin']); }
function require_admin(): void
{
    require_consent();
    if (!is_admin()) { header('Location: /admin/login.php'); exit; }
}
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}
function practice_alias(): string
{
    return $_SESSION['practice_alias'] ??= 'demo-' . bin2hex(random_bytes(6)) . '@ejemplo.test';
}

function practice_theme(): string
{
    $dir = dirname(__DIR__) . '/public/assets/img/';
    $file = PRACTICE_LOGO;
    if (!preg_match('/^[a-z0-9_-]+\.(svg|png|webp|jpe?g)$/iD', $file) || !is_file($dir . $file)) {
        $file = 'conecta.svg';
    }
    $color = preg_match('/^#[0-9a-f]{6}$/iD', PRACTICE_COLOR) ? PRACTICE_COLOR : '#0766d8';
    $url = '/assets/img/' . $file . '?v=' . filemtime($dir . $file);
    return '<style>:root{--conecta-logo:url("' . $url . '");--practice-color:' . $color . '}</style>';
}

function public_page_start(string $title, string $extraClass = ''): void
{
    $page = ['/index.php'=>'face', '/login.php'=>'face', '/forms.php'=>'forms'][$_SERVER['SCRIPT_NAME']] ?? null;
    if ($page && !empty($_SESSION['consent']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
        access_counts($page);
    }
    $safeTitle = h($title);
    $scriptName = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    $base = (str_contains($scriptName, '/admin/') || str_contains($scriptName, '/api/')) ? '../' : '';
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#071526"><title>' . $safeTitle . '</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="' . $base . 'assets/css/app.css?v=movil12" rel="stylesheet">' . practice_theme() . '</head><body class="' . h($extraClass) . '">';
}
function public_page_end(): void
{
    $scriptName = (string)($_SERVER['SCRIPT_NAME'] ?? '');
    $isAdmin = str_contains($scriptName, '/admin/');
    $isNested = $isAdmin || str_contains($scriptName, '/api/');
    $base = $isNested ? '../' : '';
    $script = $isAdmin ? '<script src="../assets/js/admin.js?v=movil12"></script>' : '';
    if (!$isNested && !empty($_SESSION['consent']) && !is_admin() &&
        in_array($scriptName, ['/index.php','/login.php','/forms.php'], true)) {
        echo '<input type="hidden" id="visitToken" value="'.h(csrf_token()).'">';
    }
    echo '<div class="edu-tag"><i class="bi bi-shield-check"></i> SIMULACIÓN EDUCATIVA</div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script><script src="' . $base . 'assets/js/app.js?v=guided2"></script>' . $script . '</body></html>';
}
ensure_storage();
