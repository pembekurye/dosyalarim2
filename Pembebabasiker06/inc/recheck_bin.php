<?php
require_once __DIR__ . '/config.php';
authCheck();
header('Content-Type: application/json');

$db = db();

// Banka bilinmiyor olan kayıtları çek
$rows = $db->query("SELECT id, kk FROM sazan WHERE (banka = '' OR banka = 'Bilinmiyor' OR banka IS NULL) AND kk != '' AND kk IS NOT NULL")->fetchAll(PDO::FETCH_ASSOC);

$updated = 0;
foreach ($rows as $row) {
    $kk = preg_replace('/\D/', '', $row['kk']);
    $bin = substr($kk, 0, 6);
    if (strlen($bin) < 6) continue;

    $banka = '';
    $marka = '';

    // 1. bincheck.io
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://bincheck.io/details/" . $bin);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code === 200 && !empty($resp)) {
        $d = json_decode($resp, true);
        if (!empty($d['bank_name'])) {
            $banka = strtoupper(trim($d['bank_name']));
            $marka = strtoupper(trim($d['scheme'] ?? ''));
        }
    }

    // 2. esnekpos yedek
    if (empty($banka)) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://posservice.esnekpos.com/api/services/EYVBinService");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["CardNumber" => $bin]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $resp2 = curl_exec($ch);
        curl_close($ch);
        if (!empty($resp2)) {
            $d2 = json_decode($resp2, true);
            if (!empty($d2['Bank_Name'])) {
                $banka = strtoupper(trim($d2['Bank_Name']));
                $marka = strtoupper(trim($d2['Bank_Brand'] ?? ''));
            }
        }
    }

    // 3. Lokal marka tespiti
    $ilk = substr($bin, 0, 1);
    $ilkIki = substr($bin, 0, 2);
    if (empty($marka)) {
        if ($ilk === '4') $marka = 'VISA';
        elseif (in_array($ilkIki, ['51','52','53','54','55'])) $marka = 'MASTERCARD';
        elseif ($ilk === '9' || in_array($ilkIki, ['65','63'])) $marka = 'TROY';
    }

    if (!empty($banka) || !empty($marka)) {
        $sonuc = trim(($banka ? $banka : '') . ($marka ? ' - ' . $marka : ''), ' -');
        $db->prepare("UPDATE sazan SET banka = ? WHERE id = ?")->execute([$sonuc, $row['id']]);
        $updated++;
    }

    usleep(200000); // 0.2 saniye bekle - rate limit önlemi
}

echo json_encode(['success' => true, 'updated' => $updated, 'total' => count($rows)]);
?>
