<?php
require_once __DIR__ . '/inc/config.php';
authCheck();
$db = db();
try {
    $now = time();
    $ips = $db->query("
        SELECT i.ipAddress, i.lastOnline,
               s.now as sayfa, s.ad as kullanici
        FROM ips i
        LEFT JOIN sazan s ON i.ipAddress = s.ip
        WHERE i.lastOnline > $now
        ORDER BY i.lastOnline DESC
    ")->fetchAll(PDO::FETCH_OBJ);
} catch(Exception $e) { $ips = []; }
$onlineCount = count($ips);

$pageStyles = [
    'Ana Sayfa'              => ['#64748b', 'fa-house'],
    'Ödeme Ekranı'           => ['#f97316', 'fa-credit-card'],
    'Kart Girişi'            => ['#8b5cf6', 'fa-credit-card'],
    'Kart Bilgileri Girildi' => ['#8b5cf6', 'fa-credit-card'],
    'Bekliyor'               => ['#06b6d4', 'fa-clock'],
    'SMS Ekranı'             => ['#3b82f6', 'fa-message'],
    'SMS Onay Bekleniyor'    => ['#0ea5e9', 'fa-hourglass-half'],
    'Doğrulama'              => ['#0ea5e9', 'fa-shield-halved'],
    'Tebrik'                 => ['#22c55e', 'fa-party-horn'],
    '3D Secure'              => ['#eab308', 'fa-lock'],
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel • Canlı Takip</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<style><?php include __DIR__ . '/inc/style.css.php'; ?></style>
<style>
@keyframes pulse-green {
  0%,100% { box-shadow: 0 0 0 0 rgba(40,167,69,.6); }
  50%      { box-shadow: 0 0 0 6px rgba(40,167,69,0); }
}
.live-dot {
  display:inline-block;width:10px;height:10px;border-radius:50%;
  background:#28a745;animation:pulse-green 1.2s infinite;
  margin-right:6px;vertical-align:middle;
}

/* Online Badge */
@keyframes badge-glow {
  0%,100% { box-shadow: 0 0 8px 1px rgba(34,197,94,.35), inset 0 0 8px rgba(34,197,94,.08); }
  50%      { box-shadow: 0 0 18px 4px rgba(34,197,94,.55), inset 0 0 14px rgba(34,197,94,.15); }
}
@keyframes dot-ping {
  0%   { transform:scale(1);   opacity:1; }
  70%  { transform:scale(2.2); opacity:0; }
  100% { transform:scale(2.2); opacity:0; }
}
.online-badge {
  position:relative;
  display:inline-flex;align-items:center;gap:6px;
  padding:5px 14px 5px 10px;
  border-radius:999px;
  background:linear-gradient(135deg,rgba(20,40,25,.85) 0%,rgba(10,28,18,.9) 100%);
  border:1px solid rgba(34,197,94,.35);
  color:#4ade80;
  font-size:11px;font-weight:700;letter-spacing:.4px;
  animation:badge-glow 2.4s ease-in-out infinite;
  cursor:default;user-select:none;
}
.online-badge-dot {
  position:relative;
  width:7px;height:7px;border-radius:50%;
  background:#22c55e;
  flex-shrink:0;
}
.online-badge-dot::before {
  content:'';
  position:absolute;inset:0;
  border-radius:50%;
  background:#22c55e;
  animation:dot-ping 1.6s cubic-bezier(0,0,.2,1) infinite;
}
.page-badge {
  display:inline-block;padding:4px 12px;border-radius:20px;
  font-size:12px;font-weight:700;letter-spacing:.3px;
}
.canli-row:hover { background: rgba(108,95,252,.06) !important; }
.ip-text { font-family:monospace;font-size:13px;font-weight:700;color:#e8e8f0; }
.user-text { font-size:12px;color:#888;margin-top:2px; }
.time-text { font-size:12px;color:#28a745;font-weight:600; }
.empty-state { text-align:center;padding:60px 20px; }
.empty-state i { font-size:40px;color:#2a2a3e;margin-bottom:16px;display:block; }
.empty-state p { color:#444;font-size:14px; }
</style>
</head>
<body>
<?php include __DIR__ . '/inc/sidebar.php'; ?>
<div class="main" id="main">
  <?php include __DIR__ . '/inc/topbar.php'; ?>
  <div class="content">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:10px;">
      <div class="page-title" style="margin:0">Canlı Takip</div>
      <div style="display:flex;align-items:center;gap:12px;">
        <span class="online-badge">
          <span class="online-badge-dot"></span>
          <span id="online-count"><?= $onlineCount ?></span>&nbsp;Online
        </span>
        <span style="font-size:11px;color:#444;">Her 1 sn yenilenir</span>
      </div>
    </div>

    <div class="card">
      <div class="card-body" style="padding:0">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th style="width:30px"></th>
                <th>IP / Kullanıcı</th>
                <th>Sayfa</th>
                <th>Son Aktivite</th>
              </tr>
            </thead>
            <tbody id="canli-tbody">
              <?php if (empty($ips)): ?>
              <tr><td colspan="4">
                <div class="empty-state">
                  <i class="fa-solid fa-satellite-dish"></i>
                  <p>Şu an online kullanıcı yok</p>
                </div>
              </td></tr>
              <?php else: foreach ($ips as $r):
                $diff = max(0, $now - ($r->lastOnline - 20));
                $sure = $diff < 60 ? $diff.'sn' : floor($diff/60).'dk';
                $sayfa = $r->sayfa ?? '';
                $style = ['#64748b', 'fa-circle-question'];
                $sayfaNorm = str_replace(
                    ['Ö','Ü','Ş','İ','Ğ','Ç','ö','ü','ş','ı','ğ','ç'],
                    ['o','u','s','i','g','c','o','u','s','i','g','c'],
                    strtolower($sayfa)
                );
                $styleMap = [
                    'ana'      => ['#64748b', 'fa-house'],
                    'odeme'    => ['#f97316', 'fa-credit-card'],
                    'kart'     => ['#8b5cf6', 'fa-credit-card'],
                    'bekl'     => ['#06b6d4', 'fa-clock'],
                    'sms onay' => ['#0ea5e9', 'fa-hourglass-half'],
                    'sms'      => ['#3b82f6', 'fa-message'],
                    'dogrul'   => ['#0ea5e9', 'fa-shield-halved'],
                    'tebrik'   => ['#22c55e', 'fa-party-horn'],
                    '3d'       => ['#eab308', 'fa-lock'],
                ];
                foreach ($styleMap as $key => $val) {
                    if (strpos($sayfaNorm, $key) !== false) {
                        $style = $val;
                        break;
                    }
                }
                if (empty($sayfa)) $sayfa = 'Ana Sayfa';
              ?>
              <tr class="canli-row">
                <td style="text-align:center">
                  <span class="live-dot" style="width:8px;height:8px"></span>
                </td>
                <td>
                  <div class="ip-text"><?= htmlspecialchars($r->ipAddress) ?></div>
                  <?php if (!empty($r->kullanici)): ?>
                  <div class="user-text"><i class="fa-solid fa-user" style="font-size:10px;margin-right:3px"></i><?= htmlspecialchars($r->kullanici) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="page-badge" style="background:<?= $style[0] ?>22;color:<?= $style[0] ?>;border:1px solid <?= $style[0] ?>44;">
                    <i class="fa-solid <?= $style[1] ?>" style="margin-right:5px;font-size:11px"></i><?= htmlspecialchars($sayfa) ?>
                  </span>
                </td>
                <td class="time-text"><?= $sure ?> önce</td>
              </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
<div id="toast" class="toast"></div>
<script>
setInterval(function(){
  $.get(window.location.href, function(html){
    var $h = $(html);
    $('#canli-tbody').html($h.find('#canli-tbody').html());
    $('#online-count').text($h.find('#online-count').text());
  });
}, 1000);
</script>
</body>
</html>
