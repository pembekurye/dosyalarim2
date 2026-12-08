<?php
require_once __DIR__ . '/inc/ust.php';
try { $botlar = $db->query('SELECT * FROM bot ORDER BY id DESC LIMIT 200')->fetchAll(); } catch (Throwable $e) { $botlar = []; }
$mod = 0;
try { $mod = (int)$db->query('SELECT bot_koruma FROM site WHERE id=1')->fetchColumn(); } catch (Throwable $e) {}
?>
<div class="kart">
  <h2>Koruma Modu</h2>
  <select id="mod">
    <option value="0"<?= $mod === 0 ? ' selected' : '' ?>>Kapalı</option>
    <option value="1"<?= $mod === 1 ? ' selected' : '' ?>>Sadece logla</option>
    <option value="2"<?= $mod === 2 ? ' selected' : '' ?>>Engelle (403)</option>
    <option value="3"<?= $mod === 3 ? ' selected' : '' ?>>JS challenge</option>
  </select>
  <button class="btn btn--gri" id="mod-kaydet">Kaydet</button>
  <button class="btn btn--kirmizi" id="temizle" style="margin-left:8px">Logları Temizle</button>
</div>
<div class="kart">
  <h2>Son 200 Bot (<?= count($botlar) ?>)</h2>
  <table>
    <thead><tr><th>IP</th><th>Sebep</th><th>UA</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($botlar as $b): ?>
      <tr>
        <td class="mono"><?= htmlspecialchars($b->ip) ?></td>
        <td><?= htmlspecialchars($b->sebep) ?></td>
        <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($b->ua) ?></td>
        <td><button class="btn btn--kirmizi" onclick="banla('<?= htmlspecialchars($b->ip) ?>')">Ban</button></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script>
$('#mod-kaydet').on('click', function () {
  $.post('ajax.php', { action: 'bot_mod', mod: $('#mod').val() }, function (r) { bildir(r.message, r.success); }, 'json');
});
$('#temizle').on('click', function () {
  $.post('ajax.php', { action: 'bot_temizle' }, function (r) { bildir(r.message, r.success); if (r.success) setTimeout(function () { location.reload(); }, 500); }, 'json');
});
function banla(ip) { $.post('ajax.php', { action: 'ip_banla', ip: ip }, function (r) { bildir(r.message, r.success); }, 'json'); }
</script>
<?php require_once __DIR__ . '/inc/alt.php'; ?>
