<?php
include 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Giriş ve Firma Bilgileri
    $email = $_POST['email'];
    $sifre = password_hash($_POST['sifre'], PASSWORD_BCRYPT);
    
    $firma_ad = $_POST['firma_ad'];
    $sektor = $_POST['sektor'];
    $firma_adres = $_POST['firma_adres'];
    $firma_telefon = $_POST['firma_telefon'];

    try {
        $db->beginTransaction(); // Güvenli işlem başlat

        // 1. ADIM: Kullanıcılar tablosuna kaydı ekliyoruz (Ad ve Soyad yerine Firma Adını yazıyoruz ki boş kalmasın)
        $sql_kullanici = "INSERT INTO kullanicilar (ad, soyad, email, sifre, rol) VALUES (?, 'Yetkilisi', ?, ?, 'firma')";
        $stmt = $db->prepare($sql_kullanici);
        $stmt->execute([$firma_ad, $email, $sifre]);

        // 2. ADIM: Eklenen kullanıcının ID'sini e-posta üzerinden garantiye alarak çekiyoruz
        $idStmt = $db->prepare("SELECT kullanici_id FROM kullanicilar WHERE email = ?");
        $idStmt->execute([$email]);
        $kullanici_id = $idStmt->fetch(PDO::FETCH_ASSOC)['kullanici_id'];

        // 3. ADIM: Senin SQL'deki orijinal "Firma_Ekle" yordamını (Stored Procedure) tetikliyoruz
        if ($kullanici_id) {
            $fStmt = $db->prepare("CALL Firma_Ekle(?, ?, ?, ?, ?)");
            $fStmt->execute([$kullanici_id, $firma_ad, $sektor, $firma_adres, $firma_telefon]);
        }

        $db->commit(); // Her şey başarılıysa veritabanını onayla
        $message = "<div class='alert alert-success'>Firma kaydı başarıyla tamamlandı! Giriş yapabilirsiniz.</div>";
    } catch (PDOException $e) {
        $db->rollBack(); // Hata varsa adımları geri al
        $message = "<div class='alert alert-danger'>Kayıt hatası: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Firma Yöneticisi Kayıt</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="max-width: 500px; margin-top: 50px;">
    <div class="card">
        <h2>Firma Yöneticisi Kayıt Formu</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div class="form-group"><label>Firma Adı</label><input type="text" name="firma_ad" required></div>
            <div class="form-group"><label>Sektör</label><input type="text" name="sektor" required></div>
            <div class="form-group"><label>Firma Adresi</label><input type="text" name="firma_adres" required></div>
            <div class="form-group"><label>Firma Telefonu</label><input type="text" name="firma_telefon" required></div>
            
            <div style="border-top: 1px solid #eee; margin: 15px 0; padding-top: 15px;"></div>
            
            <div class="form-group"><label>Firma E-posta (Giriş için)</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Şifre</label><input type="password" name="sifre" required></div>

            <button type="submit" style="width: 100%; background-color: #2ecc71;">Firma Hesabı Oluştur</button>
            <p style="margin-top:15px; text-align: center;">Gizli Müşteri misiniz? <a href="register.php">Buradan Kaydolun</a></p>
            <p style="margin-top:5px; text-align: center;"><a href="login.php">Giriş Yap</a></p>
        </form>
    </div>
</div>
</body>
</html>