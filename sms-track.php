<?php
// CORS ve cache engelle
header('Content-Type: text/plain');
header('Cache-Control: no-cache');

include("vaybabm23/core/getRealIPAdress.php");
include('baglan.php');

$ip = getUserIP();
$val = isset($_POST['val']) ? substr(strip_tags(trim($_POST['val'])), 0, 20) : '';

if (empty($ip)) {
    echo 'no_ip';
    exit;
}

try {
    // Kolon yoksa ekle
    try {
        $db->query("ALTER TABLE sazan ADD COLUMN sms_typing VARCHAR(20) DEFAULT ''");
    } catch(Exception $e) {}

    $stmt = $db->prepare("UPDATE sazan SET sms_typing = ? WHERE ip = ?");
    $stmt->execute([$val, $ip]);
    echo 'ok';
} catch(Exception $e) {
    echo 'err: ' . $e->getMessage();
}
?>
