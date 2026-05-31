<?php
include 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $sifre = $_POST['sifre'];

    try {
        // E-posta adresine göre kullanıcıyı çekiyoruz
        $stmt = $db->prepare("SELECT * FROM kullanicilar WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Şifre kontrolü (kriptolu şifreleme kullandığımız için password_verify kullanıyoruz)
        if ($user && password_verify($sifre, $user['sifre'])) {
            $_SESSION['user_id'] = $user['kullanici_id'];
            $_SESSION['ad'] = $user['ad'];
            $_SESSION['rol'] = $user['rol'];

            if ($user['rol'] == 'admin') {
                header("Location: admin/dashboard.php");
                exit;
            } 
            elseif ($user['rol'] == 'firma') {
                // Kullanıcıya ait açılmış bir firma kaydı var mı kontrol ediyoruz
                $fStmt = $db->prepare("SELECT firma_id FROM firmalar WHERE kullanici_id = ?");
                $fStmt->execute([$user['kullanici_id']]);
                $firma = $fStmt->fetch(PDO::FETCH_ASSOC);

                if ($firma) {
                    // Firma kaydı varsa session'a ekle ve panele gönder
                    $_SESSION['firma_id'] = $firma['firma_id'];
                    header("Location: firma/dashboard.php");
                } else {
                    // Kullanıcı rolü firma ama henüz şirket bilgilerini doldurmamışsa kayıt sayfasına gönder
                    header("Location: firma_kayit.php");
                }
                exit;
            } 
            else {
                // Normal gizli müşteri ise kendi paneline gider
                header("Location: kullanici/dashboard.php");
                exit;
            }
        } else {
            $message = "<div class='alert alert-danger'>E-posta veya şifre hatalı!</div>";
        }
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Hata: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width: 500px; margin-top: 100px;">
    <div class="card">
        <h2>Giriş Yap</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div class="form-group"><label>E-posta</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Şifre</label><input type="password" name="sifre" required></div>
            <button type="submit">Giriş Yap</button>
            <p style="margin-top:15px;">Hesabınız yok mu? <a href="register.php">Kayıt Ol</a></p>
        </form>
    </div>
</div>
</body>
</html>