<?php
require_once 'Database.php';
require_once 'User.php';

if (isset($_POST["register"])) {
    $dbObj = new Database();
    $conn = $dbObj->getConnection();
    $userObj = new User($conn);

    $status = $userObj->register($_POST["username"], $_POST["password"], $_POST["role"], $_POST["kode_rahasia"]);

    if ($status === "sukses") {
        echo "<script>alert('Akun berhasil dibuat! Silakan Login.'); document.location.href = 'login.php';</script>";
    } elseif ($status === "kode_salah") {
        echo "<script>alert('Pendaftaran Gagal! Kode Rahasia Asrama salah.');</script>";
    } elseif ($status === "username_terdaftar") {
        echo "<script>alert('Username sudah terdaftar!');</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan dalam pendaftaran.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Asrama</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; padding: 50px; margin: 0; }
        .box { max-width: 350px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-top: 5px solid #3498db; }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #3498db; color: white; border: none; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2 style="text-align: center; color: #2c3e50;">Buat Akun Asrama</h2>
        <form action="" method="post">
            <label>Username:</label>
            <input type="text" name="username" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <label>Sebagai:</label>
            <select name="role" required>
                <option value="perwakilan">Perwakilan (Bisa Edit Data)</option>
                <option value="pengamat">Pengamat (Hanya Melihat)</option>
            </select>
            <label style="color: #e74c3c; font-weight: bold;">Kode Rahasia Asrama:</label>
            <input type="password" name="kode_rahasia" placeholder="Masukkan PIN dari pengurus" required>
            <button type="submit" name="register">Daftar</button>
            <p style="text-align: center; font-size: 13px;"><a href="login.php" style="color: #7f8c8d; text-decoration: none;">Sudah punya akun? Login</a></p>
        </form>
    </div>
</body>
</html>