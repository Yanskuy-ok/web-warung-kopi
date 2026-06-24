<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SecangkirKopi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            /* Warna background tetap hangat (creamy coffee) */
            background-color: #fdfaf7; 
            color: #333;
        }

        /* --- TOPBAR (Nuansa Kopi Hitam) --- */
        .topbar {
            background-color: #3d2b1f; /* Cokelat kopi tua */
            color: #f3e5ab; /* Warna krem susu */
            padding: 15px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .logo-text {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        /* --- CONTENT AREA --- */
        .container {
            padding: 40px 10%;
        }

        .breadcrumb {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #8d6a43;
            display: flex;
            align-items: center;
        }

        /* --- WELCOME CARD (Gabungan Modern & Warm) --- */
        .welcome-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 40px;
            border-left: 8px solid #b6895b; /* Border samping khas brand kita */
            box-shadow: 0 10px 25px rgba(141, 106, 67, 0.1);
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi samar di pojok card agar tidak terlalu polos */
        .welcome-card::after {
            content: '☕';
            position: absolute;
            right: 20px;
            bottom: 10px;
            font-size: 80px;
            opacity: 0.05;
        }

        .welcome-card h1 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #3d2b1f;
        }

        .welcome-card p {
            color: #555;
            font-size: 18px;
            line-height: 1.6;
        }

        /* --- MENU NAVIGASI CEPAT --- */
        .quick-nav {
            margin-top: 30px;
            display: flex;
            gap: 15px;
        }

        .btn-nav {
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background-color: #b6895b;
            color: white;
            border: 1px solid #b6895b;
        }

        .btn-primary:hover {
            background-color: #8d6a43;
        }

        .btn-outline {
            background-color: transparent;
            color: #8d6a43;
            border: 2px solid #8d6a43;
        }

        .btn-outline:hover {
            background-color: #8d6a43;
            color: white;
        }

        .logout {
            color: #d9534f;
            font-size: 14px;
            margin-top: 20px;
            display: block;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="logo-text">Secangkir Kopi | Admin</div>
        <div style="font-size: 14px; opacity: 0.8;">Panel Kendali</div>
    </div>

    <div class="container">
        <div class="breadcrumb">
            <span style="margin-right: 8px;">☰</span> Beranda Dashboard
        </div>

        <div class="welcome-card">
            <h1>Hai <?= $_SESSION['admin']['namalengkap']; ?>,</h1>
            <p>Selamat datang kembali di sistem informasi <strong>SecangkirKopi</strong>. <br>
               Siap menyajikan menu terbaik untuk pelanggan hari ini?</p>
            
            <div class="quick-nav">
                <a href="produk.php" class="btn-nav btn-primary">Kelola Produk</a>
                <a href="../index.php" class="btn-nav btn-outline">Lihat Website</a>
            </div>
        </div>

        <a href="logout.php" class="logout" onclick="return confirm('Apakah Anda ingin keluar?')">Keluar dari Sistem</a>
    </div>

</body>
</html>