# Kurulum

## 1. Dosyalar
Tüm dosyaları site köküne yükle. assets/_indir.sh çalıştır, assets/img/raw-* dosyalarını içeriğe bakarak şu adlara taşı:
turkiye-gov-tr.png, edevlet-shield.png, baskanlik-seal.png, turksat.png

## 2. Veritabanı
sql/schema.sql dosyasını phpMyAdmin'de içe aktar. Varsayılan admin: admin / 123456

## 3. Yapılandırma
inc/config.php içinde DB bilgileri ve SECRET değerini güncelle.

## 4. Cron
*/5 * * * * php /yol/cron/temizlik.php
0 4 * * * php /yol/cron/yedek.php

## 5. Bot koruması
Panel > Botlar bölümünden mod seç. Varsayılan: Engelle. Kendini banlarsan ?bot=0 ile geçebilirsin.

## 6. Test
Test TC: 10000000146

## Notlar
Fiyat tek yerden: inc/config.php içindeki TUTAR sabiti.
