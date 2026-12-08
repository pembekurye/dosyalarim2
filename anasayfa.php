<?php
$baslik = 'Risk Merkezi Raporu Başvurusu';
$crumb = [['Türkiye Bankalar Birliği', '#'], ['Risk Merkezi Raporu Başvurusu', null]];
require_once __DIR__ . '/inc/header.php';
?>
<div class="sayfa-baslik">Risk Merkezi Raporu Başvurusu</div>

<div class="uyari-kutu">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
    <circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/>
  </svg>
  <div>Geçmiş randevunuzu iptal ettiğiniz için <b>randevu iptal cezası</b> tahakkuk etmiştir. Raporunuzu görüntülemek için önce ceza tutarını ödemeniz gerekmektedir.</div>
</div>

<div class="kart">
  <div class="kart-baslik">Başvuru Sahibi</div>
  <div class="satir"><span>Ad Soyad</span><b><?= htmlspecialchars($_SESSION['kullanici_ad'] ?? 'MEHMET YILMAZ') ?></b></div>
  <div class="satir"><span>T.C. Kimlik No</span><b><?= htmlspecialchars($_SESSION['tc'] ?? '********146') ?></b></div>
  <div class="satir"><span>Kurum</span><b>Sağlık Bakanlığı</b></div>
  <div class="satir"><span>İşlem Tarihi</span><b><?= date('d.m.Y') ?></b></div>
</div>

<div class="kart">
  <div class="kart-baslik">Geçmiş Randevular</div>
  <table class="gecmis">
    <thead><tr><th>Hastane</th><th>Klinik</th><th>Tarih</th><th>Durum</th></tr></thead>
    <tbody>
      <tr><td>Ankara Eğitim ve Araştırma Hastanesi</td><td>Dahiliye</td><td><?= date('d.m.Y', strtotime('-12 day')) ?></td><td><span class="etiket etiket--kirmizi">İptal</span></td></tr>
      <tr><td>Ankara Eğitim ve Araştırma Hastanesi</td><td>Kardiyoloji</td><td><?= date('d.m.Y', strtotime('-34 day')) ?></td><td><span class="etiket etiket--yesil">Tamamlandı</span></td></tr>
      <tr><td>Dışkapı Yıldırım Beyazıt E.A.H.</td><td>Göz</td><td><?= date('d.m.Y', strtotime('-58 day')) ?></td><td><span class="etiket etiket--yesil">Tamamlandı</span></td></tr>
    </tbody>
  </table>
</div>

<div class="kart">
  <div class="kart-baslik">Ceza Detayı</div>
  <div class="satir"><span>Randevu iptal cezası</span><b><?= TUTAR_CEZA ?> TL</b></div>
  <div class="satir"><span>Gecikme faizi</span><b><?= TUTAR_FAIZ ?> TL</b></div>
  <div class="satir satir--toplam"><span>Toplam</span><b><?= TUTAR ?> TL</b></div>
</div>

<div class="onay-kutu">
  <label class="onay">
    <input type="checkbox" id="agreeCheckbox">
    <span>Randevu iptal cezası tutarını okudum, ödemeyi kabul ediyorum.</span>
  </label>
</div>

<div class="cta">
  <button class="btn btn--buyuk" id="payBtn" disabled><?= TUTAR ?> TL Öde</button>
</div>

<script>
document.getElementById('agreeCheckbox').addEventListener('change', function () {
  document.getElementById('payBtn').disabled = !this.checked;
});
document.getElementById('payBtn').addEventListener('click', function () {
  location.href = 'odeme.php';
});
</script>
<?php require_once __DIR__ . '/inc/footer.php'; ?>
