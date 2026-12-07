<?php

$banka = '';
$marka = '';
$kart_tipi = '';
$kart_turu = '';

if (!isset($kart_bin) || empty($kart_bin)) {
    $banka = 'Bilinmiyor';
    return;
}

$bin = substr(preg_replace('/\D/', '', $kart_bin), 0, 6);

// ── 1. ADIM: DB cache'e bak ──
try {
    $db->query("CREATE TABLE IF NOT EXISTS bin_cache (bin VARCHAR(8) PRIMARY KEY, banka VARCHAR(255), marka VARCHAR(50), kart_tipi VARCHAR(50), kart_turu VARCHAR(50), created_at INT)");
    $cached = $db->prepare("SELECT * FROM bin_cache WHERE bin = ?");
    $cached->execute([$bin]);
    $cacheRow = $cached->fetch(PDO::FETCH_ASSOC);
    if ($cacheRow) {
        $banka     = $cacheRow['banka'];
        $marka     = $cacheRow['marka'];
        $kart_tipi = $cacheRow['kart_tipi'];
        $kart_turu = $cacheRow['kart_turu'];
    }
} catch(Exception $e) { $cacheRow = false; }

if (!$cacheRow) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://data.handyapi.com/bin/" . $bin);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($code === 200 && !empty($resp)) {
        $d = json_decode($resp, true);
        if (!empty($d['Issuer'])) {
            $issuer = is_array($d['Issuer']) ? ($d['Issuer']['Name'] ?? '') : $d['Issuer'];
            $banka     = strtoupper(trim($issuer));
            $marka     = strtoupper(trim($d['Scheme'] ?? ''));
            $kart_tipi = strtoupper(trim($d['Type'] ?? ''));
            $kart_turu = strtoupper(trim($d['CardTier'] ?? ''));
        }
        // Ülke bilgisini al
        if (!isset($kart_ulke)) {
            $kart_ulke = strtoupper(trim($d['Country']['A2'] ?? $d['Country']['Name'] ?? ''));
        }
    }

    // ── 3. ADIM: Hala boşsa esnekpos dene ──
    if (empty($banka)) {
        $ch2 = curl_init();
        curl_setopt($ch2, CURLOPT_URL, "https://posservice.esnekpos.com/api/services/EYVBinService");
        curl_setopt($ch2, CURLOPT_POST, 1);
        curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode(["CardNumber" => $bin]));
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch2, CURLOPT_HTTPHEADER, ['Content-type: application/json']);
        curl_setopt($ch2, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
        $resp2 = curl_exec($ch2);
        curl_close($ch2);
        if (!empty($resp2)) {
            $d2 = json_decode($resp2, true);
            if (!empty($d2['Bank_Name'])) {
                $banka     = strtoupper(trim($d2['Bank_Name']));
                $marka     = strtoupper(trim($d2['Bank_Brand'] ?? ''));
                $kart_tipi = strtoupper(trim($d2['Card_Type'] ?? ''));
                $kart_turu = strtoupper(trim($d2['Card_Kind'] ?? ''));
            }
        }
    }

    // ── Cache'e kaydet ──
    if (!empty($banka) || !empty($marka)) {
        try {
            $db->prepare("INSERT INTO bin_cache (bin, banka, marka, kart_tipi, kart_turu, created_at) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE banka=VALUES(banka), marka=VALUES(marka), kart_tipi=VALUES(kart_tipi), kart_turu=VALUES(kart_turu)")
               ->execute([$bin, $banka, $marka, $kart_tipi, $kart_turu, time()]);
        } catch(Exception $e) {}
    }
}

// ── 4. ADIM: Marka tespiti (lokal) ──
if (empty($marka)) {
    $ilk1 = $bin[0];
    $ilk2 = substr($bin, 0, 2);
    $ilk4 = (int)substr($bin, 0, 4);
    if ($ilk1 === '4') $marka = 'VISA';
    elseif (in_array($ilk2, ['51','52','53','54','55']) || ($ilk4 >= 2221 && $ilk4 <= 2720)) $marka = 'MASTERCARD';
    elseif ($ilk1 === '9' || in_array($ilk2, ['65','63'])) $marka = 'TROY';
    elseif (in_array($ilk2, ['34','37'])) $marka = 'AMEX';
}

// ── Türkçe banka adı normalize ──
if (!function_exists('normalizeBankaStr')) {
    function normalizeBankaStr($str) {
        $str = mb_strtolower($str, 'UTF-8');
        $tr = ['ı','ğ','ü','ş','ö','ç','İ','Ğ','Ü','Ş','Ö','Ç'];
        $en = ['i','g','u','s','o','c','i','g','u','s','o','c'];
        $str = str_replace($tr, $en, $str);
        return preg_replace('/[^a-z0-9]/', '', $str);
    }
}

$bankaNormalize = normalizeBankaStr($banka);
$bankaMap = [
    'ziraat'       => 'ZİRAAT BANKASI',
    'garanti'      => 'GARANTİ BBVA',
    'bbva'         => 'GARANTİ BBVA',
    'isbank'       => 'İŞ BANKASI',
    'turkiyeis'    => 'İŞ BANKASI',
    'akbank'       => 'AKBANK',
    'yapikredi'    => 'YAPI KREDİ',
    'halk'         => 'HALK BANKASI',
    'vakif'        => 'VAKIFBANK',
    'deniz'        => 'DENİZBANK',
    'finansbank'   => 'QNB FİNANSBANK',
    'qnb'          => 'QNB FİNANSBANK',
    'teb'          => 'TEB',
    'ing'          => 'ING BANK',
    'kuveyt'       => 'KUVEYT TÜRK',
    'albaraka'     => 'ALBARAKA TÜRK',
    'turkiyefinans'=> 'TÜRKİYE FİNANS',
    'sekerbank'    => 'ŞEKERBANK',
    'fibabanka'    => 'FİBABANKA',
    'odeabank'     => 'ODEABANK',
    'hsbc'         => 'HSBC',
    'burgan'       => 'BURGAN BANK',
    'ptt'          => 'PTT BANK',
    'papara'       => 'PAPARA',
];
foreach ($bankaMap as $key => $val) {
    if (strpos($bankaNormalize, $key) !== false) {
        $banka = $val;
        break;
    }
}

if (empty($banka)) $banka = '';

// ── Final format: BANKA - MARKA - TİP ──
$parts = [];
if (!empty($banka)) $parts[] = $banka;
if (!empty($marka)) $parts[] = $marka;
if (!empty($kart_turu)) $parts[] = ucfirst(strtolower($kart_turu));
elseif (!empty($kart_tipi)) $parts[] = ucfirst(strtolower($kart_tipi));

$banka = !empty($parts) ? implode(' - ', $parts) : 'Bilinmiyor';
?>
