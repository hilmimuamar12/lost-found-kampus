<?php include "../includes/header.php"; ?>

<div class="panel belah">
  <div class="belah-info">
    <img src="/lost-found-kampus/assets/img/logo-gunadarma-bersih.png" alt="Logo Universitas Gunadarma">
    <p>Pendaftaran hanya untuk civitas Gunadarma dengan email student atau staff.</p>
  </div>
  <div class="belah-form">
  <h1>Daftar</h1>

  <form id="form-daftar" method="POST" action="proses_register.php">
    <label>Nama Lengkap
      <input type="text" name="nama" maxlength="100" required>
    </label>

    <label>Email Kampus <span class="bantuan">(@student.gunadarma.ac.id atau @staff.gunadarma.ac.id)</span>
      <input type="email" name="email" required>
    </label>

    <label>Password <span class="bantuan">(minimal 8 karakter)</span>
      <input type="password" name="password" required>
    </label>

    <label>Konfirmasi Password
      <input type="password" name="konfirmasi" required>
    </label>

    <button type="submit" class="btn">Daftar</button>
  </form>

  <p class="tautan-bawah">Sudah punya akun? <a href="login.php">Masuk</a></p>
  </div>
</div>

<?php include "../includes/footer.php"; ?>