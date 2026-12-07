<?php
require 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM sepatu ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Toko Sepatu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">⚙️ Admin Panel - KicksStore</div>
        <a href="toko sepatu.html" class="btn btn-outline">Lihat Web Toko</a>
    </nav>

    <main class="container">
        <div class="admin-header">
            <h2>Daftar Stok Sepatu</h2>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Sepatu</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Sepatu</th>
                        <th>Merk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><img src="<?= htmlspecialchars($row['gambar']); ?>" class="thumb" alt="sepatu"></td>
                        <td><?= htmlspecialchars($row['nama_sepatu']); ?></td>
                        <td><?= htmlspecialchars($row['merk']); ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td class="aksi">
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning">Edit</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus sepatu ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>