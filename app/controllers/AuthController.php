<?php
session_start();
require_once "../config/Koneksi.php";

class AuthController extends Koneksi
{

    // LOGIN

    public function login($username, $password)
    {
        $sql = "SELECT * FROM users WHERE username = :username";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":username" => $username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Jika status pending
            if ($user['role'] === 'admin' && $user['status'] === 'pending') {
                $_SESSION['toast'] = [
                    'type' => 'warning',
                    'message' => 'Akun Anda masih menunggu persetujuan dari Super Admin.'
                ];
                header("Location: /sicerdas/app/view/page/auth/login.php");
                exit;
            }

            // Jika akun ditolak
            if ($user['status'] === 'rejected') {
                $_SESSION['toast'] = [
                    'type' => 'error',
                    'message' => 'Akun Anda telah ditolak oleh Super Admin.'
                ];
                header("Location: /sicerdas/app/view/page/auth/login.php");
                exit;
            }

            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['nama'] = $user['username'];

                $_SESSION['toast'] = [
                    'type' => 'success',
                    'message' => 'Login berhasil, selamat datang ' . $_SESSION['nama'] . '!'
                ];

                // Simpan halaman tujuan redirect setelah toast tampil
                if ($user['role'] === 'super-admin') {
                    $_SESSION['redirect_after_toast'] = '/sicerdas/app/view/page/user/dashboard.php';
                } elseif ($user['role'] === 'admin') {
                    $_SESSION['redirect_after_toast'] = '/sicerdas/app/view/page/user/dashboard.php';
                } else {
                    $_SESSION['redirect_after_toast'] = '/sicerdas/app/view/page/user/dashboard.php';
                }

                header("Location: /sicerdas/app/view/page/auth/login.php");
                exit;
            }
        }

        // Jika gagal login
        $_SESSION['toast'] = [
            'type' => 'error',
            'message' => 'Login gagal, username atau password salah!'
        ];
        $_SESSION['redirect_after_toast'] = '/sicerdas/app/view/page/auth/login.php';
        header("Location: /sicerdas/app/view/page/auth/login.php");
        exit;
    }


    // REGISTER
    public function register($username, $password, $role)
    {
        // Cek username sudah ada
        $check = $this->conn->prepare("SELECT * FROM users WHERE username = :username");
        $check->execute([":username" => $username]);

        if ($check->fetch()) {
            $_SESSION['toast'] = [
                'type' => 'error',
                'message' => 'Username sudah digunakan!'
            ];
            header("Location: /sicerdas/app/view/page/auth/register.php");
            exit;
        }

        // Tentukan status akun
        $status = ($role === 'admin') ? 'pending' : 'active';

        // Hash password dan simpan data
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (username, password, role, status) VALUES (:username, :password, :role, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ":username" => $username,
            ":password" => $hashed,
            ":role" => $role,
            ":status" => $status
        ]);

        // Tampilkan pesan berbeda untuk admin & user
        if ($role === 'admin') {
            $_SESSION['toast'] = [
                'type' => 'info',
                'message' => 'Pendaftaran berhasil! Akun Anda akan diaktifkan setelah disetujui oleh Super Admin.'
            ];
        } else {
            $_SESSION['toast'] = [
                'type' => 'success',
                'message' => 'Registrasi berhasil! Silakan login.'
            ];
        }

        header("Location: /sicerdas/app/view/page/auth/login.php");
        exit;
    }


    // LOGOUT
    public function logout()
    {
        session_destroy();
        header("Location: ../../index.php");
        exit;
    }
}

// HANDLER FORM
$auth = new AuthController();

if (isset($_POST['login'])) {
    $auth->login($_POST['username'], $_POST['password']);
}

if (isset($_POST['register'])) {
    $auth->register($_POST['username'], $_POST['password'], $_POST['role']);
}

if (isset($_GET['logout'])) {
    $auth->logout();
}
