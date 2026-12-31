<?php include "../includes/header.php"; ?>

<div class="panel belah">
  <div class="belah-info">
    <img src="/lost-found-kampus/assets/img/logo-gunadarma-bersih.png" alt="Logo Universitas Gunadarma">
    <p>Masuk untuk membuat laporan, melihat kontak pelapor, dan menandai barang yang sudah kembali.</p>
  </div>
  <div class="belah-form">
  <h1>Masuk</h1>

  <form id="form-login" method="POST" action="proses_login.php">
    <label>Email Kampus
      <input type="email" name="email" required>
    </label>

    <label>Password
      <input type="password" name="password" required>
    </label>

    <button type="submit" class="btn">Masuk</button>
  </form>

  <p class="tautan-bawah">Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>
</div>

<?php include "../includes/footer.php"; ?>