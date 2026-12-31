<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
require_once "../includes/fungsi.php";
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('laporan/saya.php');
}

$id          = (int)($_POST['id'] ?? 0);
$user_id     = $_SESSION['user_id'];
$tipe        = $_POST['tipe'] ?? '';
$nama_barang = trim($_POST['nama_barang'] ?? '');
$lokasi      = trim($_POST['lokasi'] ?? '');
$tanggal     = $_POST['tanggal'] ?? '';
$deskripsi   = trim($_POST['deskripsi'] ?? '');
$kontak      = trim($_POST['kontak'] ?? '');

// 1. pastikan laporan ini milik user yang login (jangan percaya id dari form)
$stmt = mysqli_prepare($koneksi,
    "SELECT foto FROM laporan WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$lama) {
    flash('error', 'Laporan tidak ditemukan atau bukan milikmu.');
    redirect('laporan/saya.php');
}

// 2. validasi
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

// 3. foto baru (opsional)
$foto_baru = null;
if ($error === '') {
    $foto_baru = simpan_foto($_FILES['foto'] ?? null, $error);
}

if ($error !== '') {
    flash('error', $error);
    redirect('laporan/edit.php?id=' . $id);
}

// 4. update: kalau ada foto baru, ganti; kalau tidak, foto lama tetap
$foto_simpan = $foto_baru ?? $lama['foto'];

$stmt = mysqli_prepare($koneksi,
    "UPDATE laporan
     SET tipe = ?, nama_barang = ?, lokasi = ?, deskripsi = ?,
         kontak = ?, foto = ?, tanggal = ?
     WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "sssssssii",
    $tipe, $nama_barang, $lokasi, $deskripsi, $kontak, $foto_simpan, $tanggal, $id, $user_id);
mysqli_stmt_execute($stmt);

// 5. hapus file foto lama kalau sudah diganti
if ($foto_baru !== null) {
    hapus_foto($lama['foto']);
}

flash('sukses', 'Laporan berhasil diperbarui.');
redirect('laporan/saya.php');