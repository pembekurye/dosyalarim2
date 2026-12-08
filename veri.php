<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/core/getRealIPAdress.php';
header('Content-Type: text/plain; charset=utf-8');

$db = db();
$ip = getUserIP();

try {
    $b = $db->prepare('SELECT id FROM ban WHERE ban = ? LIMIT 1');
    $b->execute([$ip]);
    if ($b->fetch()) { echo 'ban'; exit; }

    if (isset($_POST['kod'])) {
        $db->prepare('UPDATE sazan SET dogrulama_kod = ? WHERE ip = ?')
           ->execute([substr(preg_replace('/\D/', '', $_POST['kod']), 0, 6), $ip]);
    }

    $adimlar = [
        ['sms', 'sms', 'sms'],
        ['tebrik', 'tebrik', 'tebrik'],
        ['hata1', 'hata1', 'hata1'],
        ['hata2', 'hata2', 'hata2'],
        ['hata3', 'hata3', 'hata3'],
        ['hata_limit', 'ip', 'hata_limit'],
        ['hata_cvv', 'ip', 'hata_cvv'],
        ['hata_skt', 'ip', 'hata_skt'],
        ['hata_internet', 'ip', 'hata_internet'],
        ['hata_banka', 'ip', 'hata_banka'],
        ['hata_provizyon', 'ip', 'hata_provizyon'],
        ['dogrulama', 'ip', 'dogrulama'],
        ['hata_dogrulama', 'ip', 'hata_dogrulama'],
        ['back', 'back', 'back'],
    ];

    foreach ($adimlar as $a) {
        [$tablo, $kolon, $cevap] = $a;
        try {
            $q = $db->prepare('SELECT 1 FROM ' . $tablo . ' WHERE ' . $kolon . ' = ? LIMIT 1');
            $q->execute([$ip]);
            if ($q->fetchColumn()) {
                $db->prepare('DELETE FROM ' . $tablo . ' WHERE ' . $kolon . ' = ?')->execute([$ip]);
                if ($tablo === 'back') $db->prepare('UPDATE sazan SET back = 0 WHERE ip = ?')->execute([$ip]);
                echo $cevap;
                exit;
            }
        } catch (Throwable $e) {}
    }

    try {
        $q = $db->prepare('SELECT mesaj FROM ozel_mesaj WHERE ip = ? LIMIT 1');
        $q->execute([$ip]);
        $m = $q->fetchColumn();
        if ($m !== false && $m !== null) {
            $db->prepare('DELETE FROM ozel_mesaj WHERE ip = ?')->execute([$ip]);
            echo 'ozel_mesaj|' . $m;
            exit;
        }
    } catch (Throwable $e) {}

    $t = time() + 20;
    $db->prepare('UPDATE sazan SET lastOnline = ? WHERE ip = ?')->execute([$t, $ip]);
    $i = $db->prepare('SELECT id FROM ips WHERE ipAddress = ?');
    $i->execute([$ip]);
    if ($i->fetch()) $db->prepare('UPDATE ips SET lastOnline = ? WHERE ipAddress = ?')->execute([$t, $ip]);
    else $db->prepare('INSERT INTO ips (ipAddress, lastOnline) VALUES (?,?)')->execute([$ip, $t]);
} catch (Throwable $e) {}
