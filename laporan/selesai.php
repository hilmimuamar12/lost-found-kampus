<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
wajib_login();

$id      = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($koneksi,
    "UPDATE laporan SET status = 'selesai' WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    flash('sukses', 'Laporan ditandai selesai.');
} else {
    flash('error', 'Laporan tidak ditemukan atau bukan milikmu.');
}
redirect('laporan/saya.php');