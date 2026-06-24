<?php
include "../config/database.php";
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $desk = $_POST['deskripsi'];
    $foto = $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "../img/products/".$foto);
    mysqli_query($conn, "INSERT INTO produk (idproduk, namaproduk, hargaproduk, deskripsi, foto) VALUES (null,'$nama','$harga','$desk','$foto')");
    header("Location: produk.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Produk</title>
    <style>
        body { background: #121212; color: #fff; font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; }
        .form-card { background: #1e1e1e; padding: 30px; border-radius: 10px; width: 450px; border: 1px solid #8d6a43; }
        h2 { color: #b6895b; text-align: center; margin-bottom: 20px; }
        input, textarea { width: 100%; padding: 12px; margin-bottom: 15px; background: #333; border: 1px solid #444; color: #fff; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #b6895b; border: none; color: #fff; font-weight: bold; cursor: pointer; border-radius: 5px; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>Tambah Produk</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="nama" placeholder="Nama Produk" required>
            <input type="number" name="harga" placeholder="Harga (Contoh: 25000)" required>
            <textarea name="deskripsi" placeholder="Deskripsi Singkat" rows="4"></textarea>
            <label style="font-size: 12px; color: #888;">Unggah Foto Produk:</label>
            <input type="file" name="foto" required>
            <button name="simpan">Simpan Produk</button>
            <a href="produk.php" class="back-link">← Kembali ke Tabel</a>
        </form>
    </div>
</body>
</html>