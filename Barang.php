<?php
class Barang {
    protected $id;
    protected $nama_alat;
    protected $jumlah_tersedia;
    protected $jumlah_hilang;

    public function __construct($nama_alat, $jumlah_tersedia, $jumlah_hilang = 0) {
        $this->nama_alat = $nama_alat;
        $this->jumlah_tersedia = (int)$jumlah_tersedia;
        $this->jumlah_hilang = (int)$jumlah_hilang;
    }

    public function getNamaAlat() { return $this->nama_alat; }
    public function getJumlahTersedia() { return $this->jumlah_tersedia; }
    public function getJumlahHilang() { return $this->jumlah_hilang; }

    
    public function setJumlahTersedia($jumlah) { 
        if($jumlah >= 0) { $this->jumlah_tersedia = (int)$jumlah; }
    }
    public function setJumlahHilang($jumlah) { 
        if($jumlah >= 0) { $this->jumlah_hilang = (int)$jumlah; }
    }
}
?>