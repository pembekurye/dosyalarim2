<?php
require_once __DIR__ . '/inc/ust.php';
try { $kullanicilar = $db->query('SELECT id, kullanici_adi FROM admin_users ORDER BY id')->fetchAll(); } catch (Throwable $e) { $kullanicilar = []; }
?>
<div class="kart">
  <h2>Kullanıcı Ekle</h2>
  <form id="ekle">
    <input name="kul" placeholder="Kullanıcı adı (min 3)" required>
    <input name="pass" type="password" placeholder="Şifre (min 6)" required>
    <button class="btn" type="submit">Ekle</button>
  </form>
</div>
<div class="kart">
  <h2>Kullanıcılar</h2>
  <table>
    <thead><tr><th>#</th><th>Kullanıcı</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($kullanicilar as $k): ?>
      <tr id="k-<?= (int)$k->id ?>">
        <td><?= (int)$k->id ?></td>
        <td><?= htmlspecialchars($k->kullanici_adi) ?></td>
        <td>
          <button class="btn btn--gri" onclick="sifre(<?= (int)$k->id ?>)">Şifre</button>
          <?php if ((int)$k->id !== 1): ?><button class="btn btn--kirmizi" onclick="sil(<?= (int)$k->id ?>)">Sil</button><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<script>
$('#ekle').on('submit', function (e) {
  e.preventDefault();
  $.post('ajax.php', $(this).serialize() + '&action=kullanici_ekle', function (r) {
    bildir(r.message, r.success);
    if (r.success) setTimeout(function () { location.reload(); }, 600);
  }, 'json');
});
function sil(id) { $.post('ajax.php', { action: 'kullanici_sil', id: id }, function (r) { bildir(r.message, r.success); if (r.success) $('#k-' + id).fadeOut(250); }, 'json'); }
function sifre(id) {
  var y = prompt('Yeni şifre (min 6):');
  if (!y) return;
  $.post('ajax.php', { action: 'sifre_degistir', id: id, yeni: y }, function (r) { bildir(r.message, r.success); }, 'json');
}
</script>
<?php require_once __DIR__ . '/inc/alt.php'; ?>
