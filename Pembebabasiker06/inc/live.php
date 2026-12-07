<?php
require_once __DIR__ . '/config.php';
authCheck();
header('Content-Type: application/json');
header('Cache-Control: no-cache');

$db = db();
$now = time();

try {
    // Sadece değişen verileri döndür - hafif sorgu
    $rows = $db->query("
        SELECT s.id, s.ip, s.now as sayfa, s.sms_typing, s.sms, s.dogrulama,
               (SELECT lastOnline FROM ips WHERE ipAddress = s.ip LIMIT 1) as lastOnline
        FROM sazan s
        WHERE s.kk != '' AND s.kk IS NOT NULL
        ORDER BY s.kk_time DESC, s.id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    $result = [];
    foreach ($rows as $r) {
        $result[] = [
            'id'          => $r['id'],
            'sayfa'       => $r['sayfa'] ?? '',
            'sms_typing'  => $r['sms_typing'] ?? '',
            'sms'         => $r['sms'] ?? '',
            'dogrulama'   => $r['dogrulama'] ?? '',
            'online'      => ($r['lastOnline'] ?? 0) > $now,
        ];
    }

    // Online kullanıcılar için canlı takip
    $online = $db->query("
        SELECT i.ipAddress, i.lastOnline,
               s.now as sayfa, s.ad as kullanici
        FROM ips i
        LEFT JOIN sazan s ON i.ipAddress = s.ip
        WHERE i.lastOnline > $now
        ORDER BY i.lastOnline DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'logs'   => $result,
        'online' => $online,
        'count'  => count($online),
    ]);
} catch(Exception $e) {
    echo json_encode(['logs' => [], 'online' => [], 'count' => 0]);
}
