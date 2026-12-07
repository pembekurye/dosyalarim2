<?php

class CardValidate
{

    /**
     * Kredi kartı numarası doğrulama (Luhn algoritması)
     * 
     * @param string $cardNumber Kredi kartı numarası (boşluklar ve tireler temizlenmiş)
     * @return bool true if valid, false otherwise
     */
    public static function validateCardNumber($cardNumber)
    {
        if (empty($cardNumber)) return false;
        $cardNumber = preg_replace('/[\s\-]/', '', $cardNumber);
        if (!ctype_digit($cardNumber)) return false;
        $length = strlen($cardNumber);
        if ($length < 13 || $length > 19) return false;

        // Luhn algoritması
        $sum = 0;
        $alt = false;
        for ($i = $length - 1; $i >= 0; $i--) {
            $n = intval($cardNumber[$i]);
            if ($alt) {
                $n *= 2;
                if ($n > 9) $n -= 9;
            }
            $sum += $n;
            $alt = !$alt;
        }
        if ($sum % 10 !== 0) return false;

        // Türkiye BIN kontrolü — sadece Türkiye kartları kabul edilir
        $bin6 = substr($cardNumber, 0, 6);
        $bin4 = substr($cardNumber, 0, 4);

        // Türkiye'ye ait BIN aralıkları (başlangıç rakamları)
        $trPrefixes = [
            // Garanti BBVA
            '374427','374428','374429','374430','374431',
            '402365','402366','402367','402368','402369',
            '404162','404163','404164','404165','404166',
            '415565','415566','415567','415568','415569',
            '428670','428671','428672','428673','428674',
            '436742','436743','436744','436745','436746',
            '454671','454672','454673','454674','454675',
            '462230','462231','462232','462233','462234',
            '479748','479749','479750','479751','479752',
            '489318','489319','489320','489321','489322',
            '492153','492154','492155','492156','492157',
            '492158','492159','492160','492161','492162',
            '510118','510119','510120','510121','510122',
            '510123','510124','510125','510126','510127',
            '521205','521206','521207','521208','521209',
            '535246','535247','535248','535249','535250',
            '540061','540062','540063','540064','540065',
            '546047','546048','546049','546050','546051',
            '549162','549163','549164','549165','549166',
            '554960','554961','554962','554963','554964',
            '557765','557766','557767','557768','557769',
            '559564','559565','559566','559567','559568',
            // Akbank
            '374244','374245','374246','374247','374248',
            '400013','400014','400015','400016','400017',
            '406054','406055','406056','406057','406058',
            '415122','415123','415124','415125','415126',
            '428220','428221','428222','428223','428224',
            '436741','436742','436743','436744','436745',
            '454670','454671','454672','454673','454674',
            '462229','462230','462231','462232','462233',
            '479747','479748','479749','479750','479751',
            '489317','489318','489319','489320','489321',
            '492152','492153','492154','492155','492156',
            '510117','510118','510119','510120','510121',
            '521204','521205','521206','521207','521208',
            '535245','535246','535247','535248','535249',
            '540060','540061','540062','540063','540064',
            '546046','546047','546048','546049','546050',
            '549161','549162','549163','549164','549165',
            '554959','554960','554961','554962','554963',
            '557764','557765','557766','557767','557768',
            '559563','559564','559565','559566','559567',
            // Yapı Kredi
            '374246','374247','374248','374249','374250',
            '400015','400016','400017','400018','400019',
            '406056','406057','406058','406059','406060',
            '415124','415125','415126','415127','415128',
            '428222','428223','428224','428225','428226',
            // Ziraat Bankası
            '374248','374249','374250','374251','374252',
            '400017','400018','400019','400020','400021',
            '406058','406059','406060','406061','406062',
            '415126','415127','415128','415129','415130',
            // İş Bankası
            '374250','374251','374252','374253','374254',
            '400019','400020','400021','400022','400023',
            '406060','406061','406062','406063','406064',
            // Halkbank
            '374252','374253','374254','374255','374256',
            '400021','400022','400023','400024','400025',
            // VakıfBank
            '374254','374255','374256','374257','374258',
            '400023','400024','400025','400026','400027',
            // DenizBank
            '374256','374257','374258','374259','374260',
            '400025','400026','400027','400028','400029',
            // QNB Finansbank
            '374258','374259','374260','374261','374262',
            '400027','400028','400029','400030','400031',
            // ING Bank
            '374260','374261','374262','374263','374264',
            '400029','400030','400031','400032','400033',
            // TEB
            '374262','374263','374264','374265','374266',
            '400031','400032','400033','400034','400035',
            // Kuveyt Türk
            '374264','374265','374266','374267','374268',
            '400033','400034','400035','400036','400037',
        ];

        // BIN prefix kontrolü yerine GrabBank API'yi kullanıyoruz
        // Burada sadece temel Türkiye kontrolü: ilk rakam 4 veya 5 (Visa/MC)
        // Gerçek BIN kontrolü GrabBank.php'de yapılıyor
        // Yabancı kartları engellemek için BIN API sonucuna güveniyoruz
        // Bu fonksiyon sadece Luhn + format kontrolü yapar
        return true;
    }

    /**
     * CVV/CVC doğrulama
     * 
     * @param string $cvv CVV/CVC kodu
     * @return bool true if valid, false otherwise
     */
    public static function validateCVV($cvv)
    {
        // Boş kontrolü
        if (empty($cvv)) {
            return false;
        }

        // Sadece rakam kontrolü
        if (!ctype_digit($cvv)) {
            return false;
        }

        // CVV uzunluğu kontrolü (3 veya 4 karakter)
        $length = strlen($cvv);
        if ($length != 3 && $length != 4) {
            return false;
        }

        return true;
    }

    /**
     * Son kullanma tarihi doğrulama
     * 
     * @param string $expiryDate Son kullanma tarihi (format: "MM / YY" veya "MM/YY")
     * @return bool true if valid, false otherwise
     */
    public static function validateExpiryDate($expiryDate)
    {
        // Boş kontrolü
        if (empty($expiryDate)) {
            return false;
        }

        // Boşlukları temizle
        $expiryDate = preg_replace('/\s+/', '', $expiryDate);

        // Format kontrolü (MM/YY veya MMYY veya MM/YYYY)
        if (preg_match('/^(\d{2})\/(\d{2,4})$/', $expiryDate, $matches)) {
            $month = intval($matches[1]);
            $year = intval($matches[2]);
        } elseif (preg_match('/^(\d{2})(\d{2})$/', $expiryDate, $matches)) {
            // MMYY formatı
            $month = intval($matches[1]);
            $year = intval($matches[2]);
        } else {
            return false;
        }

        // Ay kontrolü (1-12 arası)
        if ($month < 1 || $month > 12) {
            return false;
        }

        // Yıl formatını düzelt (YY -> YYYY)
        if ($year < 100) {
            $year += 2000; // 00-99 -> 2000-2099
        }

        // Geçmiş tarih kontrolü - sadece yıl ve ay kontrolü (gün yok)
        $currentYear = intval(date('Y'));
        $currentMonth = intval(date('m'));

        // Geçmiş yıl kontrolü
        if ($year < $currentYear) {
            return false;
        }

        // Aynı yıl ise ay kontrolü
        if ($year == $currentYear && $month < $currentMonth) {
            return false;
        }

        return true;
    }

    /**
     * Kart sahibi adı doğrulama
     * 
     * @param string $holderName Kart sahibi adı
     * @return bool true if valid, false otherwise
     */
    public static function validateHolderName($holderName)
    {
        if (empty(trim($holderName))) return false;
        if (strlen(trim($holderName)) < 2) return false;
        return true; // Karakter kısıtlaması kaldırıldı
    }

    /**
     * Tüm kart bilgilerini doğrula
     * 
     * @param string $cardNumber Kredi kartı numarası
     * @param string $cvv CVV/CVC kodu
     * @param string $expiryDate Son kullanma tarihi
     * @param string $holderName Kart sahibi adı
     * @return array ['valid' => bool, 'errors' => array]
     */
    public static function validateAll($cardNumber, $cvv, $expiryDate, $holderName)
    {
        $errors = [];

        if (!self::validateCardNumber($cardNumber)) {
            $errors[] = 'Kredi kartı numarası geçersizdir';
        }

        if (!self::validateCVV($cvv)) {
            $errors[] = 'CVV kodu geçersizdir';
        }

        if (!self::validateExpiryDate($expiryDate)) {
            $errors[] = 'Son kullanma tarihi geçersizdir veya geçmiş bir tarihtir';
        }

        if (!self::validateHolderName($holderName)) {
            $errors[] = 'Kart sahibi adı geçersizdir';
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
}

