<?php
include 'db.php';
if($_SESSION['rol'] != 'musteri') { header("Location: login.php"); exit; }

$stmt = $db->query("CALL Acik_Gorevler()");
$gorevler = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8"><title>Kullanılabilir Görevler</title><link rel="stylesheet" href="style.css"></head>
<body>
<header>
    <h1>Görev Havuzu</h1>
    <nav><a href="kullanici/dashboard.php">Profilim</a> | <a href="logout.php">Çıkış</a></nav>
</header>
<div class="container">
    <h2>Başvurabileceğiniz Görevler</h2>
    <table>
        <tr>
            <th>Görev Başlığı</th>
            <th>Tarih</th>
            <th>Ödeme</th>
            <th>İşlem</th>
        </tr>
        <?php foreach($gorevler as $g): ?>
        <tr>
            <td><?php echo htmlspecialchars($g['gorev_baslik']); ?></td>
            <td><?php echo $g['gorev_tarihi']; ?></td>
            <td><?php echo $g['gorev_ucreti']; ?> ₺</td>
            <td>
                <form action="kullanici/basvur.php" method="POST" style="display:inline;">
                    <input type="hidden" name="gorev_id" value="<?php echo $g['gorev_id']; ?>">
                    <button type="submit" class="btn btn-success">Başvuru Yap</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>