<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Ujian Online</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-container {
            width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px 14px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 12px;
            border: none;
            background-color: #3b82f6;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #2563eb;
        }
        .footer-text {
            margin-top: 15px;
            text-align: center;
            color: #555;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login Ujian Online</h2>
    <form action="../controller/login_process.php" method="POST">
        <label>Username</label>
        <input type="text" name="username" required placeholder="Masukkan Username">

        <label>Password</label>
        <input type="password" name="password" required placeholder="Masukkan Password">

        <button type="submit" name="login">Login</button>
    </form>
    <div class="footer-text">
        Belum punya akun? <a href="register.php">Daftar disini</a>
    </div>
</div>

</body>
</html>
