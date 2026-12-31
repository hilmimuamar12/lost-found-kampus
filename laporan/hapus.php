<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
require_once "../includes/fungsi.php";
wajib_login();

$id      = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// ambil nama foto dulu (sekaligus cek kepemilikan)
$stmt = mysqli_prepare($koneksi,
    "SELECT foto FROM laporan WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    flash('error', 'Laporan tidak ditemukan atau bukan milikmu.');
    redirect('laporan/saya.php');
}

$stmt = mysqli_prepare($koneksi,
    "DELETE FROM laporan WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);

hapus_foto($data['foto']);

flash('sukses', 'Laporan berhasil dihapus.');
redirect('laporan/saya.php');