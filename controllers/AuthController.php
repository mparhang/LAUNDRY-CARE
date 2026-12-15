<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                header("Location: index.php?page=login&error=1");
                exit;
            }

            $db = (new Database())->getConnection();
            $userModel = new UserModel($db);
            $user = $userModel->findByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['nama']    = $user['nama'];
                $_SESSION['role']    = $user['role']; // 'admin' atau 'karyawan'
                header("Location: index.php?page=dashboard");
                exit;
            }
        }
        header("Location: index.php?page=login&error=1");
        exit;
    }
}