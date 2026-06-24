<?php
include "../config/database.php";
$q = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk - SecangkirKopi</title>
    <style>
        body { 
            background: #fdfaf7; /* Warna cream hangat sesuai dashboard */
            color: #333; 
            font-family: 'Segoe UI', sans-serif; 
            padding: 40px; 
        }
        .container { max-width: 1000px; margin: auto; }
        
        /* Header & Navigasi */
        .header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #8d6a43;
            padding-bottom: 15px;
        }
        
        h2 { color: #3d2b1f; margin: 0; letter-spacing: 1px; }

        /* Tombol-tombol */
        .btn-group { display: flex; gap: 10px; }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
            font-size: 14px;
        }

        .btn-back { 
            background: transparent; 
            color: #8d6a43; 
            border: 2px solid #8d6a43;
        }
        
        .btn-back:hover { background: #8d6a43; color: white; }

        .btn-tambah { 
            background: #b6895b; 
            color: #fff; 
            border: 2px solid #b6895b;
        }
        
        .btn-tambah:hover { background: #8d6a43; border-color: #8d6a43; }

        /* Tabel Style */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: #fff; 
            border-radius: 10px; 
            overflow: hidden; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        th { background: #3d2b1f; color: #f3e5ab; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        tr:hover { background: #f9f4f0; }
        
        .img-prod { border-radius: 8px; object-fit: cover; border: 1px solid #ddd; }
        
        .btn-edit { color: #b6895b; text-decoration: none; margin-right: 15px; font-weight: bold; }
        .btn-hapus { color: #d9534f; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-area">
            <h2>Daftar Menu <span>Kopi</span></h2>
            <div class="btn-group">
                <a href="dashboard.php" class="btn btn-back">← Dashboard</a>
                <a href="produk_tambah.php" class="btn btn-tambah">+ Tambah Produk</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($p = mysqli_fetch_assoc($q)): ?>
                <tr>
                    <td width="100">
                        <img src="../img/products/<?= $p['foto']; ?>" width="70" height="70" class="img-prod">
                    </td>
                    <td>
                        <strong><?= $p['namaproduk']; ?></strong><br>
                        <small style="color: #888;"><?= substr($p['deskripsi'], 0, 50); ?>...</small>
                    </td>
                    <td>Rp <?= number_format($p['hargaproduk'], 0, ',', '.'); ?></td>
                    <td align="center">
                        <a href="produk_edit.php?id=<?= $p['idproduk']; ?>" class="btn-edit">Edit</a>
                        <a href="produk_hapus.php?id=<?= $p['idproduk']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>