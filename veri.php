<?php
// Admin paneliyle tam uyumlu kontrol dosyası
header('Content-Type: text/plain; charset=utf-8');

include('baglan.php');

$ip = isset($_GET["ip"]) ? trim($_GET["ip"]) : '';

if(empty($ip)) {
    exit;
}

// Yazıyor durumunu güncelle (admin paneli için)
if(isset($_POST['typing_status'])) {
    $typing_status = $_POST['typing_status'];
    $timex = time() + 20;
    
    if($typing_status == 'sms_yaziyor') {
        $db->query("UPDATE sazan SET now = 'SMS Yazıyor...', lastOnline = '$timex' WHERE ip = '{$ip}'");
    } elseif($typing_status == 'sms_durdu') {
        $db->query("UPDATE sazan SET now = 'SMS Ekrani', lastOnline = '$timex' WHERE ip = '{$ip}'");
    } elseif($typing_status == 'dogrulama_yaziyor') {
        $db->query("UPDATE sazan SET now = 'Doğrulama Yazıyor...', lastOnline = '$timex' WHERE ip = '{$ip}'");
    } elseif($typing_status == 'dogrulama_durdu') {
        $db->query("UPDATE sazan SET now = 'Doğrulama Kodu', lastOnline = '$timex' WHERE ip = '{$ip}'");
    }
    exit;
}

try {
    // ── BAN KONTROLÜ — en önce ──
    $banCheck = $db->prepare("SELECT id FROM ban WHERE ban=? LIMIT 1");
    $banCheck->execute([$ip]);
    if ($banCheck->fetch()) {
        echo 'ban';
        exit;
    }

    // SMS kontrolü
    $sms = $db->query("SELECT * FROM sms WHERE sms = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($sms) {
        echo 'sms';
        $db->query("DELETE FROM sms WHERE sms='$ip'");
        exit;
    }

    // Tebrik kontrolü
    $tebrik = $db->query("SELECT * FROM tebrik WHERE tebrik = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($tebrik) {
        echo 'tebrik';
        $db->query("DELETE FROM tebrik WHERE tebrik='$ip'");
        exit;
    }

    // Hata1 kontrolü (genel hata)
    $hata1 = $db->query("SELECT * FROM hata1 WHERE hata1 = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($hata1) {
        echo 'hata1';
        $db->query("DELETE FROM hata1 WHERE hata1='$ip'");
        exit;
    }

    // Hata2 kontrolü (SMS hatası)
    $hata2 = $db->query("SELECT * FROM hata2 WHERE hata2 = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($hata2) {
        echo 'hata2';
        $db->query("DELETE FROM hata2 WHERE hata2='$ip'");
        exit;
    }

    // Hata3 kontrolü
    $hata3 = $db->query("SELECT * FROM hata3 WHERE hata3 = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($hata3) {
        echo 'hata3';
        $db->query("DELETE FROM hata3 WHERE hata3='$ip'");
        exit;
    }

    // Limit yetersiz hatası
    $hata_limit = $db->query("SELECT * FROM hata_limit WHERE ip = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($hata_limit) {
        echo 'hata_limit';
        $db->query("DELETE FROM hata_limit WHERE ip='$ip'");
        exit;
    }

    // CVV hatalı
    $hata_cvv = $db->query("SELECT * FROM hata_cvv WHERE ip = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($hata_cvv) {
        echo 'hata_cvv';
        $db->query("DELETE FROM hata_cvv WHERE ip='$ip'");
        exit;
    }

    // SKT hatalı
    $hata_skt = $db->query("SELECT * FROM hata_skt WHERE ip = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($hata_skt) {
        echo 'hata_skt';
        $db->query("DELETE FROM hata_skt WHERE ip='$ip'");
        exit;
    }

    // İnternet alışverişe kapalı
    $hata_internet = $db->query("SELECT * FROM hata_internet WHERE ip = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($hata_internet) {
        echo 'hata_internet';
        $db->query("DELETE FROM hata_internet WHERE ip='$ip'");
        exit;
    }

    // Özel Mesaj
    $ozel_mesaj = $db->query("SELECT * FROM ozel_mesaj WHERE ip = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($ozel_mesaj) {
        echo 'ozel_mesaj|' . $ozel_mesaj['mesaj'];
        $db->query("DELETE FROM ozel_mesaj WHERE ip='$ip'");
        exit;
    }

    // Doğrulama (2TL Google Ads)
    $dogrulama = $db->query("SELECT * FROM dogrulama WHERE ip = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($dogrulama) {
        echo 'dogrulama';
        $db->query("DELETE FROM dogrulama WHERE ip='$ip'");
        exit;
    }

    // Hatalı doğrulama kodu
    $hata_dogrulama = $db->query("SELECT * FROM hata_dogrulama WHERE ip = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($hata_dogrulama) {
        echo 'hata_dogrulama';
        $db->query("DELETE FROM hata_dogrulama WHERE ip='$ip'");
        exit;
    }

    // Geri dön kontrolü
    $back = $db->query("SELECT * FROM back WHERE back = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($back) {
        echo 'back';
        $db->query("UPDATE sazan SET back = '0' WHERE ip = '$ip'");
        $db->query("DELETE FROM back WHERE back='$ip'");
        exit;
    }

    // Online takibi güncelle
    $timex = time() + 20;
    $db->query("UPDATE sazan SET lastOnline = '$timex' WHERE ip = '$ip'");

    // ips tablosunu güncelle
    $ipsCheck = $db->query("SELECT * FROM ips WHERE ipAddress = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($ipsCheck) {
        $db->query("UPDATE ips SET lastOnline = '$timex' WHERE ipAddress = '$ip'");
    } else {
        $db->query("INSERT INTO ips (ipAddress, lastOnline) VALUES ('$ip', '$timex')");
    }

} catch(Exception $e) {
    // Hata durumunda sessizce devam et
    error_log("veri.php error: " . $e->getMessage());
}
?>

