<?php
include "../config/database.php";

if (isset($_POST['daftar'])) {
    $name = mysqli_real_escape_string($conn, $_POST['namalengkap']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (namalengkap, username, password, created_at) VALUES ('$name', '$username', '$password', NOW())";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pendaftaran Berhasil!'); window.location='login.php';</script>";
    } else {
        $error = "Pendaftaran gagal, silakan coba lagi.";
    }
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin - SecangkirKopi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); 
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .register-container {
            background: rgba(26, 26, 26, 0.9);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border: 1px solid #8d6a43;
        }

        .register-container h2 {
            margin-bottom: 10px;
            color: #fff;
            font-size: 1.8rem;
            letter-spacing: 2px;
        }

        .register-container p.subtitle {
            color: #b6895b;
            margin-bottom: 30px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            background: #333;
            border: 1px solid #444;
            outline: none;
            color: white;
            border-radius: 5px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #b6895b;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #b6895b;
            border: none;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            background: #8d6a43;
            transform: translateY(-2px);
        }

        .footer-text {
            margin-top: 20px;
            font-size: 14px;
            color: #ccc;
        }

        .footer-text a {
            color: #b6895b;
            text-decoration: none;
            font-weight: bold;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>Buat Akun</h2>
    <p class="subtitle">Admin SecangkirKopi</p>
    
    <form method="post">
        <div class="input-group">
            <input type="text" name="namalengkap" placeholder="Nama Lengkap" required>
        </div>
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button name="daftar">Daftar Sekarang</button>
    </form>

    <p class="footer-text">
        Sudah punya akun? 
        <a href="login.php">Login di sini</a>
    </p>
</div>

</body>
</html>