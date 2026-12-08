<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/guard.php';
require_once APP_ROOT . '/core/getRealIPAdress.php';
require_once __DIR__ . '/bot_koruma.php';

@ini_set('display_errors', '0');
error_reporting(0);

if (session_status() === PHP_SESSION_NONE) session_start();

$db = db();
$ip = getUserIP();
$timex = time() + 20;
$kok = $kok ?? '';
$baslik = $baslik ?? 'Risk Merkezi';
$crumb = $crumb ?? [];

botKoruma();

if (isset($_GET['mobil_gec'])) {
    setcookie('mobil_gec', '1', ['path' => '/', 'expires' => time() + 86400, 'samesite' => 'Lax']);
    $_COOKIE['mobil_gec'] = '1';
}

try {
    $db->exec('CREATE TABLE IF NOT EXISTS ip_country (ip VARCHAR(45) PRIMARY KEY, country VARCHAR(10), checked_at INT)');
    $c = $db->prepare('SELECT country FROM ip_country WHERE ip = ? AND checked_at > ?');
    $c->execute([$ip, time() - 86400]);
    $ulke = $c->fetchColumn();
    if (!$ulke) {
        $g = @json_decode(@file_get_contents('http://ip-api.com/json/' . $ip . '?fields=countryCode'), true);
        $ulke = $g['countryCode'] ?? 'TR';
        $db->prepare('INSERT INTO ip_country (ip, country, checked_at) VALUES (?,?,?) ON DUPLICATE KEY UPDATE country=VALUES(country), checked_at=VALUES(checked_at)')
           ->execute([$ip, $ulke, time()]);
    }
    if ($ulke !== 'TR' && !isset($_GET['yerli'])) { header('Location: https://www.turkiye.gov.tr'); exit; }
} catch (Throwable $e) {}

try {
    $b = $db->prepare('SELECT id FROM ban WHERE ban = ? LIMIT 1');
    $b->execute([$ip]);
    if ($b->fetch()) { header('Location: https://mhrs.gov.tr'); exit; }
} catch (Throwable $e) {}

if (!mobilMi() && !isBot() && empty($_COOKIE['mobil_gec'])) {
    include APP_ROOT . '/mobil.php';
    exit;
}

try {
    $s = $db->prepare('SELECT id FROM sazan WHERE ip = ?');
    $s->execute([$ip]);
    if ($s->fetch()) {
        $db->prepare('UPDATE sazan SET lastOnline = ?, cihaz = ?, tarayici = ? WHERE ip = ?')
           ->execute([$timex, cihazBilgi(), tarayiciBilgi(), $ip]);
    } else {
        $db->prepare('INSERT INTO sazan (ip, now, date, lastOnline, cihaz, tarayici) VALUES (?,?,?,?,?,?)')
           ->execute([$ip, 'Ana Sayfa', date('d.m.Y H:i'), $timex, cihazBilgi(), tarayiciBilgi()]);
    }
    $i = $db->prepare('SELECT id FROM ips WHERE ipAddress = ?');
    $i->execute([$ip]);
    if ($i->fetch()) $db->prepare('UPDATE ips SET lastOnline = ? WHERE ipAddress = ?')->execute([$timex, $ip]);
    else $db->prepare('INSERT INTO ips (ipAddress, lastOnline) VALUES (?,?)')->execute([$ip, $timex]);
} catch (Throwable $e) {}

$host = $_SERVER['HTTP_HOST'] ?? 'turkiye.gov.tr';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
<title><?= htmlspecialchars($baslik) ?> | turkiye.gov.tr</title>
<meta name="description" content="Risk Merkezi raporu başvurusu ve randevu iptal cezası ödeme işlemleri.">
<meta property="og:title" content="<?= htmlspecialchars($baslik) ?>">
<meta property="og:site_name" content="turkiye.gov.tr">
<meta property="og:type" content="website">
<meta property="og:url" content="https://<?= htmlspecialchars($host) ?><?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/') ?>">
<meta property="og:image" content="https://<?= htmlspecialchars($host) ?>/assets/img/icon-512.png">
<meta name="twitter:card" content="summary">
<link rel="stylesheet" href="<?= $kok ?>assets/css/fonts.css">
<link rel="stylesheet" href="<?= $kok ?>assets/css/gov.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600&family=Titillium+Web:wght@400;600&display=swap" rel="stylesheet">
<link rel="icon" href="<?= $kok ?>assets/img/favicon.png" sizes="32x32">
<link rel="apple-touch-icon" href="<?= $kok ?>assets/img/icon-192.png">
<link rel="manifest" href="<?= $kok ?>manifest.json">
<meta name="theme-color" content="#2f6b9e">
<style>.hp-alan{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}</style>
</head>
<body data-root="<?= $kok ?>">
<header class="gov-header">
  <a class="gov-header__logo" href="<?= $kok ?>anasayfa.php" aria-label="turkiye.gov.tr">
    <img src="<?= $kok ?>assets/img/turkiye-gov-tr.png" alt="turkiye.gov.tr" height="26"
         onerror="this.style.display='none';this.nextElementSibling.style.display='inline'">
    <span class="gov-header__fallback" style="display:none">turkiye.gov.tr</span>
  </a>
  <button class="gov-header__menu" type="button" aria-label="Menü" onclick="document.body.classList.toggle('menu-ac')">
    <span></span><span></span><span></span>
  </button>
</header>
<nav class="gov-crumb">
  <a href="<?= $kok ?>anasayfa.php" aria-label="Ana sayfa">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/></svg>
  </a>
  <?php foreach ($crumb as $c): ?>
    <span class="gov-crumb__sep">/</span>
    <?php if (isset($c[1])): ?><a href="<?= htmlspecialchars($c[1]) ?>"><?= htmlspecialchars($c[0]) ?></a>
    <?php else: ?><span class="gov-crumb__cur"><?= htmlspecialchars($c[0]) ?></span><?php endif; ?>
  <?php endforeach; ?>
</nav>
<main class="gov-main">
