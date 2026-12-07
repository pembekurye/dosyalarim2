<?php
require_once __DIR__ . '/inc/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['admin_login'])) { header('Location: panel.php'); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kul  = trim($_POST['kul'] ?? '');
    $pass = $_POST['pass'] ?? '';
    if ($kul && $pass) {
        $db = db();
        $s = $db->prepare("SELECT * FROM admin_users WHERE kullanici_adi = ?");
        $s->execute([$kul]);
        $u = $s->fetch(PDO::FETCH_OBJ);
        if ($u && md5($pass) === $u->sifre) {
            $_SESSION['admin_login'] = true;
            $_SESSION['admin_user']  = $kul;
            $_SESSION['admin_ip']    = realIP();
            header('Location: panel.php');
            exit;
        }
        $err = 'Kullanıcı adı veya şifre hatalı!';
    } else {
        $err = 'Tüm alanları doldurun!';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Giriş</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{background:#0d0d1a;min-height:100vh;display:flex;align-items:center;justify-content:center;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;}
.card{background:#1a1a2e;border:1px solid rgba(255,255,255,.07);border-radius:16px;padding:44px 40px;width:100%;max-width:400px;box-shadow:0 20px 60px rgba(0,0,0,.5);}
.logo{text-align:center;margin-bottom:32px;}
.logo i{font-size:40px;color:#6c5ffc;}
.logo h2{color:#e8e8f0;font-size:20px;margin-top:10px;font-weight:600;}
.logo p{color:#666;font-size:13px;margin-top:4px;}
.group{margin-bottom:18px;}
.group label{display:block;color:#888;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:7px;}
.group .wrap{position:relative;}
.group .wrap i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#555;font-size:14px;}
.group input{width:100%;background:#12121f;border:1px solid #2a2a3e;border-radius:8px;padding:12px 14px 12px 40px;color:#e8e8f0;font-size:14px;outline:none;transition:border-color .2s;}
.group input:focus{border-color:#6c5ffc;}
.group input::placeholder{color:#444;}
.btn{width:100%;background:linear-gradient(135deg,#6c5ffc,#5a4fd9);border:none;border-radius:8px;padding:13px;color:#fff;font-size:15px;font-weight:600;cursor:pointer;transition:opacity .2s,transform .1s;margin-top:6px;}
.btn:hover{opacity:.9;transform:translateY(-1px);}
.err{background:rgba(220,53,69,.12);border:1px solid rgba(220,53,69,.25);border-radius:8px;padding:10px 14px;color:#ff6b6b;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px;}
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <i class="fa-solid fa-shield-halved"></i>
    <h2>Yönetim Paneli</h2>
    <p>Devam etmek için giriş yapın</p>
  </div>
  <?php if ($err): ?>
  <div class="err"><i class="fa-solid fa-circle-exclamation"></i><?= $err ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="group">
      <label>Kullanıcı Adı</label>
      <div class="wrap"><i class="fa-solid fa-user"></i><input type="text" name="kul" placeholder="Kullanıcı adı" required autocomplete="off"></div>
    </div>
    <div class="group">
      <label>Şifre</label>
      <div class="wrap"><i class="fa-solid fa-lock"></i><input type="password" name="pass" placeholder="Şifre" required></div>
    </div>
    <button type="submit" class="btn"><i class="fa-solid fa-right-to-bracket" style="margin-right:8px"></i>Giriş Yap</button>
  </form>
</div>
</body>
</html>
