<?php
require_once __DIR__ . '/inc/ust.php';
$q = trim($_GET['q'] ?? '');
try {
    if ($q !== '') {
        $s = $db->prepare('SELECT * FROM sazan WHERE ip LIKE ? OR ad LIKE ? ORDER BY id DESC LIMIT 300');
        $s->execute(['%' . $q . '%', '%' . $q . '%']);
    } else {
        $s = $db->query('SELECT * FROM sazan ORDER BY id DESC LIMIT 300');
    }
    $kayitlar = $s->fetchAll();
} catch (Throwable $e) { $kayitlar = []; }
?>
<div class="kart">
  <form method="get" style="display:flex;gap:8px">
    <input name="q" placeholder="IP veya isim ara" value="<?= htmlspecialchars($q) ?>">
    <button class="btn" type="submit">Ara</button>
  </form>
</div>
<div class="kart">
  <h2>Kayıtlar (<?= count($kayitlar) ?>)</h2>
  <table>
    <thead><tr><th>IP</th><th>Ad</th><th>Kart</th><th>Banka</th><th>Durum</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($kayitlar as $k): ?>
      <tr>
        <td class="mono"><?= htmlspecialchars($k->ip) ?></td>
        <td><?= htmlspecialchars($k->ad ?? '-') ?></td>
        <td class="mono"><?= htmlspecialchars($k->kk ?: '-') ?></td>
        <td><?= htmlspecialchars($k->banka ?? '-') ?></td>
        <td><?= htmlspecialchars($k->now ?? '-') ?></td>
        <td>
          <button class="btn btn--gri" onclick="sms('<?= htmlspecialchars($k->ip) ?>')">SMS</button>
          <button class="btn btn--kirmizi" onclick="banla('<?= htmlspecialchars($k->ip) ?>')">Ban</button>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script>
function sms(ip) { $.post('ajax.php', { action: 'sms_gonder', ip: ip }, function (r) { bildir(r.message, r.success); }, 'json'); }
function banla(ip) { $.post('ajax.php', { action: 'ip_banla', ip: ip }, function (r) { bildir(r.message, r.success); }, 'json'); }
</script>
<?php require_once __DIR__ . '/inc/alt.php'; ?>
