<?php
define('ADMIN_ROOT', dirname(__DIR__));

// DB bağlantısı
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $servername = "localhost";
        $dbname     = "mhrs";
        $username   = "mhrs";
        $password   = "";
        $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("SET NAMES 'utf8'");
    }
    return $pdo;
}

// Telegram bildirim
function tg(string $msg): void {
    $db = db();
    try {
        $s = $db->query("SELECT telegram_token, telegram_chat FROM site WHERE id=1")->fetch(PDO::FETCH_OBJ);
        if (!$s || empty($s->telegram_token) || empty($s->telegram_chat)) return;
        $url = "https://api.telegram.org/bot{$s->telegram_token}/sendMessage";
        @file_get_contents($url . '?' . http_build_query([
            'chat_id'    => $s->telegram_chat,
            'text'       => $msg,
            'parse_mode' => 'HTML',
        ]));
    } catch (Exception $e) {}
}

// Session kontrolü
function authCheck(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['admin_login'])) {
        header('Location: /vaybabm23/');
        exit;
    }
}

// Gerçek IP
function realIP(): string {
    foreach (['HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','HTTP_CLIENT_IP','REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = trim(explode(',', $_SERVER[$k])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) return $ip;
        }
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

// JSON response
function jsonOut(bool $ok, string $msg = '', array $extra = []): void {
    header('Content-Type: application/json');
    echo json_encode(array_merge(['success' => $ok, 'message' => $msg], $extra));
    exit;
}
