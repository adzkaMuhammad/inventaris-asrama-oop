<?php
session_start();
require_once 'Database.php';
require_once 'Barang.php';
require_once 'AlatKebersihan.php';

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

$dbObj = new Database();
$conn = $dbObj->getConnection();

$role = $_SESSION["role"];
$username_login = $_SESSION["username"];

if (isset($_GET['hapus_asrama'])) {
    if (AlatKebersihan::hapusPerAsrama($conn, $_GET['hapus_asrama'])) {
        echo "<script>alert('Seluruh data asrama berhasil dihapus!'); document.location.href = 'index.php';</script>";
    }
}

if (isset($_GET['cek_asrama'])) {
    if (AlatKebersihan::tandaiCekAsrama($conn, $_GET['cek_asrama'])) {
        echo "<script>alert('Berhasil! Tanggal diperbarui & jadwal diperpanjang 7 hari.'); document.location.href = 'index.php';</script>";
    }
}

$semua_alat = AlatKebersihan::ambilSemua($conn);

function cekJadwalPengingat($tanggal_target) {
    $hari_ini = date('Y-m-d');
    if ($hari_ini >= $tanggal_target) {
        return "<span style='color: white; background-color: #e74c3c; padding: 4px 8px; border-radius: 4px; font-size: 12px;'>Waktunya Cek!</span>";
    }
    return "<span style='color: #27ae60; font-weight: bold;'>Aman</span>";
}

$data_asrama = [];
foreach ($semua_alat as $alat) {
    $nama = $alat['nama_asrama'];
    if (!isset($data_asrama[$nama])) {
        $data_asrama[$nama] = [
            'nama_asrama' => $alat['nama_asrama'],
            'perwakilan' => $alat['perwakilan'],
            'terakhir_dicek' => $alat['terakhir_dicek'],
            'jadwal_cek_berikutnya' => $alat['jadwal_cek_berikutnya'],
            'admin_input' => $alat['admin_input'] ?? '-',
            'alat_tersedia' => "",
            'alat_hilang' => ""
        ];
    }
    $data_asrama[$nama]['alat_tersedia'] .= "• " . $alat['nama_alat'] . " = <strong>" . $alat['jumlah_tersedia'] . "</strong><br>";
    $data_asrama[$nama]['alat_hilang'] .= "• " . $alat['nama_alat'] . " = " . $alat['jumlah_hilang'] . "<br>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Asrama OOP</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background-color: #f4f6f9; color: #333; padding: 20px; margin: 0; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); overflow-x: auto; }
        h2 { text-align: center; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; min-width: 850px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; vertical-align: top; }
        th { background-color: #34495e; color: white; }
        .btn { padding: 8px 12px; text-decoration: none; border-radius: 4px; color: white; display: inline-block; font-size: 13px; margin: 2px; font-weight: bold; }
        .btn-tambah { background-color: #3498db; margin-bottom: 15px; }
        .btn-cek { background-color: #27ae60; display: block; margin-bottom: 5px; }
        .btn-lapor { background-color: #f39c12; display: block; margin-bottom: 5px; }
        .btn-hapus { background-color: #e74c3c; display: block; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Data Alat Kebersihan Asrama (Versi OOP)</h2>
        <p style="text-align: center; color: #7f8c8d;">Selamat datang, <strong><?= $username_login; ?></strong> (Status: <?= ucfirst($role); ?>) | <a href="logout.php" style="color: #e74c3c; font-weight: bold; text-decoration: none;">Logout</a></p>
        
        <?php if ($role == 'perwakilan') : ?>
            <a href="tambah.php" class="btn btn-tambah">+ Tambah Alat Baru</a>
        <?php endif; ?>
        
        <table>
            <tr>
                <th>No</th>
                <th>Asrama</th>
                <th>Perwakilan</th>
                <th>Nama Alat & Tersedia</th>
                <th>Hilang</th>
                <th>Cek Terakhir</th>
                <th>Status Jadwal</th>
                <th>Input Oleh</th>
                <?php if ($role == 'perwakilan') : ?>
                    <th>Aksi</th>
                <?php endif; ?>
            </tr>
            <?php $i = 1; foreach ($data_asrama as $asrama) : ?>
            <tr>
                <td><?= $i; ?></td>
                <td><strong><?= $asrama["nama_asrama"]; ?></strong></td>
                <td><?= $asrama["perwakilan"]; ?></td>
                <td style="text-align: left; line-height: 1.6; white-space: nowrap;"><?= $asrama["alat_tersedia"]; ?></td>
                <td style="text-align: left; line-height: 1.6; white-space: nowrap; color: #e74c3c;"><?= $asrama["alat_hilang"]; ?></td>
                <td><?= $asrama["terakhir_dicek"]; ?></td>
                <td><?= cekJadwalPengingat($asrama["jadwal_cek_berikutnya"]); ?></td>
                <td><small><?= $asrama["admin_input"]; ?></small></td>
                
                <?php if ($role == 'perwakilan') : ?>
                <td>
                    <a href="index.php?cek_asrama=<?= urlencode($asrama["nama_asrama"]); ?>" class="btn btn-cek" onclick="return confirm('Tandai asrama ini sudah dicek?');">✔ Sudah Dicek</a>
                    <a href="lapor.php?asrama=<?= urlencode($asrama["nama_asrama"]); ?>" class="btn btn-lapor">Lapor</a>
                    <a href="index.php?hapus_asrama=<?= urlencode($asrama["nama_asrama"]); ?>" class="btn btn-hapus" onclick="return confirm('Hapus SELURUH data di <?= $asrama["nama_asrama"]; ?>?');">Hapus</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php $i++; endforeach; ?>
        </table>
    </div>
</body>
</html>