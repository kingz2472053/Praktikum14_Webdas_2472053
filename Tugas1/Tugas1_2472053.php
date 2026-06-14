<?php
include 'config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    if (empty($judul) || empty($penulis) || empty($penerbit) || empty($tahun) || empty($stok)) {
        $error = "Semua field harus diisi!";
    } else {
        $stmt = $conn->prepare("INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $judul, $penulis, $penerbit, $tahun, $stok);
        if ($stmt->execute()) {
            $success = "Buku berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan buku: " . $conn->error;
        }
        $stmt->close();
    }
}

$keyword = "";
$kolom = "semua";
$buku_list = [];

if (isset($_GET['cari'])) {
    $keyword = $_GET['keyword'];
    $kolom = $_GET['kolom'];
}

if (!empty($keyword)) {
    $search_term = "%" . $keyword . "%";
    if ($kolom == 'semua') {
        $stmt = $conn->prepare("SELECT * FROM buku WHERE judul LIKE ? OR penulis LIKE ? OR penerbit LIKE ?");
        $stmt->bind_param("sss", $search_term, $search_term, $search_term);
    } else {
        $allowed_columns = ['judul', 'penulis', 'penerbit'];
        if (in_array($kolom, $allowed_columns)) {
            $stmt = $conn->prepare("SELECT * FROM buku WHERE $kolom LIKE ?");
            $stmt->bind_param("s", $search_term);
        } else {
            $stmt = $conn->prepare("SELECT * FROM buku");
        }
    }
} else {
    $stmt = $conn->prepare("SELECT * FROM buku");
}

$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $buku_list[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Teofilus Juan Puapadang - 2472053">
    <title>Perpustakaan - 2472053</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Tambah Buku</h2>
    <?php if (!empty($success)): ?>
        <p style="color: green;"><?php echo $success; ?></p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <label for="judul">Judul</label><br>
        <input type="text" id="judul" name="judul" required><br>
        <label for="penulis">Penulis</label><br>
        <input type="text" id="penulis" name="penulis" required><br>
        <label for="penerbit">Penerbit</label><br>
        <input type="text" id="penerbit" name="penerbit" required><br>
        <label for="tahun">Tahun Terbit</label><br>
        <input type="number" id="tahun" name="tahun" required><br>
        <label for="stok">Stok</label><br>
        <input type="number" id="stok" name="stok" required><br>
        <button type="submit" name="tambah">Simpan</button>
    </form>
    <hr>
    <h2>Daftar Buku</h2>
    <div class="search-container">
        <form method="GET" action="">
            <select id="kolomCari" name="kolom">
                <option value="semua" <?php if ($kolom == 'semua') echo 'selected'; ?>>Semua Kolom</option>
                <option value="judul" <?php if ($kolom == 'judul') echo 'selected'; ?>>Judul</option>
                <option value="penulis" <?php if ($kolom == 'penulis') echo 'selected'; ?>>Penulis</option>
                <option value="penerbit" <?php if ($kolom == 'penerbit') echo 'selected'; ?>>Penerbit</option>
            </select>
            <input type="text" id="inputCari" name="keyword" placeholder="Cari..." style="width: 150px;" value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit" name="cari" id="btnCari">Cari</button>
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody id="tabelBuku">
            <?php if (empty($buku_list)): ?>
                <tr><td colspan="6">Tidak ada data</td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($buku_list as $buku): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($buku['judul']); ?></td>
                        <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                        <td><?php echo htmlspecialchars($buku['penerbit']); ?></td>
                        <td><?php echo htmlspecialchars($buku['tahun_terbit']); ?></td>
                        <td><?php echo htmlspecialchars($buku['stok']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
