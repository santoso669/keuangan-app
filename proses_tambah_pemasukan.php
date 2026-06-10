<?php

include 'koneksi.php';

$tanggal = $_POST['tanggal'];
$nominal = $_POST['nominal'];
$keterangan = $_POST['keterangan'];

mysqli_query(
    $koneksi,
    "INSERT INTO pemasukan(tanggal, nominal, keterangan)
    VALUES('$tanggal','$nominal','$keterangan')"
);

header("Location: pemasukan.php");
exit;