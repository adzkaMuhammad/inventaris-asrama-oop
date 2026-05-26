<?php
session_start();
require_once 'Database.php';
require_once 'Barang.php';
require_once 'AlatKebersihan.php';

if (!isset($_SESSION["login"]) || $_SESSION["role"] != 'perwakilan') {
    header("Location: index.php");
    exit;
}

if (isset($_POST["submit"])) {
    $dbObj = new Database();
    $conn = $dbObj->getConnection();
    
    $berhasil = 0;
    $nama_asrama = $_POST["nama_asrama"];
    $perwakilan = $_POST["perwakilan"];
    $jadwal_cek = $_POST["jadwal_cek_berikutnya"];
    $total_alat = count($_POST["nama_alat"]);
    
    for ($i = 0; $i < $total_alat; $i++) {
        $data_item = [
            "nama_alat" => $_POST["nama_alat"][$i],
            "nama_asrama" => $nama_asrama,
            "perwakilan" => $perwakilan,
            "jumlah_tersedia" => $_POST["jumlah_tersedia"][$i],
            "jadwal_cek_berikutnya" => $jadwal_cek,
            "admin_input" => $_SESSION['username']
        ];
        
        // Polimorfisme & Instansiasi Objek Kelas Anak
        $alatObj = new AlatKebersihan($conn, $data_item);
        if ($alatObj->simpan()) {
            $berhasil++;
        }
    }

    if ($berhasil > 0) {
        echo "<script>alert('$berhasil jenis alat berhasil ditambahkan ke $nama_asrama!'); document.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Inventaris OOP</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; padding: 20px; margin: 0; }
        .box { max-width: 500px; margin: auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-top: 5px solid #3498db; }
        input, select, button { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #3498db; color: white; border: none; cursor: pointer; font-weight: bold; }
        .kotak-alat { background: #f9f9f9; padding: 15px; border: 1px solid #e3e3e3; border-radius: 5px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="box">
        <h3>Tambah Inventaris Asrama (OOP)</h3>
        <form action="" method="post">
            <label>Nama Asrama:</label>
            <input type="text" name="nama_asrama" required>
            
            <label>Nama Perwakilan:</label>
            <input type="text" name="perwakilan" required>
            
            <label>Jadwal Cek Berikutnya:</label>
            <input type="date" name="jadwal_cek_berikutnya" required>
            
            <hr style="margin-top:20px;">
            <label>Berapa jenis alat yang mau dimasukkan?</label>
            <input type="number" id="jumlah_input" min="1" max="10" value="1" style="width:70%; display:inline-block;">
            <button type="button" onclick="generateKolom()" style="width:26%; float:right; margin-top:8px;">Set Form</button>
            
            <div id="kumpulan_alat">
                <div class="kotak-alat">
                    <strong>Alat ke-1</strong>
                    <label style="display:block; margin-top:10px;">Nama Alat:</label>
                    <select name="nama_alat[]" required>
                        <option value="Sapu Lantai">Sapu Lantai</option>
                        <option value="Kain Pel">Kain Pel</option>
                        <option value="Serok Air">Serok Air</option>
                        <option value="Sikat WC">Sikat WC</option>
                        <option value="Tempat Sampah">Tempat Sampah</option>
                        <option value="Kemoceng">Kemoceng</option>
                    </select>
                    <label style="display:block;">Jumlah Stok Awal:</label>
                    <input type="number" name="jumlah_tersedia[]" required min="1">
                </div>
            </div>
            
            <button type="submit" name="submit" style="background-color: #27ae60; margin-top:20px;">Simpan Semua Data</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#7f8c8d; text-decoration:none; font-size:14px;">Batal & Kembali</a>
        </form>
    </div>

    <script>
        function generateKolom() {
            let jumlah = document.getElementById("jumlah_input").value;
            let container = document.getElementById("kumpulan_alat");
            container.innerHTML = ""; 
            for(let i = 1; i <= jumlah; i++) {
                container.innerHTML += `
                    <div class="kotak-alat">
                        <strong>Alat ke-${i}</strong>
                        <label style="display:block; margin-top:10px;">Nama Alat:</label>
                        <select name="nama_alat[]" required>
                            <option value="Sapu Lantai">Sapu Lantai</option>
                            <option value="Kain Pel">Kain Pel</option>
                            <option value="Serok Air">Serok Air</option>
                            <option value="Sikat WC">Sikat WC</option>
                            <option value="Tempat Sampah">Tempat Sampah</option>
                            <option value="Kemoceng">Kemoceng</option>
                        </select>
                        <label style="display:block;">Jumlah Stok Awal:</label>
                        <input type="number" name="jumlah_tersedia[]" required min="1">
                    </div>
                `;
            }
        }
    </script>
</body>
</html>