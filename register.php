<?php
include 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ad = $_POST['ad'];
    $soyad = $_POST['soyad'];
    $email = $_POST['email'];
    $sifre = password_hash($_POST['sifre'], PASSWORD_BCRYPT);

    try {
        // Senin yazdığın Kullanici_Kayit yordamını tetikliyoruz
        $stmt = $db->prepare("CALL Kullanici_Kayit(?, ?, ?, ?, 'musteri')");
        $stmt->execute([$ad, $soyad, $email, $sifre]);
        $message = "<div class='alert alert-success'>Müşteri kaydı başarılı! Giriş yapabilirsiniz.</div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Hata: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Gizli Müşteri Kayıt</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width: 500px; margin-top: 100px;">
    <div class="card">
        <h2>Gizli Müşteri Kayıt Formu</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div class="form-group"><label>Ad</label><input type="text" name="ad" required></div>
            <div class="form-group"><label>Soyad</label><input type="text" name="soyad" required></div>
            <div class="form-group"><label>E-posta</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Şifre</label><input type="password" name="sifre" required></div>
            <button type="submit" style="width: 100%;">Kayıt Ol</button>
            
            <p style="margin-top:15px; text-align: center;">Şirket / Firma Sahibi misiniz? <a href="firma_kayit.php">Firma Kaydı Yapın</a></p>
            <p style="margin-top:5px; text-align: center;"><a href="login.php">Giriş Yap</a></p>
        </form>
    </div>
</div>
</body>
</html>