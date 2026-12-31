<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
require_once "../includes/fungsi.php";
wajib_admin();

$id = (int)($_GET['id'] ?? 0);

// ambil nama foto dulu supaya filenya ikut dihapus
$stmt = mysqli_prepare($koneksi, "SELECT foto FROM laporan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    flash('error', 'Laporan tidak ditemukan.');
    redirect('admin/dashboard.php');
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM laporan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

hapus_foto($data['foto']);

flash('sukses', 'Laporan berhasil dihapus oleh admin.');
redirect('admin/dashboard.php');