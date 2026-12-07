<?php
include 'koneksi.php';

// Proses CREATE (Tambah Buku Baru)
if (isset($_POST['tambah'])) {
    $judul   = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $edisi   = $_POST['edisi'];
    $stok    = $_POST['stok'];

    $query = "INSERT INTO buku (judul, penulis, edisi, stok) VALUES ('$judul', '$penulis', '$edisi', '$stok')";
    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}

// Proses READ (Ambil Semua Data Buku)
$result = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan - CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Sistem Manajemen Perpustakaan</h2>

        <!-- Form Create -->
        <form method="POST" action="" class="form-box">
            <h3>Tambah Buku Baru</h3>
            <input type="text" name="judul" placeholder="Judul Buku" required>
            <input type="text" name="penulis" placeholder="Nama Penulis" required>
            <input type="text" name="edisi" placeholder="Edisi (Contoh: Cetakan ke-1 / 2026)" required>
            <input type="number" name="stok" placeholder="Jumlah Stok" min="0" required>
            <button type="submit" name="tambah" class="btn btn-simpan">Simpan Buku</button>
        </form>

        <!-- Tabel Read -->
        <h3>Daftar Koleksi Buku</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Edisi</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['judul']); ?></td>
                    <td><?= htmlspecialchars($row['penulis']); ?></td>
                    <td><?= htmlspecialchars($row['edisi']); ?></td>
                    <td><?= $row['stok']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Update</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus buku ini?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>