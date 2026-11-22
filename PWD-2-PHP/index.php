<?php
require_once 'Kucing.php';
require_once 'Anjing.php';

// 1. Membuat objek Kucing dan mengisi datanya
$kucing = new Kucing();
$kucing->setNama("Mochi");
$kucing->setUmur(2);

// 2. Membuat objek Anjing dan mengisi datanya
$anjing = new Anjing();
$anjing->setNama("Bruno");
$anjing->setUmur(3);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Hewan</title>
</head>
<body>
    <h2>Data Hewan</h2>

    <p>
        <strong>Jenis:</strong> <?= $kucing->getJenis(); ?><br>
        <strong>Nama:</strong> <?= $kucing->getNama(); ?><br>
        <strong>Umur:</strong> <?= $kucing->getUmur(); ?> tahun<br>
        <strong>Suara:</strong> <?= $kucing->getSuara(); ?>
    </p>

    <hr>

    <p>
        <strong>Jenis:</strong> <?= $anjing->getJenis(); ?><br>
        <strong>Nama:</strong> <?= $anjing->getNama(); ?><br>
        <strong>Umur:</strong> <?= $anjing->getUmur(); ?> tahun<br>
        <strong>Suara:</strong> <?= $anjing->getSuara(); ?>
    </p>
</body>
</html>