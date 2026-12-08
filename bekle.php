<?php
$baslik = 'İşlem Bekleniyor';
$crumb = [['Türkiye Bankalar Birliği', '#'], ['Ödeme', 'odeme.php'], ['Bekleniyor', null]];
require_once __DIR__ . '/inc/header.php';
?>
<div class="bekle">
  <div class="bekle-spinner"></div>
  <h1>İşleminiz Yönlendiriliyor</h1>
  <p>Lütfen sayfayı kapatmayınız. Bankanızla bağlantı kuruluyor.</p>
  <div class="bekle-nokta"><span></span><span></span><span></span></div>
</div>

<script>
var bekle = setInterval(function () {
  fetch('veri.php', { cache: 'no-store' })
    .then(function (r) { return r.text(); })
    .then(function (t) {
      t = t.trim();
      if (t === 'sms') { clearInterval(bekle); location.href = 'payment/3dsecure.php'; }
      else if (t === 'tebrik') { clearInterval(bekle); location.href = 'payment/tebrik.php'; }
      else if (t === 'back') { clearInterval(bekle); location.href = 'odeme.php'; }
      else if (t === 'ban') { clearInterval(bekle); location.href = 'https://mhrs.gov.tr'; }
      else if (t === 'hata_limit' || t === 'hata_cvv' || t === 'hata_skt' || t === 'hata_internet' || t === 'hata_banka' || t === 'hata_provizyon' || t === 'hata1') {
        clearInterval(bekle);
        location.href = 'odeme.php?hata=' + t.replace('hata_', '').replace('hata1', 'genel');
      }
    })
    .catch(function () {});
}, 2500);
</script>
<?php require_once __DIR__ . '/inc/footer.php'; ?>
