<?php
include 'db.php';
if($_SESSION['rol'] != 'firma') { header("Location: login.php"); exit; }
if($_SESSION['firma_id'] == 0) { header("Location: firma_kayit.php"); exit; }

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $baslik = $_POST['gorev_baslik'];
    $tarih = $_POST['gorev_tarihi'];
    $ucret = $_POST['gorev_ucreti'];

    try {
        $stmt = $db->prepare("CALL Gorev_Ekle(?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['firma_id'], $_SESSION['user_id'], $baslik, $tarih, $ucret]);
        $message = "<div class='alert alert-success'>Görev başarıyla eklendi!</div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Hata: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Görev Ekle</title><link rel="stylesheet" href="style.css"></head>
<body>
<header>
    <h1>Firma Görev Paneli</h1>
    <nav><a href="firma/dashboard.php">Panele Dön</a> | <a href="logout.php">Çıkış</a></nav>
</header>
<div class="container" style="max-width: 600px;">
    <div class="card">
        <h2>Yeni Gizli Müşteri Görevi Ekle</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div class="form-group"><label>Görev Başlığı</label><input type="text" name="gorev_baslik" required></div>
            <div class="form-group"><label>Son Görev Tarihi</label><input type="date" name="gorev_tarihi" required></div>
            <div class="form-group"><label>Görev Ücreti (₺)</label><input type="number" name="gorev_ucreti" required></div>
            <button type="submit">Görevi Yayınla</button>
        </form>
    </div>
</div>
</body>
</html>