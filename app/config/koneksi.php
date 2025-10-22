<?php
// config/Koneksi.php
class Koneksi {
    protected $conn;

    public function __construct() {
        $host = "localhost";
        $dbname = "sicerdas_db";
        $username = "root";
        $password = "";

        try {
            $this->conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            // Set error mode
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    public function getKoneksi() {
        return $this->conn;
    }
}
