<?php
include "header.php";

// Online durumunu güncelle
try {
    $db->query("UPDATE sazan SET now='Tebrik Ekranı', lastOnline='$timex' WHERE ip = '{$ip}'");
} catch(Exception $e) {}

unset($_SESSION['selected_amount']);
unset($_SESSION['current_step']);
unset($_SESSION['temp_tel']);
unset($_SESSION['temp_plaka']);

// Kullanıcı adını çek
$kullaniciAd = '';
try {
    $row = $db->query("SELECT ad FROM sazan WHERE ip = '{$ip}' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['ad'])) {
        $kullaniciAd = strtoupper(trim($row['ad']));
    }
} catch(Exception $e) {}

// Randevu referans numarası üret
$refNo = 'MHRS-' . strtoupper(substr(md5($ip . time()), 0, 8));
$tarih = date('d.m.Y');
$saat  = date('H:i');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>MHRS | Randevu Onaylandı</title>
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0">
    <link rel="shortcut icon" href="assets/images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #eef2f7;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .page-header {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 6px rgba(0,0,0,.07);
        }
        .header-logo img { height: 38px; }
        .header-secure {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            color: #16a34a;
            font-weight: 600;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .header-secure svg { width: 13px; height: 13px; }

        /* MAIN */
        .main-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 16px 40px;
        }

        .success-wrap {
            width: 100%;
            max-width: 480px;
        }

        /* BÜYÜK ONAY KARTI */
        .success-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0,0,0,.09);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,.04);
            animation: cardIn .5s cubic-bezier(.34,1.56,.64,1);
        }
        @keyframes cardIn {
            from { transform: translateY(28px) scale(.97); opacity: 0; }
            to   { transform: translateY(0) scale(1);    opacity: 1; }
        }

        /* YEŞİL ÜSTLÜK */
        .success-top {
            background: linear-gradient(135deg, #15803d 0%, #16a34a 60%, #22c55e 100%);
            padding: 40px 24px 36px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .success-top::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
        }
        .success-top::after {
            content: '';
            position: absolute;
            bottom: -30px; left: -30px;
            width: 120px; height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,.05);
        }

        /* ONAY İKONU */
        .check-ring {
            width: 88px; height: 88px;
            border-radius: 50%;
            background: rgba(255,255,255,.18);
            border: 3px solid rgba(255,255,255,.4);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            animation: ringPop .6s .15s cubic-bezier(.34,1.56,.64,1) both;
        }
        @keyframes ringPop {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }
        .check-ring svg { width: 44px; height: 44px; }

        .success-top h1 {
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.2px;
            margin-bottom: 6px;
            position: relative;
        }
        .success-top .sub {
            color: rgba(255,255,255,.8);
            font-size: 13px;
            font-weight: 500;
            position: relative;
        }

        /* BODY */
        .success-body {
            padding: 28px 24px 24px;
        }

        /* RANDEVU BİLGİ KUTUSU */
        .randevu-box {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .randevu-box-title {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .randevu-box-title svg { width: 13px; height: 13px; color: #64748b; }

        .randevu-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .randevu-row:last-child { border-bottom: none; padding-bottom: 0; }
        .randevu-row:first-of-type { padding-top: 0; }

        .randevu-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .randevu-label svg { width: 13px; height: 13px; opacity: .7; }

        .randevu-val {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }
        .randevu-val.green { color: #16a34a; }
        .randevu-val.ref {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            color: #1d4ed8;
            background: #eff6ff;
            padding: 3px 8px;
            border-radius: 6px;
            letter-spacing: .5px;
        }

        /* BİLGİ NOTU */
        .info-note {
            background: #eff6ff;
            border: 1.5px solid #bfdbfe;
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        .info-note svg { width: 16px; height: 16px; color: #2563eb; flex-shrink: 0; margin-top: 1px; }
        .info-note p {
            font-size: 12px;
            color: #1e40af;
            line-height: 1.65;
            font-weight: 500;
        }

        /* BUTON */
        .btn-main {
            width: 100%;
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 15px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 16px rgba(29,78,216,.3);
            text-decoration: none;
            transition: opacity .2s;
            -webkit-appearance: none;
        }
        .btn-main:active { opacity: .9; }
        .btn-main svg { width: 16px; height: 16px; }

        /* FOOTER */
        .page-footer {
            text-align: center;
            padding: 16px;
            font-size: 11px;
            color: #94a3b8;
        }
        .page-footer a { color: #64748b; text-decoration: none; }

        /* PARÇACIK ANİMASYONU */
        .particle {
            position: fixed;
            width: 8px; height: 8px;
            border-radius: 2px;
            top: -10px;
            pointer-events: none;
            animation: particleFall linear forwards;
            z-index: 9999;
        }
        @keyframes particleFall {
            0%   { transform: translateY(0) rotate(0deg);   opacity: 1; }
            80%  { opacity: 1; }
            100% { transform: translateY(100vh) rotate(540deg); opacity: 0; }
        }

        @media (max-width: 400px) {
            .success-top { padding: 32px 18px 28px; }
            .success-top h1 { font-size: 19px; }
            .success-body { padding: 22px 18px 20px; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="page-header">
    <div class="header-logo">
        <img src="assets/images/login-logo.png" alt="MHRS" onerror="this.style.display='none'">
    </div>
    <div class="header-secure">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        Güvenli İşlem
    </div>
</div>

<div class="main-wrap">
    <div class="success-wrap">

        <div class="success-card">

            <!-- YEŞİL ÜSTLÜK -->
            <div class="success-top">
                <div class="check-ring">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <h1>Randevunuz Alındı!</h1>
                <div class="sub">İşleminiz başarıyla tamamlandı</div>
            </div>

            <!-- BODY -->
            <div class="success-body">

                <!-- RANDEVU BİLGİLERİ -->
                <div class="randevu-box">
                    <div class="randevu-box-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Randevu Detayları
                    </div>

                    <?php if (!empty($kullaniciAd)): ?>
                    <div class="randevu-row">
                        <span class="randevu-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Ad Soyad
                        </span>
                        <span class="randevu-val"><?= htmlspecialchars($kullaniciAd) ?></span>
                    </div>
                    <?php endif; ?>

                    <div class="randevu-row">
                        <span class="randevu-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Tarih / Saat
                        </span>
                        <span class="randevu-val"><?= $tarih ?> — <?= $saat ?></span>
                    </div>

                    <div class="randevu-row">
                        <span class="randevu-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            Durum
                        </span>
                        <span class="randevu-val green">✓ Onaylandı</span>
                    </div>

                    <div class="randevu-row">
                        <span class="randevu-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                            Referans No
                        </span>
                        <span class="randevu-val ref"><?= $refNo ?></span>
                    </div>
                </div>

                <!-- BİLGİ NOTU -->
                <div class="info-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <p>Randevu bilgileriniz kayıtlı telefon numaranıza SMS ile iletilecektir. Herhangi bir sorun için <strong>182</strong> MHRS Çağrı Merkezi'ni arayabilirsiniz.</p>
                </div>

                <!-- BUTON -->
                <a href="https://mhrs.gov.tr" class="btn-main">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    MHRS Ana Sayfasına Dön
                </a>

            </div>
        </div>

    </div>
</div>

<!-- FOOTER -->
<div class="page-footer">
    <a href="#">T.C. Sağlık Bakanlığı</a> · Merkezi Hekim Randevu Sistemi © <?= date('Y') ?>
</div>

<script>
// Parçacık animasyonu
(function() {
    var colors = ['#22c55e','#16a34a','#4ade80','#1d4ed8','#60a5fa','#facc15','#f97316'];
    var count = 45;
    for (var i = 0; i < count; i++) {
        (function(i) {
            setTimeout(function() {
                var p = document.createElement('div');
                p.className = 'particle';
                p.style.left = (Math.random() * 100) + 'vw';
                p.style.background = colors[Math.floor(Math.random() * colors.length)];
                p.style.width  = (6 + Math.random() * 6) + 'px';
                p.style.height = (6 + Math.random() * 6) + 'px';
                p.style.borderRadius = Math.random() > .5 ? '50%' : '2px';
                var dur = 2.2 + Math.random() * 2;
                p.style.animationDuration = dur + 's';
                document.body.appendChild(p);
                setTimeout(function() { p.remove(); }, dur * 1000 + 100);
            }, i * 60);
        })(i);
    }
})();
</script>
</body>
</html>
