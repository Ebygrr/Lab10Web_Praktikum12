<?php
/**
 * Front controller + router.
 * Semua request masuk lewat file ini (lihat .htaccess).
 */
ob_start();            // supaya header()/redirect tetap bisa dipakai setelah template dimuat
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}
define('APP', true);

$config = require __DIR__ . '/config.php';
define('BASE_URL', rtrim($config['base_url'], '/'));

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

// ---------- fungsi bantu ----------
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url($path = '')
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

/** flash("pesan") untuk menyimpan, flash() untuk mengambil sekali pakai. */
function flash($msg = null)
{
    if ($msg !== null) {
        $_SESSION['flash'] = $msg;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check($token)
{
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}

// ---------- routing (whitelist) ----------
$path     = $_SERVER['PATH_INFO'] ?? '/artikel/index';
$segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));
$module   = $segments[0] ?? 'artikel';
$page     = $segments[1] ?? 'index';

$routes = [
    'artikel/index'   => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah'  => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah'    => __DIR__ . '/module/artikel/ubah.php',
    'artikel/hapus'   => __DIR__ . '/module/artikel/hapus.php',
    'artikel/api-demo' => __DIR__ . '/module/artikel/api-demo.php',
    'kategori/index'  => __DIR__ . '/module/kategori/index.php',
    'kategori/tambah' => __DIR__ . '/module/kategori/tambah.php',
    'kategori/ubah'   => __DIR__ . '/module/kategori/ubah.php',
    'kategori/hapus'  => __DIR__ . '/module/kategori/hapus.php',
    'auth/login'      => __DIR__ . '/module/auth/login.php',
    'auth/logout'     => __DIR__ . '/module/auth/logout.php',
];

$routeKey = $module . '/' . $page;
$found    = count($segments) <= 2 && isset($routes[$routeKey]);

include __DIR__ . '/template/header.php';

if ($found) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo '<div class="alert error-box">Terjadi kesalahan pada aplikasi. '
           . 'Periksa koneksi database dan error log.</div>';
    }
} else {
    http_response_code(404);
    echo '<h2>404 - Modul atau halaman tidak ditemukan</h2>';
}

include __DIR__ . '/template/footer.php';
ob_end_flush();
