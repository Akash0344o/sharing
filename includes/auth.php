<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) session_start();

function require_login($role = null) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /login.php");
        exit;
    }
    if ($role && $_SESSION['role'] !== $role) {
        die("Unauthorized");
    }
}

function logout_user() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}
