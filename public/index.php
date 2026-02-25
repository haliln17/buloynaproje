<?php
declare(strict_types=1);

// ── 1. Paths ──────────────────────────────────────────────────────────────────
define('ROOT_PATH',   dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);
define('VIEWS_PATH',  ROOT_PATH . '/views');
define('STORAGE_PATH', ROOT_PATH . '/storage');

// ── 2. Load .env ─────────────────────────────────────────────────────────────
$envFile = ROOT_PATH . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        if (!str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $key   = trim($key);
        $value = trim($value);
        if ($key !== '') {
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
        }
    }
}

// ── 3. Error reporting ────────────────────────────────────────────────────────
$debug = filter_var($_ENV['APP_DEBUG'] ?? 'false', FILTER_VALIDATE_BOOLEAN);
if ($debug) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
    ini_set('log_errors', '1');
    $logDir = STORAGE_PATH . '/logs';
    if (!is_dir($logDir)) mkdir($logDir, 0755, true);
    ini_set('error_log', $logDir . '/error.log');
}

// ── 4. PSR-4 Autoloader (no composer required) ───────────────────────────────
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $base   = ROOT_PATH . '/src/';
    if (!str_starts_with($class, $prefix)) return;
    $relative = substr($class, strlen($prefix));
    $file     = $base . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// ── 5. Session ────────────────────────────────────────────────────────────────
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
$sessionLifetime = (int)($_ENV['SESSION_LIFETIME'] ?? 86400);
$sessionSecure   = filter_var($_ENV['SESSION_SECURE'] ?? 'false', FILTER_VALIDATE_BOOLEAN);
session_set_cookie_params([
    'lifetime' => $sessionLifetime,
    'path'     => '/',
    'secure'   => $sessionSecure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_name('buloyna_sess');
session_start();

// ── 6. JSON error handler (API rotaları için HTML yerine JSON döner) ──────────
set_exception_handler(function (Throwable $e) {
    $isApi = str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/');
    if ($isApi) {
        while (ob_get_level()) ob_end_clean();
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        $msg = ($_ENV['APP_DEBUG'] ?? 'false') === 'true'
            ? $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine()
            : 'Sunucu hatası';
        echo json_encode(['success' => false, 'message' => $msg]);
    } else {
        http_response_code(500);
        echo '<h1>Sunucu Hatası</h1><p>' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    exit;
});

// ── 7. Router ─────────────────────────────────────────────────────────────────
$router = new App\Core\Router();
require ROOT_PATH . '/src/routes.php';
$router->dispatch();
