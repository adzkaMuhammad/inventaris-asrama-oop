<?php
require_once 'Barang.php';


class AlatKebersihan extends Barang {
    private $nama_asrama;
    private $perwakilan;
    private $terakhir_dicek;
    private $jadwal_cek_berikutnya;
    private $admin_input;
    private $db;

    
    public function __construct($dbConnection, $data = null) {
        $this->db = $dbConnection;
        if ($data) {
            parent::__construct($data['nama_alat'], $data['jumlah_tersedia'], $data['jumlah_hilang'] ?? 0);
            
            $this->nama_asrama = htmlspecialchars($data['nama_asrama']);
            $this->perwakilan = htmlspecialchars($data['perwakilan']);
            $this->terakhir_dicek = $data['terakhir_dicek'] ?? date('Y-m-d');
            $this->jadwal_cek_berikutnya = htmlspecialchars($data['jadwal_cek_berikutnya']);
            $this->admin_input = $data['admin_input'] ?? $_SESSION['username'];
        }
    }

    public function simpan() {
        $query = "INSERT INTO alat_kebersihan VALUES (
            '', 
            '{$this->nama_alat}', 
            '{$this->nama_asrama}', 
            '{$this->perwakilan}', 
            {$this->jumlah_tersedia}, 
            {$this->jumlah_hilang}, 
            '{$this->terakhir_dicek}', 
            '{$this->jadwal_cek_berikutnya}', 
            '{$this->admin_input}'
        )";
        return mysqli_query($this->db, $query);
    }

    public static function ambilSemua($dbConnection) {
        $query = "SELECT * FROM alat_kebersihan ORDER BY nama_asrama ASC";
        $result = mysqli_query($dbConnection, $query);
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public static function hapusPerAsrama($dbConnection, $nama_asrama) {
        $nama_asrama = mysqli_real_escape_string($dbConnection, $nama_asrama);
        $query = "DELETE FROM alat_kebersihan WHERE nama_asrama = '$nama_asrama'";
        return mysqli_query($dbConnection, $query);
    }

    public static function tandaiCekAsrama($dbConnection, $nama_asrama) {
        $nama_asrama = mysqli_real_escape_string($dbConnection, $nama_asrama);
        $terakhir_dicek = date('Y-m-d');
        $jadwal_berikutnya = date('Y-m-d', strtotime('+7 days'));
        $query = "UPDATE alat_kebersihan SET terakhir_dicek = '$terakhir_dicek', jadwal_cek_berikutnya = '$jadwal_berikutnya' WHERE nama_asrama = '$nama_asrama'";
        return mysqli_query($dbConnection, $query);
    }

    public static function laporHilangAlat($dbConnection, $id, $jumlah_lapor) {
        $id = (int)$id;
        $jumlah_lapor = (int)$jumlah_lapor;
        if ($jumlah_lapor <= 0) return -2; 

        $query = "SELECT * FROM alat_kebersihan WHERE id = $id";
        $res = mysqli_query($dbConnection, $query);
        $alat = mysqli_fetch_assoc($res);

        if (!$alat || $jumlah_lapor > $alat['jumlah_tersedia']) return -1; 

        $sisa_tersedia = $alat['jumlah_tersedia'] - $jumlah_lapor;
        $total_hilang = $alat['jumlah_hilang'] + $jumlah_lapor;
        $terakhir_dicek = date('Y-m-d');

        $updateQuery = "UPDATE alat_kebersihan SET jumlah_tersedia = $sisa_tersedia, jumlah_hilang = $total_hilang, terakhir_dicek = '$terakhir_dicek' WHERE id = $id";
        return mysqli_query($dbConnection, $updateQuery);
    }
}
?>