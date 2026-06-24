<?php
include "../config/database.php";

$id = $_GET['id'];

// ambil foto dulu
$data = mysqli_query($conn, "SELECT foto FROM produk WHERE idproduk='$id'");
$p = mysqli_fetch_assoc($data);

// hapus file foto
if(file_exists("../img/products/".$p['foto'])){
  unlink("../img/products/".$p['foto']);
}

// hapus data
mysqli_query($conn, "DELETE FROM produk WHERE idproduk='$id'");

header("Location: produk.php");
