<?php

class TcValidator {
    
    /**
     * TC Kimlik Numarası doğrulama fonksiyonu
     * 
     * @param string $tcKimlikNo TC Kimlik numarası
     * @return bool true if valid, false otherwise
     */
    public static function validate($tcKimlikNo) {
        // Boş kontrolü
        if (empty($tcKimlikNo)) {
            return false;
        }
        
        // Sadece rakam kontrolü
        if (!ctype_digit($tcKimlikNo)) {
            return false;
        }
        
        // 11 haneli olmalı
        if (strlen($tcKimlikNo) != 11) {
            return false;
        }
        
        // İlk hane 0 olamaz
        if ($tcKimlikNo[0] == '0') {
            return false;
        }
        
        // Tüm haneler aynı olamaz (11111111111 gibi)
        if (preg_match('/^(\d)\1{10}$/', $tcKimlikNo)) {
            return false;
        }
        
        // İlk 10 hanenin toplamının mod 10'u 11. haneyi vermeli
        $toplam = 0;
        for ($i = 0; $i < 10; $i++) {
            $toplam += intval($tcKimlikNo[$i]);
        }
        
        if ($toplam % 10 != intval($tcKimlikNo[10])) {
            return false;
        }
        
        // İlk 9 hanenin tek sıradaki (1,3,5,7,9) toplamının 7 katından 
        // çift sıradaki (2,4,6,8) toplamının çıkarılmasının mod 10'u 10. haneyi vermeli
        $tekToplam = 0;
        $ciftToplam = 0;
        
        for ($i = 0; $i < 9; $i++) {
            if (($i + 1) % 2 == 1) { // Tek sıra (1,3,5,7,9)
                $tekToplam += intval($tcKimlikNo[$i]);
            } else { // Çift sıra (2,4,6,8)
                $ciftToplam += intval($tcKimlikNo[$i]);
            }
        }
        
        $hesaplama = (($tekToplam * 7) - $ciftToplam) % 10;
        if ($hesaplama < 0) {
            $hesaplama += 10;
        }
        
        if ($hesaplama != intval($tcKimlikNo[9])) {
            return false;
        }
        
        return true;
    }
}

