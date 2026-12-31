<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('auth/login.php');
}

$email    = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

$stmt = mysqli_prepare($koneksi,
    "SELECT id, nama, password_hash, role FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($user && password_verify($password, $user['password_hash'])) {
    session_regenerate_id(true);   // ganti ID session setelah login
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama']    = $user['nama'];
    $_SESSION['role']    = $user['role'];

    if ($user['role'] === 'admin') {
        redirect('admin/dashboard.php');
    }
    redirect('index.php');
}

// pesan sengaja umum: tidak membocorkan email mana yang terdaftar
flash('error', 'Email atau password salah.');
redirect('auth/login.php');