<?php
require 'koneksi.php';

$id = (int) $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM sepatu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$sepatu = $stmt->get_result()->fetch_assoc();

if (!$sepatu) {
    die("Data sepatu tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = $_POST['nama_sepatu'];
    $merk  = $_POST['merk'];
    $harga = (int) $_POST['harga'];
    $stok  = (int) $_POST['stok'];
    $gambarPath = $sepatu['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        $namaFile = time() . '_' . basename($_FILES['gambar']['name']);
        $targetPath = 'uploads/' . $namaFile;
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetPath)) {
            $gambarPath = $targetPath;
        }
    }

    $update = $conn->prepare("UPDATE sepatu SET nama_sepatu=?, merk=?, harga=?, stok=?, gambar=? WHERE id=?");
    $update->bind_param("ssiisi", $nama, $merk, $harga, $stok, $gambarPath, $id);
    $update->execute();

    header("Location: admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Sepatu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container form-container">
        <h2>Edit Data Sepatu</h2>

        <form method="POST" enctype="multipart/form-data">
            <label>Nama Sepatu</label>
            <input type="text" name="nama_sepatu" value="<?= htmlspecialchars($sepatu['nama_sepatu']); ?>" required>

            <label>Merk</label>
            <input type="text" name="merk" value="<?= htmlspecialchars($sepatu['merk']); ?>" required>

            <label>Harga (Rp)</label>
            <input type="number" name="harga" value="<?= $sepatu['harga']; ?>" required>

            <label>Stok</label>
            <input type="number" name="stok" value="<?= $sepatu['stok']; ?>" required>

            <label>Ganti Foto (Opsional)</label>
            <input type="file" name="gambar" accept="image/*">

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="admin.php" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </main>
</body>
</html>