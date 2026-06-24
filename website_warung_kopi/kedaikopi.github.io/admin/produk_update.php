<?php
include "../config/database.php";

// Ambil data dari form dengan proteksi karakter khusus
$id        = $_POST['idproduk'];
$nama      = mysqli_real_escape_string($conn, $_POST['namaproduk']);
$harga     = mysqli_real_escape_string($conn, $_POST['hargaproduk']);
$deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$foto_lama = $_POST['foto_lama'];

// Cek apakah ada foto baru yang diunggah
if ($_FILES['foto']['name'] != "") {
    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    // Pindahkan file baru
    if (move_uploaded_file($tmp, "../img/products/" . $foto)) {
        // Hapus foto lama dari folder jika file baru berhasil diunggah
        // Cegah error jika file lama ternyata sudah tidak ada di folder
        if (file_exists("../img/products/" . $foto_lama) && $foto_lama != "") {
            unlink("../img/products/" . $foto_lama);
        }
    }
} else {
    // Jika tidak upload foto baru, pakai nama foto lama
    $foto = $foto_lama;
}

// Jalankan query update
$query = "UPDATE produk SET 
            namaproduk  = '$nama', 
            hargaproduk = '$harga', 
            deskripsi   = '$deskripsi', 
            foto        = '$foto' 
          WHERE idproduk = '$id'";

if (mysqli_query($conn, $query)) {
    // Jika berhasil, beri notifikasi lewat JavaScript dan pindah halaman
    echo "<script>
            alert('Data produk berhasil diperbarui!');
            window.location.href = 'produk.php';
          </script>";
} else {
    // Jika gagal
    echo "Error: " . mysqli_error($conn);
}
?>