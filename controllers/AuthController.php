<?php
include_once 'koneksi.php';
include_once 'models/User.php';

class AuthController {
    private $user;

    public function __construct($conn) {
        $this->user = new User($conn);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function showLogin() {
        include 'views/auth/login.php';
    }

    public function showRegister() {
        include 'views/auth/register.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            $user = $this->user->login($username, $password);

            if ($user) {
                $_SESSION['user'] = $user;
                header('Location: index.php?action=data_warga');
                exit;
            } else {
                $error = "Username atau password salah!";
                include 'views/auth/login.php';
            }
        } else {
            $this->showLogin();
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            $confirm  = trim($_POST['confirm']);

            if ($password !== $confirm) {
                $error = "Konfirmasi password tidak cocok!";
                include 'views/auth/register.php';
                return;
            }

            $existingUser = $this->user->findByUsername($username);
            if ($existingUser) {
                $error = "Username sudah terdaftar, silakan pilih yang lain!";
                include 'views/auth/register.php';
                return;
            }

            if ($this->user->register($username, $password)) {
                header('Location: index.php?action=login');
                exit;
            } else {
                $error = "Registrasi gagal! Coba lagi.";
                include 'views/auth/register.php';
            }
        } else {
            $this->showRegister();
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();

        header('Location: index.php?action=login');
        exit;
    }
}
?>
