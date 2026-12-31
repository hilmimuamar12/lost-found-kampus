<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
require_once "../includes/fungsi.php";
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('laporan/tambah.php');
}

$user_id     = $_SESSION['user_id'];   // dari session, BUKAN dari form
$tipe        = $_POST['tipe'] ?? '';
$nama_barang = trim($_POST['nama_barang'] ?? '');
$lokasi      = trim($_POST['lokasi'] ?? '');
$tanggal     = $_POST['tanggal'] ?? '';
$deskripsi   = trim($_POST['deskripsi'] ?? '');
$kontak      = trim($_POST['kontak'] ?? '');

$error = '';

$tgl = DateTime::createFromFormat('Y-m-d', $tanggal);
$tgl_valid = $tgl && $tgl->format('Y-m-d') === $tanggal;

if (!in_array($tipe, ['hilang', 'ditemukan'], true)) {
    $error = "Tipe laporan tidak valid.";
} elseif ($nama_barang === '' || mb_strlen($nama_barang) > 100) {
    $error = "Nama barang wajib diisi (maksimal 100 karakter).";
} elseif ($lokasi === '' || mb_strlen($lokasi) > 150) {
    $error = "Lokasi wajib diisi (maksimal 150 karakter).";
} elseif (!$tgl_valid) {
    $error = "Tanggal tidak valid.";
} elseif ($tanggal > date('Y-m-d')) {
    $error = "Tanggal tidak boleh di masa depan.";
} elseif ($kontak === '' || mb_strlen($kontak) > 100) {
    $error = "Kontak wajib diisi (maksimal 100 karakter).";
} elseif (mb_strlen($deskripsi) > 2000) {
    $error = "Deskripsi maksimal 2000 karakter.";
}

$foto = null;
if ($error === '') {
    $foto = simpan_foto($_FILES['foto'] ?? null, $error);
    if ($foto === false) {
        // $error sudah diisi oleh simpan_foto()
    }
}

if ($error !== '') {
    flash('error', $error);
    redirect('laporan/tambah.php');
}

$stmt = mysqli_prepare($koneksi,
    "INSERT INTO laporan (user_id, tipe, nama_barang, lokasi, deskripsi, kontak, foto, tanggal)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "isssssss",
    $user_id, $tipe, $nama_barang, $lokasi, $deskripsi, $kontak, $foto, $tanggal);
mysqli_stmt_execute($stmt);

flash('sukses', 'Laporan berhasil dibuat.');
redirect('laporan/saya.php');