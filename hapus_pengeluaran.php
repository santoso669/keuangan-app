<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query(
    $koneksi,
    "DELETE FROM pengeluaran WHERE id='$id'"
);

header("Location: pengeluaran.php");
exit;