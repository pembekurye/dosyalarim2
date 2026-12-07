<?php
/**
 * VPN/Proxy/Hosting IP Tespiti - kaldırıldı, botstop kullanılıyor
 * Bu dosya artık kullanılmıyor
 */

/**
 * VPN/Proxy/Hosting IP Tespiti
 * Bilinen VPN, proxy ve hosting sağlayıcı IP aralıklarını kontrol eder
 */
class VPNDetect {
    
    // Bilinen VPN/Proxy/Hosting sağlayıcı IP aralıkları (CIDR formatında)
    private static $blockedRanges = [
        // Cloudflare
        '173.245.48.0/20',
        '103.21.244.0/22',
        '103.22.200.0/22',
        '103.31.4.0/22',
        '141.101.64.0/18',
        '108.162.192.0/18',
        '190.93.240.0/20',
        '188.114.96.0/20',
        '197.234.240.0/22',
        '198.41.128.0/17',
        '162.158.0.0/15',
        '104.16.0.0/13',
        '104.24.0.0/14',
        '172.64.0.0/13',
        '131.0.72.0/22',
        
        // AWS
        '3.0.0.0/8',
        '13.0.0.0/8',
        '18.0.0.0/8',
        '52.0.0.0/8',
        '54.0.0.0/8',
        
        // DigitalOcean
        '104.131.0.0/16',
        '159.65.0.0/16',
        '167.99.0.0/16',
        '178.62.0.0/16',
        '188.166.0.0/16',
        
        // Linode
        '45.33.0.0/16',
        '45.56.0.0/16',
        '50.116.0.0/16',
        '66.228.0.0/16',
        '96.126.0.0/16',
        
        // Vultr
        '45.76.0.0/16',
        '108.61.0.0/16',
        '149.28.0.0/16',
        '207.246.0.0/16',
        
        // OVH
        '51.38.0.0/16',
        '51.68.0.0/16',
        '51.75.0.0/16',
        '51.77.0.0/16',
        '51.79.0.0/16',
        '51.83.0.0/16',
        '51.89.0.0/16',
        '51.91.0.0/16',
        
        // Hetzner
        '5.9.0.0/16',
        '46.4.0.0/16',
        '78.46.0.0/15',
        '88.99.0.0/16',
        '138.201.0.0/16',
        '144.76.0.0/16',
        '148.251.0.0/16',
        '159.69.0.0/16',
        '176.9.0.0/16',
        '188.40.0.0/16',
        
        // Google Cloud
        '34.64.0.0/10',
        '35.184.0.0/13',
        
        // Azure
        '13.64.0.0/11',
        '20.0.0.0/8',
        '40.64.0.0/10',
        
        // Tor Exit Nodes (örnek aralıklar)
        '185.220.100.0/22',
        '185.220.101.0/24',
    ];
    
    /**
     * IP adresinin VPN/Proxy olup olmadığını kontrol eder
     */
    public static function isVPN($ip) {
        // Localhost ve private IP'leri atla
        if (self::isPrivateIP($ip)) {
            return false;
        }
        
        // IP aralıklarını kontrol et
        foreach (self::$blockedRanges as $range) {
            if (self::ipInRange($ip, $range)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * IP'nin private/local olup olmadığını kontrol eder
     */
    private static function isPrivateIP($ip) {
        $privateRanges = [
            '10.0.0.0/8',
            '172.16.0.0/12',
            '192.168.0.0/16',
            '127.0.0.0/8',
            '::1/128',
            'fe80::/10',
        ];
        
        foreach ($privateRanges as $range) {
            if (self::ipInRange($ip, $range)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * IP'nin belirli bir CIDR aralığında olup olmadığını kontrol eder
     */
    private static function ipInRange($ip, $range) {
        if (strpos($range, '/') === false) {
            return $ip === $range;
        }
        
        list($subnet, $bits) = explode('/', $range);
        
        // IPv6 kontrolü
        if (strpos($ip, ':') !== false) {
            return self::ipv6InRange($ip, $subnet, $bits);
        }
        
        // IPv4 kontrolü
        $ip = ip2long($ip);
        $subnet = ip2long($subnet);
        $mask = -1 << (32 - $bits);
        $subnet &= $mask;
        
        return ($ip & $mask) == $subnet;
    }
    
    /**
     * IPv6 aralık kontrolü
     */
    private static function ipv6InRange($ip, $subnet, $bits) {
        $ip = inet_pton($ip);
        $subnet = inet_pton($subnet);
        
        if ($ip === false || $subnet === false) {
            return false;
        }
        
        $binaryIp = '';
        $binarySubnet = '';
        
        for ($i = 0; $i < strlen($ip); $i++) {
            $binaryIp .= str_pad(decbin(ord($ip[$i])), 8, '0', STR_PAD_LEFT);
            $binarySubnet .= str_pad(decbin(ord($subnet[$i])), 8, '0', STR_PAD_LEFT);
        }
        
        return substr($binaryIp, 0, $bits) === substr($binarySubnet, 0, $bits);
    }
    
    /**
     * IP'yi logla ve engelle
     */
    public static function blockAndLog($ip, $db = null) {
        // Ban tablosuna ekle
        if ($db) {
            try {
                $stmt = $db->prepare("INSERT IGNORE INTO ban (ban, ulke, cihaz, tarayici, date) VALUES (?, 'VPN/Proxy Detected', 'Auto-Blocked', 'System', ?)");
                $stmt->execute([$ip, date('d.m.Y H:i')]);
            } catch (Exception $e) {
                // Sessizce devam et
            }
        }
        
        // Kullanıcıyı engelle
        http_response_code(403);
        die('<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Erişim Engellendi</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .error-box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center; max-width: 500px; }
        .error-box h1 { color: #dc3545; margin: 0 0 20px; font-size: 24px; }
        .error-box p { color: #666; line-height: 1.6; margin: 0; }
        .error-code { font-size: 12px; color: #999; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="error-box">
        <h1>🚫 Erişim Engellendi</h1>
        <p>VPN, Proxy veya Hosting IP adresi tespit edildi.</p>
        <p>Güvenlik nedeniyle bu IP adresi engellenmiştir.</p>
        <div class="error-code">Error Code: 403 - VPN_DETECTED</div>
    </div>
</body>
</html>');
    }
}
