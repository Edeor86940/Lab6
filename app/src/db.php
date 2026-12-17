<?php
// Помилки — у журнал, а не на сторінку
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// Захисні заголовки
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'");
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');


ini_set('session.use_strict_mode', '1');

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => false, 
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();


// Параметри підключення з оточення
$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_NAME') ?: 'secdemo';
$user = getenv('DB_USER') ?: 'app_sec';
$pass = getenv('DB_PASS') ?: '';

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $db);

// PDO: справжні підготовлені запити та винятки
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function h(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('CSRF');
    }
}

// Валідація «білим списком»
function v_login(string $s): ?string {
    return preg_match('/^[A-Za-z0-9_]{3,30}$/', $s) ? $s : null;
}

function v_amount($v): ?string { // 0.01 … 999999.99, не більше 2 знаків
    return (is_string($v) && preg_match('/^\d{1,6}(\.\d{1,2})?$/', $v) && (float)$v > 0) ? $v : null;
}

function page_start(string $title): void {
    $safeTitle = h($title);
    echo "<!doctype html><html lang='uk'><head><meta charset='utf-8'><title>{$safeTitle}</title></head><body>";
    echo "<h1>{$safeTitle}</h1><p><a href='/'>Головна</a> | <a href='/login.php'>Вхід</a> | <a href='/search.php'>Пошук студентів</a> | "
       . "<a href='/guestbook.php'>Гостьова книга</a> | <a href='/profile.php'>Профіль</a> | "
       . "<a href='/transfer.php'>Переказ</a> | <a href='/upload.php'>Файли</a></p><hr>";
}

function page_end(): void {
    echo '</body></html>';
}