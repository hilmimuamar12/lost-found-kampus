<?php
require_once __DIR__ . "/auth_check.php";

// tandai menu halaman yang sedang dibuka
function menu($path, $teks, $kelas = '') {
    $url = BASE_URL . '/' . $path;
    $aktif = ($_SERVER['SCRIPT_NAME'] ?? '') === $url;
    echo '<a href="' . $url . '" class="' . trim($kelas . ($aktif ? ' aktif' : '')) . '"'
       . ($aktif ? ' aria-current="page"' : '') . '>' . $teks . '</a>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#43184D">
  <title>Lost &amp; Found Kampus</title>
  <link rel="stylesheet" href="/lost-found-kampus/assets/css/style.css?v=2">
</head>
<body>
<header class="navbar">
  <div class="pil">
    <a href="/lost-found-kampus/index.php" class="brand">
      <img src="/lost-found-kampus/assets/img/logo-gunadarma-bersih.png" alt="">
      <span>Lost &amp; Found</span>
    </a>
    <nav aria-label="Menu utama">
      <?php
      menu('index.php', 'Beranda');
      if (sudah_login()) {
          menu('laporan/tambah.php', 'Lapor');
          menu('laporan/saya.php', 'Laporan Saya');
          if (adalah_admin()) menu('admin/dashboard.php', 'Admin');
          menu('auth/logout.php', 'Keluar<span class="nama"> (' . htmlspecialchars(strtok($_SESSION['nama'], ' ')) . ')</span>', 'akun');
      } else {
          menu('auth/login.php', 'Masuk');
          menu('auth/register.php', 'Daftar', 'akun');
      }
      ?>
    </nav>
  </div>
</header>
<main class="container">
<?php tampil_flash(); ?>
