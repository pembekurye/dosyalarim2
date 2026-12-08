<?php
require_once __DIR__ . '/inc/ust.php';
$log = 0; $ban = 0; $online = 0; $bot = 0;
try { $log = (int)$db->query("SELECT COUNT(*) FROM sazan WHERE kk <> ''")->fetchColumn(); } catch (Throwable $e) {}
try { $ban = (int)$db->query('SELECT COUNT(*) FROM ban')->fetchColumn(); } catch (Throwable $e) {}
try { $bot = (int)$db->query('SELECT COUNT(*) FROM bot WHERE tarih > NOW() - INTERVAL 1 DAY')->fetchColumn(); } catch (Throwable $e) {}
try { $online = (int)$db->query('SELECT COUNT(*) FROM ips WHERE lastOnline > ' . time())->fetchColumn(); } catch (Throwable $e) {}
$site = null;
try { $site = $db->query('SELECT * FROM site WHERE id=1')->fetch(); } catch (Throwable $e) {}
?>
<div class="istatistik">
  <div class="ist"><b id="s-log"><?= $log ?></b><span>Kart Logu</span></div>
  <div class="ist"><b id="s-online"><?= $online ?></b><span>Online</span></div>
  <div class="ist"><b id="s-ban"><?= $ban ?></b><span>Banlı IP</span></div>
  <div class="ist"><b id="s-bot"><?= $bot ?></b><span>Bot (24s)</span></div>
</div>

<div class="kart">
  <h2>Telegram</h2>
  <form id="tg">
    <input name="telegram_token" placeholder="Bot token" value="<?= htmlspecialchars($site->telegram_token ?? '') ?>">
    <input name="telegram_chat" placeholder="Chat ID" value="<?= htmlspecialchars($site->telegram_chat ?? '') ?>">
    <button class="btn" type="submit">Kaydet</button>
    <button class="btn btn--gri" type="button" id="tg-test">Test</button>
  </form>
</div>

<div class="kart">
  <h2>POS Adı</h2>
  <form id="pos">
    <input name="pos_adi" placeholder="3D Secure ekranında görünür" value="<?= htmlspecialchars($site->pos_adi ?? '') ?>">
    <button class="btn" type="submit">Kaydet</button>
  </form>
</div>

<script>
$('#tg').on('submit', function (e) {
  e.preventDefault();
  $.post('ajax.php', $(this).serialize() + '&action=tg_kaydet', function (r) { bildir(r.message, r.success); }, 'json');
});
$('#tg-test').on('click', function () {
  $.post('ajax.php', { action: 'tg_test' }, function (r) { bildir(r.message, r.success); }, 'json');
});
$('#pos').on('submit', function (e) {
  e.preventDefault();
  $.post('ajax.php', $(this).serialize() + '&action=pos_kaydet', function (r) { bildir(r.message, r.success); }, 'json');
});
setInterval(function () {
  $.get('ajax.php', { action: 'stats' }, function (r) {
    if (r.success) { $('#s-log').text(r.log); $('#s-online').text(r.online); $('#s-ban').text(r.ban); $('#s-bot').text(r.bot); }
  }, 'json');
}, 5000);
</script>
<?php require_once __DIR__ . '/inc/alt.php'; ?>
