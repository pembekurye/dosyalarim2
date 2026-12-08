<?php
require_once __DIR__ . '/../inc/config.php';
authCheck();
header('Content-Type: application/json; charset=utf-8');
$db = db();
$a = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($a) {
        case 'stats':
            $log = (int)$db->query("SELECT COUNT(*) FROM sazan WHERE kk <> ''")->fetchColumn();
            $ban = (int)$db->query('SELECT COUNT(*) FROM ban')->fetchColumn();
            $bot = (int)$db->query('SELECT COUNT(*) FROM bot WHERE tarih > NOW() - INTERVAL 1 DAY')->fetchColumn();
            $on = (int)$db->query('SELECT COUNT(*) FROM ips WHERE lastOnline > ' . time())->fetchColumn();
            jsonOut(true, '', ['log' => $log, 'ban' => $ban, 'bot' => $bot, 'online' => $on]);

        case 'tg_kaydet':
            $db->prepare('UPDATE site SET telegram_token=?, telegram_chat=? WHERE id=1')
               ->execute([trim($_POST['telegram_token'] ?? ''), trim($_POST['telegram_chat'] ?? '')]);
            jsonOut(true, 'Kaydedildi.');

        case 'tg_test':
            tg('Test mesajı · ' . date('d.m.Y H:i:s'));
            jsonOut(true, 'Test gönderildi.');

        case 'pos_kaydet':
            $db->prepare('UPDATE site SET pos_adi=? WHERE id=1')->execute([trim($_POST['pos_adi'] ?? '')]);
            jsonOut(true, 'Kaydedildi.');

        case 'debit_engel':
            $db->prepare('UPDATE site SET debit_engel=? WHERE id=1')->execute([(int)($_POST['durum'] ?? 0)]);
            jsonOut(true, 'Kaydedildi.');

        case 'bot_mod':
            $db->prepare('UPDATE site SET bot_koruma=? WHERE id=1')->execute([(int)($_POST['mod'] ?? 0)]);
            jsonOut(true, 'Mod güncellendi.');

        case 'bot_temizle':
            $db->query('TRUNCATE TABLE bot');
            jsonOut(true, 'Loglar temizlendi.');

        case 'sms_gonder':
            $db->prepare('INSERT INTO sms (sms) VALUES (?)')->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'SMS gönderildi.');

        case 'ip_banla':
            $ip = trim($_POST['ip'] ?? '');
            if ($ip === '') jsonOut(false, 'IP boş.');
            $c = $db->prepare('SELECT id FROM ban WHERE ban=?');
            $c->execute([$ip]);
            if ($c->fetch()) jsonOut(false, 'Zaten banlı.');
            $db->prepare("INSERT INTO ban (ban, ulke, cihaz, tarayici, date) VALUES (?, 'Manuel', '', '', ?)")
               ->execute([$ip, date('d.m.Y H:i')]);
            $db->prepare('DELETE FROM sazan WHERE ip=?')->execute([$ip]);
            jsonOut(true, 'Banlandı.');

        case 'ban_kaldir':
            $db->prepare('DELETE FROM ban WHERE ban=?')->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Ban kaldırıldı.');

        case 'kullanici_ekle':
            $k = trim($_POST['kul'] ?? '');
            $p = trim($_POST['pass'] ?? '');
            if (strlen($k) < 3) jsonOut(false, 'Kullanıcı adı kısa.');
            if (strlen($p) < 6) jsonOut(false, 'Şifre kısa.');
            $c = $db->prepare('SELECT id FROM admin_users WHERE kullanici_adi=?');
            $c->execute([$k]);
            if ($c->fetch()) jsonOut(false, 'Kullanıcı var.');
            $db->prepare('INSERT INTO admin_users (kullanici_adi, sifre) VALUES (?,?)')->execute([$k, md5($p)]);
            jsonOut(true, 'Eklendi.');

        case 'kullanici_sil':
            $id = (int)($_POST['id'] ?? 0);
            if ($id === 1) jsonOut(false, 'Ana admin silinemez.');
            $db->prepare('DELETE FROM admin_users WHERE id=?')->execute([$id]);
            jsonOut(true, 'Silindi.');

        case 'sifre_degistir':
            $id = (int)($_POST['id'] ?? 0);
            $y = trim($_POST['yeni'] ?? '');
            if (strlen($y) < 6) jsonOut(false, 'Şifre kısa.');
            $db->prepare('UPDATE admin_users SET sifre=? WHERE id=?')->execute([md5($y), $id]);
            jsonOut(true, 'Güncellendi.');

        default:
            jsonOut(false, 'Geçersiz işlem.');
    }
} catch (Throwable $e) {
    jsonOut(false, 'Hata: ' . $e->getMessage());
}
