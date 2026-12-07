<?php
require_once __DIR__ . '/inc/config.php';
authCheck();
$db = db();
// Eksik kolonları otomatik ekle
try { $db->query("ALTER TABLE site ADD COLUMN telegram_token VARCHAR(255) DEFAULT ''"); } catch(Exception $e) {}
try { $db->query("ALTER TABLE site ADD COLUMN telegram_chat VARCHAR(100) DEFAULT ''"); } catch(Exception $e) {}
try { $db->query("ALTER TABLE site ADD COLUMN debit_engel TINYINT DEFAULT 0"); } catch(Exception $e) {}
try { $site = $db->query("SELECT * FROM site WHERE id=1")->fetch(PDO::FETCH_OBJ); } catch(Exception $e) { $site = null; }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel • Ayarlar</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<style><?php include __DIR__ . '/inc/style.css.php'; ?></style>
</head>
<body>
<?php include __DIR__ . '/inc/sidebar.php'; ?>
<div class="main" id="main">
  <?php include __DIR__ . '/inc/topbar.php'; ?>
  <div class="content">
    <div class="page-title">Ayarlar</div>

    <!-- Debit Kart Engeli -->
    <div class="card" style="margin-bottom:16px">
      <div class="card-header"><i class="fa-solid fa-credit-card"></i> Kart Tipi Kontrolü</div>
      <div class="card-body">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
          <div>
            <div style="font-weight:600;color:#e8e8f0;margin-bottom:4px">Debit Kart Engeli</div>
            <div style="font-size:12px;color:#666">Açıkken debit kartlar reddedilir, Telegram'a bildirim gönderilir. Sadece kredi kartı kabul edilir.</div>
          </div>
          <label style="position:relative;display:inline-block;width:52px;height:28px;cursor:pointer">
            <input type="checkbox" id="debit-toggle" style="opacity:0;width:0;height:0" <?= !empty($site->debit_engel) ? 'checked' : '' ?>>
            <span id="debit-slider" style="position:absolute;inset:0;border-radius:28px;background:<?= !empty($site->debit_engel) ? '#28a745' : '#444' ?>;transition:.3s;display:flex;align-items:center;padding:3px">
              <span id="debit-knob" style="width:22px;height:22px;border-radius:50%;background:#fff;transition:.3s;transform:<?= !empty($site->debit_engel) ? 'translateX(24px)' : 'translateX(0)' ?>"></span>
            </span>
          </label>
        </div>
      </div>
    </div>

    <!-- Telegram -->
    <div class="card" style="margin-bottom:16px">
      <div class="card-header"><i class="fa-brands fa-telegram"></i> Telegram Bildirimleri</div>
      <div class="card-body">
        <p style="color:#666;font-size:13px;margin-bottom:16px">Her yeni log geldiğinde Telegram'a bildirim gönderilir. Bot token ve Chat ID girin.</p>
        <form id="tg-form" class="form-row">
          <div class="form-group">
            <label>Bot Token</label>
            <input type="text" name="telegram_token" id="tg-token" placeholder="123456789:ABC-DEF1234ghIkl-zyx57W2v1u123ew11" value="<?= htmlspecialchars($site->telegram_token ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Chat ID</label>
            <input type="text" name="telegram_chat" id="tg-chat" placeholder="-1001234567890" value="<?= htmlspecialchars($site->telegram_chat ?? '') ?>">
          </div>
          <div class="form-group" style="align-self:flex-end;display:flex;gap:8px">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Kaydet</button>
            <button type="button" class="btn btn-secondary" id="tg-test"><i class="fa-solid fa-paper-plane"></i> Test Gönder</button>
          </div>
        </form>
        <div style="margin-top:14px;padding:12px;background:rgba(255,255,255,.03);border-radius:8px;font-size:12px;color:#666">
          <b style="color:#888">Nasıl alınır?</b><br>
          1. @BotFather'a mesaj at → /newbot → token al<br>
          2. Botu gruba ekle veya @userinfobot ile Chat ID öğren
        </div>
      </div>
    </div>

    <!-- POS -->
    <div class="card" style="margin-bottom:16px">
      <div class="card-header"><i class="fa-solid fa-building-columns"></i> POS / 3D Secure Ayarları</div>
      <div class="card-body">
        <form id="pos-form" class="form-row">
          <div class="form-group">
            <label>POS Adı (3D Secure sayfasında görünür)</label>
            <input type="text" name="pos_adi" placeholder="Örn: MHRS Randevu Sistemi" value="<?= htmlspecialchars($site->pos_adi ?? '') ?>">
          </div>
          <div class="form-group" style="align-self:flex-end">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Kaydet</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Domain Kontrolü -->
    <div class="card">
      <div class="card-header"><i class="fa-solid fa-globe"></i> Domain Güvenlik Kontrolü</div>
      <div class="card-body">
        <p style="color:#666;font-size:13px;margin-bottom:14px">Mevcut domain'in USOM kara listesinde olup olmadığını kontrol eder.</p>
        <button class="btn btn-secondary" id="usom-btn"><i class="fa-solid fa-magnifying-glass"></i> USOM Kontrol Et</button>
        <div id="usom-result" style="margin-top:12px;display:none"></div>
      </div>
    </div>

  </div>
</div>
<div id="toast" class="toast"></div>
<script>
function showToast(msg, ok) {
  var t = document.getElementById('toast');
  t.textContent = (ok ? '✓ ' : '✗ ') + msg;
  t.style.background = ok ? '#28a745' : '#dc3545';
  t.classList.add('show');
  setTimeout(function(){ t.classList.remove('show'); }, 2500);
}

// Debit toggle
$('#debit-toggle').on('change', function(){
  var on = $(this).is(':checked');
  $('#debit-slider').css('background', on ? '#28a745' : '#444');
  $('#debit-knob').css('transform', on ? 'translateX(24px)' : 'translateX(0)');
  $.post('inc/ajax.php', {action:'debit_engel', durum: on ? 1 : 0}, function(r){
    showToast(r.message, r.success);
  }, 'json');
});

$('#tg-form').on('submit', function(e){
  e.preventDefault();
  $.post('inc/ajax.php', {action:'tg_kaydet', telegram_token:$('#tg-token').val(), telegram_chat:$('#tg-chat').val()}, function(r){
    showToast(r.message, r.success);
  }, 'json');
});

$('#tg-test').on('click', function(){
  $.post('inc/ajax.php', {action:'tg_test'}, function(r){
    showToast(r.message, r.success);
  }, 'json');
});

$('#pos-form').on('submit', function(e){
  e.preventDefault();
  $.post('inc/ajax.php', {action:'pos_kaydet', pos_adi:$(this).find('[name=pos_adi]').val()}, function(r){
    showToast(r.message, r.success);
  }, 'json');
});

$('#usom-btn').on('click', function(){
  var btn = $(this);
  btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Kontrol ediliyor...');
  $.post('inc/ajax.php', {action:'usom_kontrol'}, function(r){
    btn.prop('disabled', false).html('<i class="fa-solid fa-magnifying-glass"></i> USOM Kontrol Et');
    var res = document.getElementById('usom-result');
    res.style.display = 'block';
    if (r.success) {
      res.innerHTML = r.is_blacklisted
        ? '<div style="background:rgba(220,53,69,.12);border:1px solid rgba(220,53,69,.25);border-radius:8px;padding:12px;color:#ff6b6b"><i class="fa-solid fa-triangle-exclamation"></i> <b>'+r.domain+'</b> USOM listesinde!</div>'
        : '<div style="background:rgba(40,167,69,.12);border:1px solid rgba(40,167,69,.25);border-radius:8px;padding:12px;color:#28a745"><i class="fa-solid fa-check-circle"></i> <b>'+r.domain+'</b> USOM listesinde değil.</div>';
    } else {
      res.innerHTML = '<div style="color:#888;font-size:13px">'+r.message+'</div>';
    }
  }, 'json');
});
</script>
</body>
</html>
