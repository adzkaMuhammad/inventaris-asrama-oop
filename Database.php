<?php
class Database {

    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "db_asrama";
    protected $conn;

    public function __construct() {
        $this->conn = mysqli_connect($this->host, $this->user, $this->pass, $this->db);
        if (!$this->conn) {
            die("Koneksi ke database gagal: " . mysqli_connect_error());
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>