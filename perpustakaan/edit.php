<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM buku WHERE id = '$id'");
$buku = mysqli_fetch_assoc($data);

// Proses UPDATE (Perbarui Stok & Edisi)
if (isset($_POST['update'])) {
    $edisi = $_POST['edisi'];
    $stok  = $_POST['stok'];

    $query = "UPDATE buku SET edisi = '$edisi', stok = '$stok' WHERE id = '$id'";
    mysqli_query($conn, $query);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Update Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Update Stok & Edisi Buku</h2>
        <form method="POST" action="" class="form-box">
            <label>Judul Buku (Read-only)</label>
            <input type="text" value="<?= htmlspecialchars($buku['judul']); ?>" disabled>

            <label>Edisi Buku</label>
            <input type="text" name="edisi" value="<?= htmlspecialchars($buku['edisi']); ?>" required>

            <label>Jumlah Stok</label>
            <input type="number" name="stok" value="<?= $buku['stok']; ?>" min="0" required>

            <button type="submit" name="update" class="btn btn-simpan">Simpan Perubahan</button>
            <a href="index.php" class="btn btn-batal">Batal</a>
        </form>
    </div>
</body>
</html>