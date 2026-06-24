<?php
include "../config/database.php";
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM produk WHERE idproduk='$id'");
$p = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - SecangkirKopi</title>
    <style>
        body { 
            background: #121212; 
            color: #fff; 
            font-family: 'Segoe UI', sans-serif; 
            display: flex; 
            justify-content: center; 
            padding: 40px 20px; 
        }

        .form-card { 
            background: #1e1e1e; 
            padding: 30px; 
            border-radius: 12px; 
            width: 100%;
            max-width: 500px; 
            border: 1px solid #8d6a43;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h2 { 
            color: #b6895b; 
            text-align: center; 
            margin-bottom: 25px; 
            letter-spacing: 1px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #b6895b;
            font-size: 14px;
            font-weight: bold;
        }

        input[type="text"], 
        input[type="number"], 
        textarea { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 20px; 
            background: #2a2a2a; 
            border: 1px solid #444; 
            color: #fff; 
            border-radius: 6px; 
            box-sizing: border-box;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            border-color: #b6895b;
            outline: none;
            background: #333;
        }

        .current-photo {
            background: #2a2a2a;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
            text-align: center;
            border: 1px dashed #555;
        }

        .current-photo img {
            border-radius: 4px;
            border: 2px solid #b6895b;
        }

        .file-input {
            margin-bottom: 25px;
            font-size: 13px;
            color: #888;
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }

        button { 
            flex: 2;
            padding: 12px; 
            background: #b6895b; 
            border: none; 
            color: #fff; 
            font-weight: bold; 
            cursor: pointer; 
            border-radius: 6px; 
            transition: 0.3s;
        }

        button:hover {
            background: #8d6a43;
        }

        .btn-cancel {
            flex: 1;
            background: #444;
            text-decoration: none;
            color: #fff;
            text-align: center;
            line-height: 45px; /* Menyesuaikan tinggi dengan button */
            border-radius: 6px;
            font-size: 14px;
        }

        .btn-cancel:hover {
            background: #555;
        }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Edit Data Produk</h2>
    
    <form action="produk_update.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="idproduk" value="<?= $p['idproduk']; ?>">
        <input type="hidden" name="foto_lama" value="<?= $p['foto']; ?>">

        <label>Nama Produk</label>
        <input type="text" name="namaproduk" value="<?= $p['namaproduk']; ?>" required>

        <label>Harga (Rp)</label>
        <input type="number" name="hargaproduk" value="<?= $p['hargaproduk']; ?>" required>

        <label>Deskripsi Produk</label>
        <textarea name="deskripsi" rows="4" required><?= $p['deskripsi']; ?></textarea>

        <label>Foto Saat Ini</label>
        <div class="current-photo">
            <img src="../img/products/<?= $p['foto']; ?>" width="120" alt="Produk">
            <p style="font-size: 11px; color: #888; margin-top: 5px;"><?= $p['foto']; ?></p>
        </div>

        <label>Ganti Foto (Opsional)</label>
        <input type="file" name="foto" class="file-input">

        <div class="btn-group">
            <a href="produk.php" class="btn-cancel">Batal</a>
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>
</div>

</body>
</html>