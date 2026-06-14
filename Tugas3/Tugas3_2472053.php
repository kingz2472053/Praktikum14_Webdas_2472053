<?php
include 'koneksi.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $asal = trim($_POST['asal']);
    $komentar = trim($_POST['komentar']);

    if (empty($nama) || empty($asal) || empty($komentar)) {
        $error = "Semua field harus diisi!";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO buku_tamu (nama, asal, komentar) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $asal, $komentar]);
            $success = "Komentar berhasil ditambahkan!";
        } catch (PDOException $e) {
            $error = "Gagal menyimpan komentar: " . $e->getMessage();
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM buku_tamu ORDER BY waktu DESC");
    $total_komentar = $stmt->rowCount();
} catch (PDOException $e) {
    $error = "Gagal mengambil data komentar: " . $e->getMessage();
    $total_komentar = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Teofilus Juan Puapadang - 2472053">
    <title>BukuTamu - 2472053</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Buku Tamu</h2>
        <form method="POST" action="">
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" placeholder="Nama lengkap kamu" required>
            
            <label for="asal">Asal Kota</label>
            <input type="text" id="asal" name="asal" placeholder="Contoh: Bandung" required>
            
            <label for="komentar">Komentar</label>
            <textarea id="komentar" name="komentar" placeholder="Tulis komentar atau kesanmu..." required></textarea>
            
            <?php if (!empty($success)): ?>
                <div class="alert success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <button type="submit">Kirim Komentar</button>
        </form>
        <div class="komentar-header">
            <h3>Komentar Tamu <span class="count" id="jumlahKomentar">(<?php echo $total_komentar; ?> komentar)</span></h3>
        </div>
        <div class="komentar-list" id="daftarKomentar">
            <?php if ($total_komentar === 0): ?>
                <p style="font-size: 12px; color: #888;">Belum ada komentar</p>
            <?php else: ?>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="komentar-item">
                        <div class="komentar-meta">
                            <strong><?php echo htmlspecialchars($row['nama']); ?></strong>
                            <span class="meta-right"><?php echo htmlspecialchars($row['asal']); ?> | <?php echo htmlspecialchars($row['waktu']); ?></span>
                        </div>
                        <div class="komentar-text">"<?php echo htmlspecialchars($row['komentar']); ?>"</div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
        <div class="footer">
            2472053 - Teofilus Juan P
        </div>
    </div>
</body>
</html>
