<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
require_once "../includes/fungsi.php";
wajib_admin();

$hasil = mysqli_query($koneksi,
    "SELECT id, nama, email, role, created_at
     FROM users
     ORDER BY created_at ASC");
$no = 1;

// token anti-CSRF untuk tombol "Jadikan Admin"
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}
?>
<?php include "../includes/header.php"; ?>

<div class="judul-baris">
  <h1>Daftar User</h1>
  <a href="dashboard.php" class="btn btn-garis">Kembali ke Dashboard</a>
</div>

<div class="bungkus-tabel">
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
        <th>Tanggal Daftar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
      <tr>
        <td data-label="No"><?= $no++ ?></td>
        <td data-label="Nama"><?= e($row['nama']) ?></td>
        <td data-label="Email"><?= e($row['email']) ?></td>
        <td data-label="Role"><?= e($row['role']) ?></td>
        <td data-label="Tanggal Daftar"><?= e(tanggal_indo($row['created_at'])) ?></td>
        <td data-label="Aksi">
          <?php if ($row['role'] === 'user'): ?>
            <form method="POST" action="jadikan_admin.php"
                  onsubmit="return confirm('Jadikan user ini admin? Ia bisa menghapus semua laporan dan mengangkat admin lain.')">
              <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
              <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
              <button type="submit" class="btn btn-kecil">Jadikan Admin</button>
            </form>
          <?php else: ?>
            -
          <?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<?php include "../includes/footer.php"; ?>