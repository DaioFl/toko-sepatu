<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = $_POST['nama_sepatu'];
    $merk  = $_POST['merk'];
    $harga = (int) $_POST['harga'];
    $stok  = (int) $_POST['stok'];

    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
    }

    $namaFile = time() . '_' . basename($_FILES['gambar']['name']);
    $targetPath = 'uploads/' . $namaFile;

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetPath)) {
        $stmt = $conn->prepare("INSERT INTO sepatu (nama_sepatu, merk, harga, stok, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiis", $nama, $merk, $harga, $stok, $targetPath);
        $stmt->execute();

        header("Location: admin.php");
        exit;
    } else {
        $error = "Gagal mengupload gambar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Sepatu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container form-container">
        <h2>Tambah Sepatu Baru</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Nama Sepatu</label>
            <input type="text" name="nama_sepatu" required placeholder="Contoh: Dunk Low Panda">

            <label>Merk</label>
            <input type="text" name="merk" required placeholder="Contoh: Nike">

            <label>Harga (Rp)</label>
            <input type="number" name="harga" required placeholder="Contoh: 1500000">

            <label>Stok</label>
            <input type="number" name="stok" required placeholder="Contoh: 10">

            <label>Foto Sepatu</label>
            <input type="file" name="gambar" accept="image/*" required>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="admin.php" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </main>
</body>
</html>