<?php

include 'koneksi.php';

$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$nominal = $_POST['nominal'];
$keterangan = $_POST['keterangan'];

mysqli_query(
    $koneksi,
    "UPDATE pemasukan
     SET tanggal='$tanggal',
         nominal='$nominal',
         keterangan='$keterangan'
     WHERE id='$id'"
);

header("Location: pemasukan.php");
exit;