<?php
// app/controllers/AuthController.php

require_once __DIR__ . '/../models/UserModel.php';

class AuthController {

    public function login() {
        if (isset($_SESSION['user'])) {
            header('Location: index.php');
            exit;
        }
        $data['title'] = 'Login - Cake and Coffee';
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function doLogin() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'Username dan password wajib diisi.';
            header('Location: index.php?page=auth&action=login');
            exit;
        }

        $userModel = new UserModel();
        $user = $userModel->findByUsername($username);

        if ($user && password_verify($password, $user->password)) {
            $_SESSION['user'] = [
                'id'       => $user->id,
                'username' => $user->username,
                'nama'     => $user->nama,
            ];
            $_SESSION['success'] = 'Selamat datang, ' . $user->nama . '!';
            header('Location: index.php');
            exit;
        }

        $_SESSION['error'] = 'Username atau password salah.';
        header('Location: index.php?page=auth&action=login');
        exit;
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?page=auth&action=login');
        exit;
    }
}
