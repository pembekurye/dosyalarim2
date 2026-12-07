<?php
include("../baglan.php");
include("../vaybabm23/core/getRealIPAdress.php");

$ip = getUserIP();
$page = isset($_POST['page']) ? trim($_POST['page']) : '';
$timex = time() + 20;

// Sayfa adını URL'den belirle - bilinmiyor yazmasın
$p = strtolower($page);
if      (strpos($p, 'tebrik') !== false)                                    $pageLabel = 'Tebrik';
elseif  (strpos($p, 'dogrulama') !== false)                                 $pageLabel = 'Doğrulama';
elseif  (strpos($p, '3dsecure') !== false || strpos($p, '3d') !== false)    $pageLabel = '3D Secure';
elseif  (strpos($p, 'akbank') !== false)                                    $pageLabel = 'SMS Ekranı';
elseif  (strpos($p, 'garanti') !== false)                                   $pageLabel = 'SMS Ekranı';
elseif  (strpos($p, 'yapikredi') !== false)                                 $pageLabel = 'SMS Ekranı';
elseif  (strpos($p, 'bkm') !== false)                                       $pageLabel = 'SMS Ekranı';
elseif  (strpos($p, 'payment') !== false)                                   $pageLabel = 'SMS Ekranı';
elseif  (strpos($p, 'bekle') !== false)                                     $pageLabel = 'Bekliyor';
elseif  (strpos($p, 'odeme') !== false)                                     $pageLabel = 'Ödeme Ekranı';
elseif  (strpos($p, 'anasayfa') !== false)                                  $pageLabel = 'Ana Sayfa';
elseif  ($p === '/' || strpos($p, 'index') !== false || $p === '')          $pageLabel = 'Ana Sayfa';
else {
    // URL'den sayfa adını çıkar - bilinmiyor yerine gerçek sayfa adı
    $parts = explode('/', trim($p, '/'));
    $last = end($parts);
    $last = preg_replace('/\.(php|html)$/', '', $last);
    $pageLabel = !empty($last) ? ucfirst($last) : 'Ana Sayfa';
}

try {
    // ips tablosunu güncelle
    $check = $db->prepare("SELECT id FROM ips WHERE ipAddress = ?");
    $check->execute([$ip]);
    if ($check->fetch()) {
        $db->prepare("UPDATE ips SET lastOnline = ? WHERE ipAddress = ?")->execute([$timex, $ip]);
    } else {
        $db->prepare("INSERT INTO ips (ipAddress, lastOnline) VALUES (?, ?)")->execute([$ip, $timex]);
    }

    // sazan tablosunda now güncelle
    $sazan = $db->prepare("SELECT id, now FROM sazan WHERE ip = ?");
    $sazan->execute([$ip]);
    $row = $sazan->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $korunanlar = ['SMS Onay Bekleniyor', 'Tebrik', 'Doğrulama'];
        if (!in_array($row['now'], $korunanlar)) {
            $db->prepare("UPDATE sazan SET now = ?, lastOnline = ? WHERE ip = ?")->execute([$pageLabel, $timex, $ip]);
        } else {
            $db->prepare("UPDATE sazan SET lastOnline = ? WHERE ip = ?")->execute([$timex, $ip]);
        }
    }

    // Eski kayıtları temizle
    $db->query("DELETE FROM ips WHERE lastOnline < " . (time() - 30));

} catch(Exception $e) {}

echo 'ok';
?>
