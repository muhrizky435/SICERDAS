<?php
session_start();
require_once "../config/Koneksi.php";

class ScreeningController extends Koneksi
{
    public function __construct()
    {
        parent::__construct();
    }

    public function simpanHasil($data)
    {
        $sql = "INSERT INTO hasil_screening (id_user, skor_anxietas, skor_depresi, saran, tanggal) 
                VALUES (:id_user, :skor_anxietas, :skor_depresi, :saran, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id_user", $data['id_user']);
        $stmt->bindParam(":skor_anxietas", $data['skor_anxietas']);
        $stmt->bindParam(":skor_depresi", $data['skor_depresi']);
        $stmt->bindParam(":saran", $data['saran']);
        $stmt->execute();

        return $this->conn->lastInsertId();
    }
}

// Proses simpan hasil screening
if (isset($_POST['simpan_hasil'])) {
    $screening = new ScreeningController();

    $data = [
        'id_user'       => $_SESSION['id_user'] ?? null,
        'skor_anxietas' => intval($_POST['anxietas_score'] ?? 0),
        'skor_depresi'  => intval($_POST['depresi_score'] ?? 0),
        'saran'         => htmlspecialchars($_POST['saran'] ?? "")
    ];

    if (!$data['id_user']) {
        echo "error: ID user tidak ditemukan";
        exit;
    }

    $lastId = $screening->simpanHasil($data);

    if ($lastId) {
        echo "success";
    } else {
        echo "error: gagal menyimpan hasil screening";
    }
}
