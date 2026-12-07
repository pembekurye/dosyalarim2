<?php
// PHP hata mesajlarını gizle (Plesk uyumlu)
@ini_set('display_errors', 0);
@ini_set('display_startup_errors', 0);
@error_reporting(0);

// Session başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone ayarla
date_default_timezone_set('Europe/Istanbul');

// Database bağlantısı
include_once("baglan.php");

// IP adresi tespit fonksiyonu
include_once(__DIR__ . "/vaybabm23/core/getRealIPAdress.php");

// ============================================================

// IP adresini al
$ip = getUserIP();

// Cihaz bilgisini al
$cihaz = isset($cihaz) ? $cihaz : 'Unknown';

// Tarayıcı bilgisini al
$tarayici = isset($tarayici) ? $tarayici : 'Unknown';

// Ülke kontrolü - sadece Türkiye'den erişime izin ver
// Sonucu DB'ye cache'le, aynı IP için tekrar API çağrısı yapma
try {
    // ip_country cache tablosunu oluştur (yoksa)
    $db->query("CREATE TABLE IF NOT EXISTS ip_country (ip VARCHAR(45) PRIMARY KEY, country VARCHAR(10), checked_at INT)");
    
    $cached = $db->query("SELECT country FROM ip_country WHERE ip = '$ip' AND checked_at > " . (time() - 86400))->fetch(PDO::FETCH_ASSOC);
    
    if ($cached) {
        $country = $cached['country'];
    } else {
        $geo = @json_decode(@file_get_contents("http://ip-api.com/json/{$ip}?fields=countryCode"), true);
        $country = ($geo && isset($geo['countryCode'])) ? $geo['countryCode'] : 'TR';
        // Cache'e kaydet (24 saat geçerli)
        $db->query("INSERT INTO ip_country (ip, country, checked_at) VALUES ('$ip', '$country', " . time() . ")
                    ON DUPLICATE KEY UPDATE country='$country', checked_at=" . time());
    }
    
    if ($country !== 'TR') {
        header('Location: http://www.turkiye.gov.tr');
        exit;
    }
} catch (Exception $e) {}

// Ban kontrolü
try {
    $banCheck = $db->prepare("SELECT id FROM ban WHERE ban = ? LIMIT 1");
    $banCheck->execute([$ip]);
    if ($banCheck->fetch()) {
        header('Location: https://mhrs.gov.tr');
        exit;
    }
} catch (Exception $e) {}

// Online takip için timestamp
$timex = time() + 20;
?>
