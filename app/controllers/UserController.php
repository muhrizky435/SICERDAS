<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/koneksi.php";

class UserController extends Koneksi
{
    public function simpanData($data)
    {
        if (!isset($_SESSION['id_user'])) {
            throw new Exception("User belum login, tidak bisa simpan data");
        }

        $id_user = $_SESSION['id_user'];
        $nama = $data['nama'];
        $umur = $data['umur'];
        $jk = $data['jenis_kelamin'];
        $sekolah = $data['sekolah'];
        $kelas = $data['kelas'];
        $tgl = date("Y-m-d H:i:s");
        $tgl_deteksi = date("Y-m-d");
        $hp = $data['no_hp'];
        $alamat = $data['alamat'];

        // Validasi apakah user sudah input dalam 7 hari terakhir
        $cek = $this->conn->prepare("
            SELECT created_at 
            FROM data_user 
            WHERE id_user = :id_user 
            ORDER BY created_at DESC 
            LIMIT 1
        ");
        $cek->bindParam(":id_user", $id_user);
        $cek->execute();
        $lastData = $cek->fetch(PDO::FETCH_ASSOC);

        if ($lastData) {
            $lastDate = new DateTime($lastData['created_at']);
            $now = new DateTime();
            $diff = $lastDate->diff($now)->days;

            if ($diff < 7) {
                $_SESSION['error_message'] = "Anda sudah mengisi data, silakan coba lagi setelah " . (7 - $diff) . " hari.";
                header("Location: ../view/page/user/input_data.php");
                exit();
            }
        }

        // Insert data user / pasien baru
        $sql = "INSERT INTO data_user (id_user, nama, umur, jenis_kelamin, sekolah, kelas, no_hp, alamat, tgl_deteksi, created_at) 
                VALUES (:id_user, :nama, :umur, :jk, :sekolah, :kelas, :hp, :alamat, :tgl_deteksi, :tgl)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id_user", $id_user);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":umur", $umur);
        $stmt->bindParam(":jk", $jk);
        $stmt->bindParam(":sekolah", $sekolah);
        $stmt->bindParam(":kelas", $kelas);
        $stmt->bindParam(":hp", $hp);
        $stmt->bindParam(":alamat", $alamat);
        $stmt->bindParam(":tgl_deteksi", $tgl_deteksi);
        $stmt->bindParam(":tgl", $tgl);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getAllScreening()
    {
        $sql = "SELECT du.nama, du.umur, du.jenis_kelamin, du.sekolah, 
                   hs.skor_anxietas, hs.skor_depresi, hs.saran, hs.tanggal, hs.id_hasil
            FROM data_user du
            JOIN (
                SELECT id_hasil, id_user, skor_anxietas, skor_depresi, saran, tanggal
                FROM hasil_screening
                WHERE (id_user, tanggal) IN (
                    SELECT id_user, MAX(tanggal)
                    FROM hasil_screening
                    GROUP BY id_user
                )
            ) hs ON du.id_user = hs.id_user
            ORDER BY hs.tanggal DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDetail($id)
    {
        $sql = "SELECT du.*, hs.skor_anxietas, hs.skor_depresi, hs.saran, hs.tanggal
            FROM data_user du 
            JOIN hasil_screening hs ON du.id_user = hs.id_user
            WHERE hs.id_hasil = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateData($data)
    {
        $sql1 = "UPDATE data_user 
             SET nama = :nama, umur = :umur, jenis_kelamin = :jk, sekolah = :sekolah, kelas = :kelas 
             WHERE id_user = :id_user";
        $stmt1 = $this->conn->prepare($sql1);
        $stmt1->execute([
            ':nama' => $data['nama'],
            ':umur' => $data['umur'],
            ':jk' => $data['jenis_kelamin'],
            ':sekolah' => $data['sekolah'],
            ':kelas' => $data['kelas'],
            ':id_user' => $data['id_user']
        ]);

        $sql2 = "UPDATE hasil_screening 
             SET skor_anxietas = :anxietas, skor_depresi = :depresi, saran = :saran 
             WHERE id_hasil = :id_hasil";
        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->execute([
            ':anxietas' => $data['skor_anxietas'],
            ':depresi' => $data['skor_depresi'],
            ':saran' => $data['saran'],
            ':id_hasil' => $data['id_hasil']
        ]);
    }

    public function deleteData($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM hasil_screening WHERE id_hasil = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Function Profile
    public function getUserById($id_user)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id_user = :id");
        $stmt->execute([':id' => $id_user]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($data)
    {
        $stmt = $this->conn->prepare("
            UPDATE users 
            SET username = :username, role = :role 
            WHERE id_user = :id_user
        ");

        return $stmt->execute([
            ':username' => $data['username'],
            ':role' => $data['role'],
            ':id_user' => $data['id_user']
        ]);
    }

    public function updatePassword($id_user, $old_password, $new_password)
    {
        // Ambil password lama
        $stmt = $this->conn->prepare("SELECT password FROM users WHERE id_user = :id");
        $stmt->execute([':id' => $id_user]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($old_password, $user['password'])) {
            return ['success' => false, 'message' => 'Password lama salah!'];
        }

        // Update password baru
        $new_hashed = password_hash($new_password, PASSWORD_BCRYPT);
        $update = $this->conn->prepare("UPDATE users SET password = :pw WHERE id_user = :id");
        $update->execute([':pw' => $new_hashed, ':id' => $id_user]);

        return ['success' => true, 'message' => 'Password berhasil diperbarui.'];
    }

    // Fungsi Persetujuan Daftar Admin Oleh Super-admin
    public function getPendingAdmins()
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE role = 'admin' AND status = 'pending'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function approveAdmin($id_user)
    {
        $stmt = $this->conn->prepare("UPDATE users SET status = 'active' WHERE id_user = :id");
        return $stmt->execute([':id' => $id_user]);
    }

    public function rejectAdmin($id_user)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id_user = :id");
        return $stmt->execute([':id' => $id_user]);
    }
}

// Proses form
if (isset($_POST['simpan_data'])) {
    try {
        $user = new UserController();
        if ($user->simpanData($_POST)) {
            header("Location: ../view/page/user/screening.php");
            exit;
        } else {
            echo "Gagal simpan data anak";
        }
    } catch (Exception $e) {
        echo "<div style='color: red; font-weight: bold; text-align: center; margin-top: 20px;'>"
            . $e->getMessage() . "</div>";
    }
}

// Handle AJAX Approve/Reject tanpa reload
if (isset($_POST['ajax_action']) && isset($_POST['id_user'])) {
    header('Content-Type: application/json');

    $user = new UserController();
    $id = $_POST['id_user'];
    $action = $_POST['ajax_action'];

    if ($action === 'approve') {
        $success = $user->approveAdmin($id);
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Admin berhasil disetujui!' : 'Gagal menyetujui admin.'
        ]);
        exit;
    }

    if ($action === 'reject') {
        $success = $user->rejectAdmin($id);
        echo json_encode([
            'success' => $success,
            'message' => $success ? 'Admin ditolak dan dihapus dari database!' : 'Gagal menolak admin.'
        ]);
        exit;
    }
}

