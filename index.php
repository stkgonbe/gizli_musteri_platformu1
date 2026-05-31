<?php
include 'db.php';
$stmt = $db->query("CALL Acik_Gorevler()");
$gorevler = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Gizli Müşteri Platformu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Gizli Müşteri Sistemi</h1>
    <nav>
        <a href="index.php">Anasayfa</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php" class="btn btn-danger">Çıkış Yap</a>
        <?php else: ?>
            <a href="login.php" class="btn">Giriş Yap</a>
            <a href="register.php" class="btn" style="background:#2ecc71;">Kayıt Ol</a>
        <?php endif; ?>
    </nav>
</header>
<div class="container">
    <h2>Aktif Açık Görevler</h2>
    <table>
        <tr>
            <th>Görev Başlığı</th>
            <th>Son Tarih</th>
            <th>Ücret</th>
            <th>Durum</th>
            <th>İşlem</th>
        </tr>
        <?php foreach($gorevler as $g): ?>
        <tr>
            <td><?php echo htmlspecialchars($g['gorev_baslik']); ?></td>
            <td><?php echo $g['gorev_tarihi']; ?></td>
            <td><?php echo $g['gorev_ucreti']; ?> ₺</td>
            <td><?php echo $g['gorev_durum']; ?></td>
            <td><a href="login.php" class="btn">Başvurmak için Giriş Yap</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>