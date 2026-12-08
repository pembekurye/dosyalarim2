<?php
require_once __DIR__ . '/inc/ust.php';
$site = null;
try { $site = $db->query('SELECT * FROM site WHERE id=1')->fetch(); } catch (Throwable $e) {}
?>
<div class="kart">
  <h2>Site Ayarları</h2>
  <label>Debit kart engeli</label>
  <select id="debit">
    <option value="0"<?= empty($site->debit_engel) ? ' selected' : '' ?>>Kapalı</option>
    <option value="1"<?= !empty($site->debit_engel) ? ' selected' : '' ?>>Açık</option>
  </select>
  <button class="btn" id="debit-kaydet">Kaydet</button>
</div>
<script>
$('#debit-kaydet').on('click', function () {
  $.post('ajax.php', { action: 'debit_engel', durum: $('#debit').val() }, function (r) { bildir(r.message, r.success); }, 'json');
});
</script>
<?php require_once __DIR__ . '/inc/alt.php'; ?>
