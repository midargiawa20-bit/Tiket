<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!function_exists('isAdmin')) {
    function isAdmin() {
        return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
    }
}

if (!function_exists('wajibAdmin')) {
    function wajibAdmin() {
        if (!isAdmin()) {
            http_response_code(403);
            die("Akses ditolak: khusus admin.");
        }
    }
}
?>
