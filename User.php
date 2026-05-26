<?php

class User {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function login($username, $password) {
        $username = mysqli_real_escape_string($this->db, $username);
        $query = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($this->db, $query);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            if (password_verify($password, $row['password'])) {
                $_SESSION["login"] = true;
                $_SESSION["role"] = $row["role"];
                $_SESSION["username"] = $row["username"];
                return true;
            }
        }
        return false;
    }

    public function register($username, $password, $role, $kode_rahasia) {
        if ($kode_rahasia !== "ASRAMA2026") { return "kode_salah"; }

        $username = strtolower(stripslashes($username));
        $username = mysqli_real_escape_string($this->db, $username);
        $password = mysqli_real_escape_string($this->db, $password);
        $role = mysqli_real_escape_string($this->db, $role);

        $cek_user = mysqli_query($this->db, "SELECT username FROM users WHERE username = '$username'");
        if (mysqli_fetch_assoc($cek_user)) { return "username_terdaftar"; }

        $password_acak = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users VALUES ('', '$username', '$password_acak', '$role')";
        
        if (mysqli_query($this->db, $query)) { return "sukses"; }
        return "gagal";
    }
}
?>