<?php
require_once 'models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        global $pdo;
        $this->userModel = new User();
    }

    public function login() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->userModel->findByEmail($email);
            if($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];
                if($user['role'] == 'admin') {
                    header('Location: /university_admission/dashboard/admin');
                } else {
                    header('Location: /university_admission/dashboard/candidate');
                }
                exit;
            } else {
                $error = "Email atau password salah.";
                require 'views/auth/login.php';
            }
        } else {
            require 'views/auth/login.php';
        }
    }

    public function register() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = 'candidate';

            $existing = $this->userModel->findByEmail($email);
            if($existing) {
                $error = "Email sudah terdaftar.";
                require 'views/auth/register.php';
                return;
            }

            $userId = $this->userModel->create($name, $email, $password, $role);
            if($userId) {
                $_SESSION['user'] = [
                    'id' => $userId,
                    'name' => $name,
                    'email' => $email,
                    'role' => $role
                ];
                header('Location: /university_admission/dashboard/candidate');
                exit;
            } else {
                $error = "Pendaftaran gagal, coba lagi.";
                require 'views/auth/register.php';
            }
        } else {
            require 'views/auth/register.php';
        }
    }
}
?>