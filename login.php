<?php
session_start();
require_once 'Database.php';
require_once 'User.php';

$dbObj = new Database();
$conn = $dbObj->getConnection();
$userObj = new User($conn);

if (isset($_COOKIE['login']) && $_COOKIE['login'] == 'true') {
    $_SESSION["login"] = true;
    $_SESSION["role"] = $_COOKIE['role'];
    $_SESSION["username"] = $_COOKIE['username'];
}

if (isset($_SESSION["login"])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST["login"])) {
    if ($userObj->login($_POST["username"], $_POST["password"])) {
        if (isset($_POST["remember"])) {
            setcookie('login', 'true', time() + 604800);
            setcookie('role', $_SESSION["role"], time() + 604800);
            setcookie('username', $_SESSION["username"], time() + 604800);
        }
        header("Location: index.php");
        exit;
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem OOP</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; padding: 50px; margin: 0; }
        .box { max-width: 350px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-top: 5px solid #27ae60; }
        input[type="text"], input[type="password"], button { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #27ae60; color: white; border: none; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2 style="text-align: center; color: #2c3e50;">Login Asrama</h2>
        <?php if(isset($error)) : ?>
            <p style="color: red; font-style: italic; text-align: center;">Username / Password salah!</p>
        <?php endif; ?>
        <form action="" method="post">
            <label>Username:</label>
            <input type="text" name="username" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <div>
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ingat Saya</label>
            </div>
            <button type="submit" name="login">Masuk</button>
            <p style="text-align: center; font-size: 13px;"><a href="register.php" style="color: #3498db; text-decoration: none;">Belum punya akun? Daftar</a></p>
        </form>
    </div>
</body>
</html>