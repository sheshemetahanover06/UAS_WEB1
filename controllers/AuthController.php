<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/user.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['email'] ?? ''; // Input name="email" tapi isinya username
            $password = $_POST['password'] ?? '';
            
            $user = $this->userModel->findByEmail($username);
            
            // Password PLAIN TEXT sesuai database Anda
            if ($user && $password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['username']; // Simpan username
                $_SESSION['user_role'] = $user['role'];
                
                header('Location: index.php?action=dashboard');
                exit();
            } else {
                $error = "Username atau password salah!";
                require_once __DIR__ . '/../views/auth/login.php';
            }
        } else {
            require_once __DIR__ . '/../views/auth/login.php';
        }
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['name'] ?? ''; // Input name="name" tapi isinya username
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            if ($password !== $confirm_password) {
                $error = "Password tidak cocok!";
                require_once __DIR__ . '/../views/auth/register.php';
                return;
            }
            
            if ($this->userModel->findByEmail($username)) {
                $error = "Username sudah terdaftar!";
                require_once __DIR__ . '/../views/auth/register.php';
                return;
            }
            
            $data = [
                'username' => $username,
                'password' => $password, // Simpan plain text
                'role' => 'user'
            ];
            
            if ($this->userModel->create($data)) {
                $_SESSION['success'] = "Registrasi berhasil! Silakan login.";
                header('Location: index.php?action=login');
                exit();
            } else {
                $error = "Gagal melakukan registrasi!";
                require_once __DIR__ . '/../views/auth/register.php';
            }
        } else {
            require_once __DIR__ . '/../views/auth/register.php';
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: index.php?action=login');
        exit();
    }
}
?>