<?php
namespace App\Controllers;

class AuthController {
    public function login() {
        if (is_logged_in()) redirect('/dashboard');
        view('auth/login', ['error' => flash_get('error'), 'old' => flash_get('old')]);
    }

    public function handleLogin() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($email === 'admin@clinic.com' && $password === '123456') {
            session_regenerate_id(true);
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = 'Bác sĩ Quản trị';
            $_SESSION['last_activity'] = time();
            flash_set('success', 'Đăng nhập thành công!');
            redirect('/dashboard');
        }

        flash_set('error', 'Sai Email hoặc Mật khẩu.');
        flash_set('old', ['email' => $email]);
        redirect('/login');
    }

    public function logout() {
        logout_clean();
        session_start();
        flash_set('success', 'Đã đăng xuất.');
        redirect('/login');
    }
}