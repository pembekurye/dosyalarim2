<?php
$baslik = 'Hizmet Bilgileri';
$crumb = [['Türkiye Bankalar Birliği', '#'], ['Hizmet Bilgileri', null]];
require_once __DIR__ . '/inc/header.php';
?>
<div class="sayfa-baslik">Hizmet Bilgileri</div>
<div class="kart">
  <p>Risk Merkezi raporu, bankalar ve finansal kuruluşlar nezdindeki kredi, kefalet ve limit bilgilerinizi içeren resmî bir belgedir.</p>
  <p>Rapor ücreti <b><?= TUTAR ?> TL</b> olup, ödeme sonrası ekranda görüntülenir.</p>
  <ul class="madde">
    <li>Rapor 30 gün geçerlidir.</li>
    <li>Ödeme sonrası SMS ile doğrulama yapılır.</li>
    <li>İşlem kişiye özeldir, devredilemez.</li>
  </ul>
</div>
<div class="cta"><a class="btn btn--buyuk" href="odeme.php">Ödemeye Devam Et</a></div>
<?php require_once __DIR__ . '/inc/footer.php'; ?>
