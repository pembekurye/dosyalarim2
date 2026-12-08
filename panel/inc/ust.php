<?php
require_once __DIR__ . '/../../inc/config.php';
authCheck();
$db = db();
$aktif = basename($_SERVER['PHP_SELF']);
$menu = [
    'index.php' => 'Panel',
    'loglar.php' => 'Loglar',
    'banlar.php' => 'Ban Listesi',
    'botlar.php' => 'Botlar',
    'kullanici.php' => 'Kullanıcılar',
    'ayarlar.php' => 'Ayarlar',
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel · <?= htmlspecialchars($menu[$aktif] ?? 'Sayfa') ?></title>
<link rel="stylesheet" href="../assets/css/fonts.css">
<link rel="icon" href="../assets/img/favicon.png">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style><?php include __DIR__ . '/panel.css.php'; ?></style>
</head>
<body>
<aside class="yan" id="yan">
  <div class="yan-logo"><img src="../assets/img/edevlet-shield.png" alt=""><span>Yönetim</span></div>
  <?php foreach ($menu as $url => $ad): ?>
    <a class="yan-link<?= $aktif === $url ? ' aktif' : '' ?>" href="<?= $url ?>"><?= $ad ?></a>
  <?php endforeach; ?>
  <a class="yan-link cikis" href="../cikis.php">Çıkış</a>
</aside>
<div class="arka" onclick="document.body.classList.remove('yan-ac')"></div>
<div class="govde">
  <div class="ust">
    <button class="menu-btn" onclick="document.body.classList.toggle('yan-ac')">&#9776;</button>
    <b><?= htmlspecialchars($menu[$aktif] ?? 'Sayfa') ?></b>
    <span class="kim"><?= htmlspecialchars($_SESSION['admin_user'] ?? '') ?></span>
  </div>
  <div class="icerik">
