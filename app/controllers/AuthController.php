<?php
<<<<<<< HEAD
=======
// app/controllers/AuthController.php
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
class AuthController {
    private $userModel;
    public function __construct() {
<<<<<<< HEAD
        $this->userModel = new UserModel(new DataBase());
    }
    public function login(): void {
        if (isset($_SESSION['user'])) redirect_to('students');
        $error = '';
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            verify_csrf();
            $username = trim((string)($_POST['username'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $user = $this->userModel->authenticate($username, $password);
            if ($user) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['username' => $user['username'], 'role' => $user['role']];
                redirect_to('students');
            }
            $error = 'Tên đăng nhập hoặc mật khẩu không chính xác.';
        }
        require __DIR__ . '/../views/auth/login.php';
    }
    public function logout(): void {
        require_post(); verify_csrf();
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?action=login', true, 303);
        exit;
    }
}
=======
        if (session_status() === PHP_SESSION_NONE) session_start();
        $db = new DataBase();
        $this->userModel = new UserModel($db);
    }
    public function login() {
        if (isset($_SESSION['user'])) {
            header("Location: index.php?action=students");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            $user = $this->userModel->authenticate($username, $password);
            if ($user) {
                $_SESSION['user'] = [
                    'username' => $user['username'],
                    'role'     => $user['role']
                ];
                header("Location: index.php?action=students");
                exit();
            } else {
                $error = "Tên đăng nhập hoặc mật khẩu không chính xác!";
            }
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }
    public function logout() {
        unset($_SESSION['user']);
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }
}
>>>>>>> 685aaa4165176b7e5d5ee4dd44ac1ae70fb2fd06
