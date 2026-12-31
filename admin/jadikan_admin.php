<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
wajib_admin();

$token = $_POST['token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || empty($_SESSION['token'])
    || !is_string($token)
    || !hash_equals($_SESSION['token'], $token)) {
    flash('error', 'Permintaan tidak valid, coba lagi.');
    redirect('admin/users.php');
}

$id = (int)($_POST['id'] ?? 0);

$stmt = mysqli_prepare($koneksi,
    "UPDATE users SET role = 'admin' WHERE id = ? AND role = 'user'");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    flash('sukses', 'User sekarang jadi admin. Ia perlu keluar lalu masuk lagi.');
} else {
    flash('error', 'User tidak ditemukan atau sudah admin.');
}
redirect('admin/users.php');
