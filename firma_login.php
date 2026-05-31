<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $sifre = $_POST['sifre'];
    
    $stmt = $db->prepare("SELECT * FROM kullanicilar WHERE email = ? AND rol = 'firma'");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($sifre, $user['sifre'])) {
        $_SESSION['user_id'] = $user['kullanici_id'];
        $_SESSION['ad'] = $user['ad'];
        $_SESSION['rol'] = $user['rol'];
        
        $fStmt = $db->prepare("SELECT firma_id FROM firmalar WHERE kullanici_id = ?");
        $fStmt->execute([$user['kullanici_id']]);
        $firma = $fStmt->fetch(PDO::FETCH_ASSOC);
        $_SESSION['firma_id'] = $firma ? $firma['firma_id'] : 0;

        header("Location: firma/dashboard.php");
        exit;
    } else {
        $msg = "Hatalı firma girişi.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Firma Girişi</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container" style="max-width: 400px; margin-top:100px;">
    <div class="card">
        <h2>Firma Giriş Paneli</h2>
        <?php if(isset($msg)) echo "<div class='alert alert-danger'>$msg</div>"; ?>
        <form method="POST">
            <div class="form-group"><label>E-posta</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Şifre</label><input type="password" name="sifre" required></div>
            <button type="submit">Giriş Yap</button>
        </form>
    </div>
</div>
</body>
</html>