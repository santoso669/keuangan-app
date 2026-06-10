<?php

include 'koneksi.php';

$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$nominal = $_POST['nominal'];
$detail = $_POST['detail'];

mysqli_query(
    $koneksi,
    "UPDATE pengeluaran
     SET tanggal='$tanggal',
         nominal='$nominal',
         detail='$detail'
     WHERE id='$id'"
);

header("Location: pengeluaran.php");
exit;