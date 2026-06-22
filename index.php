<?php
session_start();
require 'config.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

$error = false;

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = $conn->query("SELECT * FROM users WHERE username = '$username'");

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        // Cek kesesuaian password dengan hash bcrypt di database
        if (password_verify($password, $row["password"])) {
            // Set session
            $_SESSION["login"] = true;
            $_SESSION["username"] = $row["username"];
            
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Login</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        .login-box { display: inline-block; padding: 30px; border: 1px solid #ccc; border-radius: 10px; background-color: #f9f9f9; }
        input { padding: 10px; margin: 10px 0; width: 200px; }
        button { padding: 10px 20px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <h1 style="color: #dc3545;">Melayani dari INSTANCE: 1</h1>
    
    <div class="login-box">
        <h2>Login Sistem</h2>
        <?php if ($error) : ?>
            <p style="color: red; font-style: italic;">Username atau password salah!</p>
        <?php endif; ?>
        
        <form action="" method="post">
            <input type="text" name="username" placeholder="Username (admin)" required><br>
            <input type="password" name="password" placeholder="Password (password123)" required><br>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>