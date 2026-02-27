<?php
session_start();

// Cek apakah user sudah login (session atau cookie)
if (!isset($_SESSION['ses_username']) && !isset($_COOKIE['coo_username'])) {
    // Jika belum login, redirect ke halaman login
    header("location:login.php");
    exit;
}

// Jika ada cookie, buat session
if (!isset($_SESSION['ses_username']) && isset($_COOKIE['coo_username'])) {
    $_SESSION['ses_username'] = $_COOKIE['coo_username'];
}

// Fungsi untuk mendapatkan info user
function get_user_info() {
    return [
        'username' => $_SESSION['ses_username'] ?? $_COOKIE['coo_username']
    ];
}
?>
