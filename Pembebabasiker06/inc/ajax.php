<?php
require_once __DIR__ . '/config.php';
authCheck();
header('Content-Type: application/json');

$db     = db();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {

        // ── Debit engel toggle ──
        case 'debit_engel':
            $durum = (int)($_POST['durum'] ?? 0);
            try { $db->query("ALTER TABLE site ADD COLUMN debit_engel TINYINT DEFAULT 0"); } catch(Exception $e) {}
            $db->prepare("UPDATE site SET debit_engel=? WHERE id=1")->execute([$durum]);
            jsonOut(true, $durum ? 'Debit kart engeli açıldı.' : 'Debit kart engeli kapatıldı.');

        // ── İstatistikler ──
        case 'stats':
            $log    = $db->query("SELECT COUNT(*) FROM sazan WHERE kk != '' AND kk IS NOT NULL")->fetchColumn();
            $ban    = $db->query("SELECT COUNT(*) FROM ban")->fetchColumn();
            $now    = time();
            $online = 0;
            foreach ($db->query("SELECT lastOnline FROM ips")->fetchAll(PDO::FETCH_COLUMN) as $t) {
                if ($t > $now) $online++;
            }
            jsonOut(true, '', ['log' => $log, 'ban' => $ban, 'online' => $online]);

        // ── Telegram kaydet ──
        case 'tg_kaydet':
            $token = trim($_POST['telegram_token'] ?? '');
            $chat  = trim($_POST['telegram_chat']  ?? '');
            // Kolonlar yoksa ekle
            try { $db->query("ALTER TABLE site ADD COLUMN telegram_token VARCHAR(255) DEFAULT ''"); } catch(Exception $e) {}
            try { $db->query("ALTER TABLE site ADD COLUMN telegram_chat VARCHAR(100) DEFAULT ''"); } catch(Exception $e) {}
            $db->prepare("UPDATE site SET telegram_token=?, telegram_chat=? WHERE id=1")->execute([$token, $chat]);
            jsonOut(true, 'Telegram ayarları kaydedildi.');

        // ── Telegram test ──
        case 'tg_test':
            tg("✅ <b>Test mesajı</b>\nAdmin panel bağlantısı başarılı!\nTarih: " . date('d.m.Y H:i:s'));
            jsonOut(true, 'Test mesajı gönderildi.');

        // ── POS kaydet ──
        case 'pos_kaydet':
            $pos = trim($_POST['pos_adi'] ?? '');
            $db->prepare("UPDATE site SET pos_adi=? WHERE id=1")->execute([$pos]);
            jsonOut(true, 'POS adı kaydedildi.');

        // ── SMS gönder ──
        case 'sms_gonder':
            $ip = trim($_POST['ip'] ?? '');
            if (!$ip) jsonOut(false, 'IP bulunamadı.');
            $db->prepare("INSERT INTO sms (sms) VALUES (?)")->execute([$ip]);
            jsonOut(true, 'SMS gönderildi.');

        // ── Hatalı SMS ──
        case 'hatali_sms':
            $ip = trim($_POST['ip'] ?? '');
            $db->prepare("INSERT INTO hata2 (hata2) VALUES (?)")->execute([$ip]);
            // sazan tablosuna hatalı sms kaydı
            try { $db->query("ALTER TABLE sazan ADD COLUMN sms_hatali VARCHAR(100) DEFAULT ''"); } catch(Exception $e) {}
            $db->prepare("UPDATE sazan SET sms_hatali = CONCAT(IFNULL(sms_hatali,''), IF(sms_hatali IS NULL OR sms_hatali='', '', '|'), sms) WHERE ip=?")->execute([$ip]);
            $db->prepare("UPDATE sazan SET sms = '' WHERE ip=?")->execute([$ip]);
            jsonOut(true, 'Hatalı SMS gönderildi.');

        // ── Hata ekranları ──
        case 'hata_limit':
            $db->prepare("INSERT INTO hata_limit (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Limit hatası gönderildi.');
        case 'hata_cvv':
            $db->prepare("INSERT INTO hata_cvv (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'CVV hatası gönderildi.');
        case 'hata_skt':
            $db->prepare("INSERT INTO hata_skt (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'SKT hatası gönderildi.');
        case 'hata_internet':
            $db->prepare("INSERT INTO hata_internet (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'İnternet hatası gönderildi.');
        case 'hata_banka':
            $db->prepare("INSERT INTO hata_banka (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Banka reddi gönderildi.');
        case 'hata_provizyon':
            $db->prepare("INSERT INTO hata_provizyon (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Provizyon reddi gönderildi.');
        case 'hata_genel':
            $db->prepare("INSERT INTO hata1 (hata1) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Genel hata gönderildi.');

        // ── Doğrulama ──
        case 'dogrulama_gonder':
            $db->prepare("INSERT INTO dogrulama (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Doğrulama gönderildi.');
        case 'hata_dogrulama':
            $db->prepare("INSERT INTO hata_dogrulama (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Hatalı doğrulama gönderildi.');

        // ── Tebrik / Geri dön ──
        case 'tebrik':
            $db->prepare("INSERT INTO tebrik (tebrik) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Tebrik sayfasına yönlendirildi.');
        case 'geri_don':
            $db->prepare("INSERT INTO back (back) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Geri dönüş gönderildi.');

        // ── IP Ban ──
        case 'ip_banla':
            $ip = trim($_POST['ip'] ?? '');
            if (!$ip) jsonOut(false, 'IP bulunamadı.');
            $check = $db->prepare("SELECT id FROM ban WHERE ban=?");
            $check->execute([$ip]);
            if ($check->fetch()) jsonOut(false, 'Bu IP zaten banlı!');
            $tarih = date('d.m.Y H:i');
            $db->prepare("INSERT INTO ban (ban, ulke, cihaz, tarayici, date) VALUES (?, 'Bilinmiyor', '', '', ?)")->execute([$ip, $tarih]);
            $db->prepare("DELETE FROM sazan WHERE ip=?")->execute([$ip]);
            jsonOut(true, 'IP banlı.');

        // ── Log sil ──
        case 'log_sil':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) jsonOut(false, 'ID bulunamadı.');
            $db->prepare("DELETE FROM sazan WHERE id=?")->execute([$id]);
            jsonOut(true, 'Log silindi.');

        // ── Tüm logları sil ──
        case 'tum_sil':
            $db->query("TRUNCATE TABLE sazan");
            jsonOut(true, 'Tüm loglar silindi.');

        // ── Ban kaldır ──
        case 'ban_kaldir':
            $ip = trim($_POST['ip'] ?? '');
            $db->prepare("DELETE FROM ban WHERE ban=?")->execute([$ip]);
            jsonOut(true, 'Ban kaldırıldı.');

        // ── Kullanıcı ekle ──
        case 'kullanici_ekle':
            $kul  = trim($_POST['kul'] ?? '');
            $pass = trim($_POST['pass'] ?? '');
            if (strlen($kul) < 3) jsonOut(false, 'Kullanıcı adı en az 3 karakter olmalı.');
            if (strlen($pass) < 6) jsonOut(false, 'Şifre en az 6 karakter olmalı.');
            $chk = $db->prepare("SELECT id FROM admin_users WHERE kullanici_adi=?");
            $chk->execute([$kul]);
            if ($chk->fetch()) jsonOut(false, 'Bu kullanıcı adı zaten var.');
            $db->prepare("INSERT INTO admin_users (kullanici_adi,sifre) VALUES (?,?)")->execute([$kul, md5($pass)]);
            jsonOut(true, 'Kullanıcı eklendi.');

        // ── Kullanıcı sil ──
        case 'kullanici_sil':
            $id = (int)($_POST['id'] ?? 0);
            if ($id == 1) jsonOut(false, 'Ana admin silinemez.');
            $db->prepare("DELETE FROM admin_users WHERE id=?")->execute([$id]);
            jsonOut(true, 'Kullanıcı silindi.');

        // ── Şifre değiştir ──
        case 'sifre_degistir':
            $id      = (int)($_POST['id'] ?? 0);
            $yeni    = trim($_POST['yeni'] ?? '');
            if (strlen($yeni) < 6) jsonOut(false, 'Şifre en az 6 karakter olmalı.');
            $db->prepare("UPDATE admin_users SET sifre=? WHERE id=?")->execute([md5($yeni), $id]);
            jsonOut(true, 'Şifre güncellendi.');

        // ── Ozel mesaj ──
        case 'ozel_mesaj':
            $ip  = trim($_POST['ip'] ?? '');
            $msg = htmlspecialchars(trim($_POST['mesaj'] ?? ''));
            if (!$ip || !$msg) jsonOut(false, 'IP ve mesaj gerekli.');
            $db->prepare("DELETE FROM ozel_mesaj WHERE ip=?")->execute([$ip]);
            $db->prepare("INSERT INTO ozel_mesaj (ip,mesaj) VALUES (?,?)")->execute([$ip, $msg]);
            jsonOut(true, 'Mesaj gönderildi.');

        default:
            jsonOut(false, 'Geçersiz işlem.');
    }
} catch (Exception $e) {
    jsonOut(false, 'Hata: ' . $e->getMessage());
}
