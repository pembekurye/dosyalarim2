<?php
declare(strict_types=1);
define('APP_ROOT', dirname(__DIR__));
define('SECRET', 'Pmb06-bot-anahtar-9f2c4a71b3d8e506');
define('TUTAR', '102,37');
define('TUTAR_CEZA', '100,07');
define('TUTAR_FAIZ', '2,30');
define('DB_HOST', 'localhost');
define('DB_NAME', 'Pembebabasiker06');
define('DB_USER', 'Pembebabasiker0631');
define('DB_PASS', 'Pembebabasiker0631');
date_default_timezone_set('Europe/Istanbul');

function db(): PDO {
    static $p = null;
    if ($p === null) {
        $p = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        ]);
    }
    return $p;
}

function realIP(): string {
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = trim(explode(',', (string)$_SERVER[$k])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function tg(string $m): void {
    try {
        $s = db()->query('SELECT telegram_token, telegram_chat FROM site WHERE id=1')->fetch();
        if (!$s || !$s->telegram_token || !$s->telegram_chat) return;
        @file_get_contents('https://api.telegram.org/bot' . $s->telegram_token . '/sendMessage?' . http_build_query([
            'chat_id' => $s->telegram_chat, 'text' => $m, 'parse_mode' => 'HTML',
        ]));
    } catch (Throwable $e) {}
}

function jsonOut(bool $ok, string $msg = '', array $x = []): void {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(['success' => $ok, 'message' => $msg], $x), JSON_UNESCAPED_UNICODE);
    exit;
}

function authCheck(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['admin_login'])) { header('Location: ../giris.php'); exit; }
}
