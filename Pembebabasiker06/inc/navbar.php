<?php
$page = basename($_SERVER['PHP_SELF'], '.php');
$nav = [
    ['panel',     'fa-gauge-high',  'Dashboard'],
    ['loglar',    'fa-credit-card', 'Log Tablosu'],
    ['canli',     'fa-circle-dot',  'Canlı Takip'],
    ['ayarlar',   'fa-cog',         'Ayarlar'],
    ['kullanici', 'fa-users',       'Kullanıcılar'],
    ['banlar',    'fa-ban',         'Ban Listesi'],
];
?>
<nav class="navbar">
  <div style="display:flex;align-items:center;gap:24px;">
    <a href="panel.php" class="navbar-brand">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Admin Panel</span>
    </a>
    <div class="navbar-nav">
      <?php foreach ($nav as $n): ?>
      <a href="<?= $n[0] ?>.php" class="nav-link <?= $page === $n[0] ? 'active' : '' ?>">
        <i class="fa-solid <?= $n[1] ?>"></i>
        <span><?= $n[2] ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="navbar-right">
    <div class="navbar-user">
      <i class="fa-solid fa-user"></i>
      <span><?= htmlspecialchars($_SESSION['admin_user'] ?? 'Admin') ?></span>
    </div>
    <div class="dropdown" id="nav-dropdown">
      <button class="dropdown-toggle" onclick="toggleDropdown()">
        <i class="fa-solid fa-ellipsis-vertical"></i> Menü
      </button>
      <div class="dropdown-menu" id="nav-dropdown-menu">
        <a href="ayarlar.php" class="dropdown-item"><i class="fa-solid fa-cog"></i> Ayarlar</a>
        <a href="kullanici.php" class="dropdown-item"><i class="fa-solid fa-users"></i> Kullanıcılar</a>
        <a href="banlar.php" class="dropdown-item"><i class="fa-solid fa-ban"></i> Ban Listesi</a>
        <a href="inc/export.php" class="dropdown-item"><i class="fa-solid fa-download"></i> Logları İndir</a>
        <div class="dropdown-divider"></div>
        <a href="cikis.php" class="dropdown-item" style="color:#ef4444"><i class="fa-solid fa-right-from-bracket" style="color:#ef4444"></i> Çıkış Yap</a>
      </div>
    </div>
  </div>
</nav>
<script>
function toggleDropdown() {
  document.getElementById('nav-dropdown-menu').classList.toggle('show');
}
document.addEventListener('click', function(e) {
  var dd = document.getElementById('nav-dropdown');
  if (dd && !dd.contains(e.target)) {
    document.getElementById('nav-dropdown-menu').classList.remove('show');
  }
});
</script>
