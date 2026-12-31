<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('auth/register.php');
}

$nama       = trim($_POST['nama'] ?? '');
$email      = strtolower(trim($_POST['email'] ?? ''));
$password   = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

$error = '';

if ($nama === '' || mb_strlen($nama) > 100) {
    $error = "Nama wajib diisi (maksimal 100 karakter).";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    $error = "Format email tidak valid.";
} elseif (!in_array(substr(strrchr($email, "@"), 1), DOMAIN_KAMPUS, true)) {
    $error = "Gunakan email kampus (@student atau @staff).";
} elseif (strlen($password) < 8) {
    $error = "Password minimal 8 karakter.";
} elseif ($password !== $konfirmasi) {
    $error = "Konfirmasi password tidak sama.";
} else {
    // cek email sudah terdaftar
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) > 0) {
        $error = "Email sudah terdaftar.";
    }
    mysqli_stmt_close($stmt);
}

if ($error !== '') {
    flash('error', $error);
    redirect('auth/register.php');
}

// simpan: password di-hash, role selalu 'user'
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($koneksi,
    "INSERT INTO users (nama, email, password_hash) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hash);
mysqli_stmt_execute($stmt);

flash('sukses', 'Pendaftaran berhasil, silakan masuk.');
redirect('auth/login.php');