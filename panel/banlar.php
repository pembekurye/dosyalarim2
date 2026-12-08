<?php
require_once __DIR__ . '/inc/ust.php';
try { $banlar = $db->query('SELECT * FROM ban ORDER BY id DESC')->fetchAll(); } catch (Throwable $e) { $banlar = []; }
?>
<div class="kart">
  <h2>IP Banla</h2>
  <form id="ban-form" style="display:flex;gap:8px">
    <input name="ip" placeholder="1.2.3.4" required>
    <button class="btn btn--kirmizi" type="submit">Banla</button>
  </form>
</div>
<div class="kart">
  <h2>Banlı IP (<?= count($banlar) ?>)</h2>
  <table>
    <thead><tr><th>IP</th><th>Ülke</th><th>Tarih</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($banlar as $b): ?>
      <tr id="r-<?= (int)$b->id ?>">
        <td class="mono"><?= htmlspecialchars($b->ban) ?></td>
        <td><?= htmlspecialchars($b->ulke ?? '-') ?></td>
        <td><?= htmlspecialchars($b->date ?? '-') ?></td>
        <td><button class="btn btn--gri" onclick="kaldir('<?= htmlspecialchars($b->ban) ?>',<?= (int)$b->id ?>)">Kaldır</button></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script>
$('#ban-form').on('submit', function (e) {
  e.preventDefault();
  $.post('ajax.php', $(this).serialize() + '&action=ip_banla', function (r) {
    bildir(r.message, r.success);
    if (r.success) setTimeout(function () { location.reload(); }, 600);
  }, 'json');
});
function kaldir(ip, id) {
  $.post('ajax.php', { action: 'ban_kaldir', ip: ip }, function (r) {
    bildir(r.message, r.success);
    if (r.success) $('#r-' + id).fadeOut(250);
  }, 'json');
}
</script>
<?php require_once __DIR__ . '/inc/alt.php'; ?>
