<?php

include 'koneksi.php';

$tanggal = $_POST['tanggal'];
$nominal = $_POST['nominal'];
$detail = $_POST['detail'];

mysqli_query(
    $koneksi,
    "INSERT INTO pengeluaran(tanggal, nominal, detail)
    VALUES('$tanggal','$nominal','$detail')"
);

header("Location: pengeluaran.php");
exit;