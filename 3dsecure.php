<?php
date_default_timezone_set('Europe/Istanbul');
include("./Pembebabasiker06/core/getRealIPAdress.php");
include("baglan.php");

$ip = getUserIP();

// Ban kontrolü
$ban = $db->query("SELECT * FROM ban", PDO::FETCH_ASSOC);
foreach($ban as $kontrol){
    if($kontrol['ban'] == $ip){ 
        header('Location:http://www.turkiye.gov.tr');
        exit;
    } 
}

$check = $db->query("SELECT * FROM sazan WHERE ip = '{$ip}'")->fetch(PDO::FETCH_ASSOC);

// Kontrol parametresi
$control = isset($_GET['control']) ? $_GET['control'] : '';

// Türkçe karakterleri normalize et (küçük harfe çevir, özel karakterleri temizle)
function normalizeBankaAdi($str) {
    $str = mb_strtolower($str, 'UTF-8');
    // Türkçe karakterleri İngilizce karşılıklarına çevir
    $turkce = ['ı', 'ğ', 'ü', 'ş', 'ö', 'ç', 'İ', 'Ğ', 'Ü', 'Ş', 'Ö', 'Ç', 'i̇', 'İ'];
    $ingilizce = ['i', 'g', 'u', 's', 'o', 'c', 'i', 'g', 'u', 's', 'o', 'c', 'i', 'i'];
    $str = str_replace($turkce, $ingilizce, $str);
    // Sadece harf ve rakamları tut
    $str = preg_replace('/[^a-z0-9]/', '', $str);
    return $str;
}

// Banka adı içinde anahtar kelime ara
function bankaIcerir($banka_bilgi, $anahtarlar) {
    $normalized = normalizeBankaAdi($banka_bilgi);
    foreach($anahtarlar as $anahtar) {
        if(strpos($normalized, $anahtar) !== false) {
            return true;
        }
    }
    return false;
}

// Yönlendirme fonksiyonu
function yonlendir($sayfa, $control) {
    if($control == "error") {
        header("Location: /payment/{$sayfa}?control=error");
    } else if($control == "success") {
        header("Location: /payment/{$sayfa}?control=success");
    } else {
        header("Location: /payment/{$sayfa}");
    }
    exit;
}

// Banka kontrolü - sadece Akbank, Garanti, Yapı Kredi özel sayfa, diğerleri BKM
if($check && isset($check['banka'])) {
    $banka = $check['banka'];
    
    // Yapı Kredi
    if(bankaIcerir($banka, ['yapi', 'yapikredi', 'kredi'])) {
        yonlendir('yapikredi.php', $control);
    }
    // Akbank
    else if(bankaIcerir($banka, ['akbank'])) {
        yonlendir('akbank.php', $control);
    }
    // Garanti
    else if(bankaIcerir($banka, ['garanti', 'bbva'])) {
        yonlendir('garanti.php', $control);
    }
    // Diğer tüm bankalar -> BKM
    else {
        yonlendir('bkm.php', $control);
    }
} else {
    // Kullanıcı bulunamadıysa BKM'e yönlendir
    yonlendir('bkm.php', $control);
}
?>

