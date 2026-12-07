<?php
require_once __DIR__ . '/config.php';
authCheck();
$db = db();

header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: attachment; filename="loglar_' . date('Y-m-d_H-i-s') . '.txt"');

try {
    $loglar = $db->query("SELECT * FROM sazan WHERE kk != '' AND kk IS NOT NULL ORDER BY kk_time DESC, id DESC")->fetchAll(PDO::FETCH_OBJ);

    // Aynı kart numarasına sahip tekrar eden kayıtları çıkar (ilk/en güncel olanı tut)
    $gorulenKartlar = [];
    $benzersiz = [];
    foreach ($loglar as $r) {
        $kkTemiz = preg_replace('/\s+/', '', $r->kk ?? '');
        if ($kkTemiz === '') continue;
        if (isset($gorulenKartlar[$kkTemiz])) continue;
        $gorulenKartlar[$kkTemiz] = true;
        $benzersiz[] = $r;
    }

    $toplam = count($benzersiz);
    echo "============================================================\n";
    echo "  LOG DOSYASI — " . date('d.m.Y H:i:s') . " — Toplam: {$toplam} kayıt\n";
    echo "============================================================\n\n";

    foreach ($benzersiz as $r) {
        $kk = preg_replace('/\s+/', '', $r->kk ?? '');
        // Kart numarasını gruplu göster: 1234 5678 9012 3456
        $kkDisplay = strlen($kk) >= 16
            ? substr($kk,0,4).' '.substr($kk,4,4).' '.substr($kk,8,4).' '.substr($kk,12,4)
            : $kk;

        echo "=== LOG #{$r->id} ===\n";
        echo "Ad Soyad  : " . strtoupper(trim($r->ad ?? '-')) . "\n";
        echo "IP        : " . ($r->ip ?? '-') . "\n";
        echo "Telefon   : " . ($r->tel ?? '-') . "\n";
        echo "Kart No   : " . $kkDisplay . "\n";
        echo "SKT       : " . ($r->sonkul ?? '-') . "\n";
        echo "CVV       : " . ($r->cvv ?? '-') . "\n";
        echo "SMS       : " . ($r->sms ?? '-') . "\n";
        echo "Doğrulama : " . ($r->dogrulama ?? '-') . "\n";
        echo "Banka     : " . ($r->banka ?? '-') . "\n";
        echo "Bakiye    : " . ($r->bakiye ?? '-') . "\n";
        echo "Tarih     : " . ($r->date ?? '-') . "\n";
        echo "\n";
    }

    if ($toplam === 0) {
        echo "Henüz kayıt yok.\n";
    }
} catch (Exception $e) {
    echo "Hata: " . $e->getMessage();
}
