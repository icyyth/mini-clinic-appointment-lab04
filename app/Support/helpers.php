<?php
// Bảo mật đầu ra HTML chống XSS
function h(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

// Quản lý thông báo tạm thời (Flash messages)
function flash_set(string $key, mixed $value): void {
    $_SESSION['_flash'][$key] = $value;
}

function flash_get(string $key, mixed $default = null): mixed {
    $value = $_SESSION['_flash'][$key] ?? $default;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

// Kiểm tra đăng nhập
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function require_login(): void {
    if (!is_logged_in()) {
        flash_set('error', 'Bạn cần đăng nhập để truy cập.');
        redirect('/login');
    }
}

// Đăng xuất và xóa sạch session
function logout_clean(): void {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

// Kiểm tra thời gian chờ (Timeout)
function check_session_timeout(): void {
    if (!is_logged_in()) return;
    $timeout = 300; // 5 phút
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        logout_clean();
        session_start();
        flash_set('error', 'Phiên làm việc đã hết hạn.');
        redirect('/login');
    }
    $_SESSION['last_activity'] = time();
}

// Hàm gọi giao diện
function view(string $path, array $data = []): void {
    extract($data);
    require __DIR__ . "/../../views/layout.php";
}