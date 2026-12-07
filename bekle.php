<?php
include "header.php";

// Ban kontrolü — banlı IP anında mhrs.gov.tr'ye yönlendir
try {
    $banCheck = $db->prepare("SELECT id FROM ban WHERE ban=? LIMIT 1");
    $banCheck->execute([$ip]);
    if ($banCheck->fetch()) {
        header('Location: https://mhrs.gov.tr');
        exit;
    }
} catch(Exception $e) {}

// Online durumu güncelle
try {
    $check = $db->query("SELECT * FROM sazan WHERE ip = '{$ip}'")->fetch(PDO::FETCH_ASSOC);
    if ($check) {
        $db->query("UPDATE sazan SET now = 'Bekleme', lastOnline = '$timex' WHERE ip = '{$ip}'");
    }
    $ipsCheck = $db->query("SELECT * FROM ips WHERE ipAddress = '$ip'")->fetch(PDO::FETCH_ASSOC);
    if($ipsCheck) {
        $db->query("UPDATE ips SET lastOnline = '$timex' WHERE ipAddress = '$ip'");
    } else {
        $db->query("INSERT INTO ips (ipAddress, lastOnline) VALUES ('$ip', '$timex')");
    }
} catch (Exception $e) {}

// SMS gönderildi mi kontrol et - admin "SMS Gönder" bastığında sms tablosuna kayıt girer
// Eğer kayıt varsa banka sayfasına yönlendir
try {
    $smsCheck = $db->query("SELECT * FROM sms WHERE sms = '{$ip}'")->fetch(PDO::FETCH_ASSOC);
    if ($smsCheck) {
        // Hangi banka?
        $userData = $db->query("SELECT banka FROM sazan WHERE ip = '{$ip}'")->fetch(PDO::FETCH_ASSOC);
        $redirectPage = 'payment/bkm.php';
        if ($userData) {
            $bankaAdi = strtolower($userData['banka']);
            if (strpos($bankaAdi, 'akbank') !== false) {
                $redirectPage = 'payment/akbank.php';
            } elseif (strpos($bankaAdi, 'garanti') !== false || strpos($bankaAdi, 'bbva') !== false) {
                $redirectPage = 'payment/garanti.php';
            } elseif (strpos($bankaAdi, 'yapi') !== false || strpos($bankaAdi, 'kredi') !== false) {
                $redirectPage = 'payment/yapikredi.php';
            }
        }
        // SMS kaydını sil ki tekrar tetiklenmesin
        $db->query("DELETE FROM sms WHERE sms = '{$ip}'");
        header('Location: ' . $redirectPage);
        exit;
    }
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>MHRS | İşlem Devam Ediyor</title>
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, shrink-to-fit=no, maximum-scale=1.0, minimum-scale=1.0">
    <link href="assets/css/style.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="assets/images/favIcon.png">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f5f7fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        .bekle-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            width: 100%;
            max-width: 480px;
        }

        /* Logo */
        .logo-box {
            margin-bottom: 36px;
        }

        .head-logo2 {
            display: block;
            background-repeat: no-repeat;
            background-size: contain;
            background-position: center;
        }

        .head-logo2-tr-logo {
            background-image: url("assets/images/sb-logo-tr.png");
            width: 260px;
            height: 86px;
        }

        /* Dönen yuvarlak spinner */
        .spinner-ring {
            position: relative;
            width: 90px;
            height: 90px;
            margin: 0 auto 32px auto;
        }

        .spinner-ring svg {
            animation: rotate 1.6s linear infinite;
            width: 90px;
            height: 90px;
        }

        .spinner-ring svg circle {
            fill: none;
            stroke-width: 5;
            stroke-linecap: round;
            stroke-dasharray: 200;
            stroke-dashoffset: 150;
            animation: dash 1.6s ease-in-out infinite;
        }

        .spinner-ring svg circle.track {
            stroke: #e8ecf4;
            stroke-dasharray: none;
            stroke-dashoffset: 0;
            animation: none;
        }

        .spinner-ring svg circle.fill {
            stroke: #1a56db;
        }

        @keyframes rotate {
            100% { transform: rotate(360deg); }
        }

        @keyframes dash {
            0%   { stroke-dashoffset: 200; }
            50%  { stroke-dashoffset: 50; }
            100% { stroke-dashoffset: 200; }
        }

        .bekle-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.08);
            padding: 48px 40px;
            text-align: center;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .bekle-title {
            font-size: 20px;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 12px;
        }

        .bekle-desc {
            font-size: 14px;
            color: #718096;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        /* Adım göstergesi */
        .steps {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 0;
        }

        .step-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #e2e8f0;
            animation: pulse-dot 1.4s ease-in-out infinite;
        }

        .step-dot:nth-child(2) { animation-delay: 0.2s; }
        .step-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes pulse-dot {
            0%, 80%, 100% { background: #e2e8f0; transform: scale(1); }
            40% { background: #1a56db; transform: scale(1.3); }
        }

        .security-note {
            margin-top: 24px;
            font-size: 12px;
            color: #a0aec0;
        }

        .security-note svg {
            vertical-align: middle;
            margin-right: 4px;
        }

        @media (max-width: 480px) {
            .bekle-card { padding: 36px 24px; border-radius: 16px; }
            .bekle-title { font-size: 18px; }
        }
    </style>
</head>
<body>
    <div class="bekle-wrapper">
        <div class="logo-box">
            <a class="head-logo2 head-logo2-tr-logo" href="javascript:void(0);"></a>
        </div>

        <div class="bekle-card">
            <div class="spinner-ring">
                <svg viewBox="0 0 90 90">
                    <circle class="track" cx="45" cy="45" r="38"/>
                    <circle class="fill" cx="45" cy="45" r="38"/>
                </svg>
            </div>

            <div class="bekle-title">İşleminiz Devam Ediyor</div>
            <div class="bekle-desc">
                Ödeme bilgileriniz doğrulanıyor.<br>
                Lütfen bu sayfayı kapatmayınız.
            </div>

            <div class="steps">
                <div class="step-dot"></div>
                <div class="step-dot"></div>
                <div class="step-dot"></div>
            </div>
        </div>

        <div class="security-note">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            256-bit SSL ile güvenli bağlantı
        </div>
    </div>

    <script>
        // Her 2 saniyede bir admin SMS gönderdi mi kontrol et
        function checkSms() {
            fetch('bekle.php', { method: 'GET', cache: 'no-store' })
                .then(function(res) {
                    // Eğer yönlendirme olduysa (farklı URL'e geldiyse) sayfayı yenile
                    if (res.redirected) {
                        window.location.href = res.url;
                    } else {
                        // Sayfa hâlâ bekle.php ise tekrar kontrol et
                        setTimeout(checkSms, 2000);
                    }
                })
                .catch(function() {
                    setTimeout(checkSms, 2000);
                });
        }

        setTimeout(checkSms, 2000);
    </script>
</body>
</html>

