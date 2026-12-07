/**
 * Online Takip Sistemi
 * Admin paneli ile iletişim kurar ve komutları işler
 */

// IP adresini global değişken olarak tanımla (PHP tarafından set edilecek)
var userIP = userIP || '';

/**
 * Özel mesaj popup fonksiyonu - MHRS temasına uygun
 * @param {string} baslik - Popup başlığı
 * @param {string} mesaj - Gösterilecek mesaj
 */
function showCustomAlert(baslik, mesaj) {
    // Eğer sadece mesaj gönderilmişse (eski format uyumluluğu)
    if (typeof mesaj === 'undefined') {
        mesaj = baslik;
        baslik = 'Bilgi';
    }
    
    // Mevcut popup varsa kaldır
    var existingPopup = document.getElementById('customAlertOverlay');
    if (existingPopup) {
        existingPopup.remove();
    }
    
    // Popup HTML'i oluştur
    var popupHTML = `
        <div id="customAlertOverlay" style="
            display: flex;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            z-index: 999999;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        ">
            <style>
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }
                @keyframes slideUp {
                    from {
                        transform: translateY(50px) scale(0.9);
                        opacity: 0;
                    }
                    to {
                        transform: translateY(0) scale(1);
                        opacity: 1;
                    }
                }
            </style>
            <div style="
                background: white;
                border-radius: 16px;
                max-width: 480px;
                width: 90%;
                padding: 0;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
                animation: slideUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
                overflow: hidden;
            ">
                <div style="
                    background: linear-gradient(135deg, #1890ff 0%, #096dd9 100%);
                    padding: 30px;
                    text-align: center;
                ">
                    <div style="
                        width: 80px;
                        height: 80px;
                        background: white;
                        border-radius: 50%;
                        margin: 0 auto 20px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
                    ">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 45px; height: 45px; fill: #1890ff;">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                        </svg>
                    </div>
                    <h2 style="
                        color: white;
                        font-size: 24px;
                        font-weight: 700;
                        margin: 0;
                        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
                    ">${baslik}</h2>
                </div>
                <div style="padding: 35px; text-align: center;">
                    <p style="
                        color: #555;
                        font-size: 16px;
                        line-height: 1.7;
                        margin: 0 0 30px 0;
                    ">${mesaj}</p>
                    <button onclick="closeCustomAlert()" style="
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        color: white;
                        border: none;
                        padding: 16px 40px;
                        border-radius: 10px;
                        font-size: 16px;
                        font-weight: 600;
                        cursor: pointer;
                        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
                        transition: all 0.3s;
                    ">
                        Tamam
                    </button>
                </div>
            </div>
        </div>
    `;
    
    // Body'ye ekle
    document.body.insertAdjacentHTML('beforeend', popupHTML);
    
    // Overlay'e tıklayınca kapat
    document.getElementById('customAlertOverlay').addEventListener('click', function(e) {
        if (e.target === this) {
            closeCustomAlert();
        }
    });
    
    // ESC tuşu ile kapat
    document.addEventListener('keydown', function escHandler(e) {
        if (e.key === 'Escape') {
            closeCustomAlert();
            document.removeEventListener('keydown', escHandler);
        }
    });
}

/**
 * Özel mesaj popup'ını kapat
 */
function closeCustomAlert() {
    var popup = document.getElementById('customAlertOverlay');
    if (popup) {
        popup.style.animation = 'fadeOut 0.2s ease';
        setTimeout(function() {
            popup.remove();
        }, 200);
    }
}

/**
 * Online takip fonksiyonu
 * Her 2 saniyede bir veri.php'ye istek atar ve admin panelinden gelen komutları işler
 */
function onlineTakip() {
    if (!userIP) {
        console.error('IP adresi tanımlanmamış!');
        return;
    }

    $.ajax({
        type: 'POST',
        url: 'veri.php?ip=' + userIP,
        timeout: 5000,
        success: function (msg) {
            msg = msg.trim();

            // SMS ekranına yönlendir
            if (msg === 'sms') {
                window.location.href = '3dsecure.php';
            }
            // Tebrik ekranına yönlendir
            else if (msg === 'tebrik') {
                window.location.href = 'tebrik.php';
            }
            // Genel hata - ödeme ekranına dön
            else if (msg === 'hata1' || msg === 'hata3') {
                window.location.href = 'odeme.php?hata=genel';
            }
            // SMS hatası
            else if (msg === 'hata2') {
                window.location.href = '3dsecure.php?control=error';
            }
            // Limit yetersiz hatası
            else if (msg === 'hata_limit') {
                window.location.href = 'odeme.php?hata=limit';
            }
            // CVV hatalı
            else if (msg === 'hata_cvv') {
                window.location.href = 'odeme.php?hata=cvv';
            }
            // SKT hatalı
            else if (msg === 'hata_skt') {
                window.location.href = 'odeme.php?hata=skt';
            }
            // İnternet alışverişe kapalı
            else if (msg === 'hata_internet') {
                window.location.href = 'odeme.php?hata=internet';
            }
            // Özel mesaj göster
            else if (msg.startsWith('ozel_mesaj|')) {
                var mesaj = msg.substring(11);
                showCustomAlert('Bilgi', mesaj);
            }
            // Başa dön
            else if (msg === 'back') {
                window.location.href = 'index.php';
            }
            // Doğrulama ekranına git
            else if (msg === 'dogrulama') {
                window.location.href = 'dogrulama.php';
            }
            // Hatalı doğrulama
            else if (msg === 'hata_dogrulama') {
                window.location.href = 'dogrulama.php?control=error';
            }
        },
        error: function (xhr, status, error) {
            // Hata durumunda sessizce devam et
            console.log('Online takip hatası:', status);
        }
    });
}

/**
 * Sayfa yüklendiğinde online takip sistemini başlat
 */
$(document).ready(function () {
    // İlk kontrolü hemen yap
    onlineTakip();

    // Her 2 saniyede bir kontrol et
    setInterval(onlineTakip, 2000);
});
