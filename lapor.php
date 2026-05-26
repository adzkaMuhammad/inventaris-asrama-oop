<?php
session_start();
require_once 'Database.php';
require_once 'Barang.php';
require_once 'AlatKebersihan.php';

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

$nama_asrama = $_GET["asrama"];
$dbObj = new Database();
$conn = $dbObj->getConnection();

$nama_asrama_clean = mysqli_real_escape_string($conn, $nama_asrama);
$query = "SELECT * FROM alat_kebersihan WHERE nama_asrama = '$nama_asrama_clean'";
$result = mysqli_query($conn, $query);
$daftar_alat = [];
while ($row = mysqli_fetch_assoc($result)) {
    $daftar_alat[] = $row;
}

if (isset($_POST["submit"])) {
    $hasil = AlatKebersihan::laporHilangAlat($conn, $_POST["id"], $_POST["jumlah_lapor"]);
    if ($hasil > 0) {
        echo "<script>alert('Laporan dicatat! Stok dikurangi.'); document.location.href = 'index.php';</script>";
    } elseif ($hasil == -1) {
        echo "<script>alert('Gagal! Jumlah hilang melebihi stok yang ada.');</script>";
    } elseif ($hasil == -2) {
        echo "<script>alert('Gagal! Input tidak boleh minus atau nol.');</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan.'); document.location.href = 'index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lapor Hilang - OOP</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; padding: 20px; margin: 0; }
        .form-box { max-width: 400px; margin: auto; background: white; padding: 25px; border-radius: 8px; border-top: 5px solid #f39c12; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        input, select, button { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #f39c12; color: white; border: none; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h3>Lapor Alat Hilang (OOP)</h3>
        <p>Asrama: <strong><?= htmlspecialchars($nama_asrama); ?></strong></p>
        <form action="" method="post">
            <label>Pilih Alat:</label>
            <select name="id" required>
                <option value="" disabled selected>-- Pilih Alat --</option>
                <?php foreach($daftar_alat as $alat) : ?>
                    <?php if($alat['jumlah_tersedia'] > 0) : ?>
                        <option value="<?= $alat['id']; ?>"><?= $alat['nama_alat']; ?> (Ada: <?= $alat['jumlah_tersedia']; ?>)</option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
            <label>Jumlah Hilang:</label>
            <input type="number" name="jumlah_lapor" required min="1">
            <button type="submit" name="submit">Simpan Laporan</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#7f8c8d; text-decoration:none; font-size:14px;">Kembali</a>
        </form>
    </div>
</body>
</html>