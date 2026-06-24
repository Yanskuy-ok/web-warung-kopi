<?php
session_start();
include "../config/database.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($q);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin'] = $user;
        header("Location: dashboard.php");
    } else {
        $error = "Login gagal! Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SecangkirKopi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            /* Menggunakan background gelap dengan overlay agar teks terbaca */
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

        .login-container {
            background: rgba(26, 26, 26, 0.9);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border: 1px solid #8d6a43;
        }

        .login-container h2 {
            margin-bottom: 30px;
            color: #fff;
            font-size: 2rem;
            letter-spacing: 2px;
        }

        .login-container h2 span {
            color: #b6895b; /* Warna cokelat sesuai brand */
        }

        .input-group {
            margin-bottom: 20px;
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
            background: #b6895b; /* Warna cokelat tombol di gambar */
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

        .error-msg {
            color: #ff4d4d;
            margin-bottom: 15px;
            font-size: 14px;
        }

        p {
            margin-top: 20px;
            font-size: 14px;
            color: #ccc;
        }

        a {
            color: #b6895b;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2><span>Login</span></h2>
    
    <?php if(isset($error)) echo "<p class='error-msg'>$error</p>"; ?>

    <form method="post">
        <div class="input-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button name="login">Masuk Sekarang</button>
    </form>

    <p>
        Belum punya akun? 
        <a href="register.php">Daftar di sini</a>
    </p>
</div>

</body>
</html>