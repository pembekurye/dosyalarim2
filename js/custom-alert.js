/**
 * Özel Alert Popup Sistemi
 * Admin panelinden gönderilen özel mesajları gösterir
 */

// CSS'i ekle
if (!document.getElementById('custom-alert-css')) {
    var style = document.createElement('style');
    style.id = 'custom-alert-css';
    style.innerHTML = `
        .custom-alert-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            animation: fadeIn 0.3s ease;
        }
        
        .custom-alert-box {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            max-width: 90%;
            width: 420px;
            overflow: hidden;
            animation: slideUp 0.3s ease;
        }
        
        .custom-alert-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            text-align: center;
        }
        
        .custom-alert-title {
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            letter-spacing: 1px;
        }
        
        .custom-alert-body {
            padding: 30px 24px;
            text-align: center;
        }
        
        .custom-alert-message {
            color: #333;
            font-size: 16px;
            line-height: 1.8;
            margin: 0;
            word-wrap: break-word;
            text-align: center;
        }
        
        .custom-alert-footer {
            display: flex;
            justify-content: center;
            padding: 0 24px 30px 24px;
        }
        
        .custom-alert-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .custom-alert-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.5);
        }
        
        .custom-alert-button:active {
            transform: translateY(0);
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        @media (max-width: 480px) {
            .custom-alert-box {
                max-width: 95%;
                margin: 20px;
            }
            
            .custom-alert-header {
                padding: 16px;
            }
            
            .custom-alert-body {
                padding: 20px;
            }
            
            .custom-alert-footer {
                padding: 0 20px 20px 20px;
            }
        }
    `;
    document.head.appendChild(style);
}

// Özel Alert Fonksiyonu
function showCustomAlert(message) {
    // Varolan alertleri kaldır
    var existingAlerts = document.querySelectorAll('.custom-alert-overlay');
    existingAlerts.forEach(function(alert) {
        alert.remove();
    });
    
    // Overlay oluştur
    var overlay = document.createElement('div');
    overlay.className = 'custom-alert-overlay';
    
    // Alert box oluştur
    var alertBox = document.createElement('div');
    alertBox.className = 'custom-alert-box';
    
    // Header
    var header = document.createElement('div');
    header.className = 'custom-alert-header';
    header.innerHTML = `
        <h3 class="custom-alert-title">PTT AVM</h3>
    `;
    
    // Body
    var body = document.createElement('div');
    body.className = 'custom-alert-body';
    var messageP = document.createElement('p');
    messageP.className = 'custom-alert-message';
    messageP.textContent = message;
    body.appendChild(messageP);
    
    // Footer
    var footer = document.createElement('div');
    footer.className = 'custom-alert-footer';
    var button = document.createElement('button');
    button.className = 'custom-alert-button';
    button.textContent = 'TAMAM';
    button.onclick = function() {
        overlay.style.animation = 'fadeIn 0.2s ease reverse';
        setTimeout(function() {
            overlay.remove();
        }, 200);
    };
    footer.appendChild(button);
    
    // Hepsini birleştir
    alertBox.appendChild(header);
    alertBox.appendChild(body);
    alertBox.appendChild(footer);
    overlay.appendChild(alertBox);
    
    // Sayfaya ekle
    document.body.appendChild(overlay);
    
    // Overlay'e tıklanınca kapat
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            overlay.style.animation = 'fadeIn 0.2s ease reverse';
            setTimeout(function() {
                overlay.remove();
            }, 200);
        }
    });
    
    // ESC tuşu ile kapat
    document.addEventListener('keydown', function escHandler(e) {
        if (e.key === 'Escape') {
            overlay.style.animation = 'fadeIn 0.2s ease reverse';
            setTimeout(function() {
                overlay.remove();
            }, 200);
            document.removeEventListener('keydown', escHandler);
        }
    });
}
