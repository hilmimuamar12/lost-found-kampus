<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
require_once "../includes/fungsi.php";
wajib_login();

$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($koneksi,
    "SELECT id, tipe, nama_barang, tanggal, status
     FROM laporan
     WHERE user_id = ?
     ORDER BY created_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
?>
<?php include "../includes/header.php"; ?>

<div class="judul-baris">
  <h1>Laporan Saya</h1>
  <a href="tambah.php" class="btn">Buat Laporan Baru</a>
</div>

<?php if (mysqli_num_rows($hasil) === 0): ?>
  <div class="kosong"><p>Kamu belum punya laporan. Buat yang pertama lewat tombol di atas.</p></div>
<?php else: ?>
<div class="bungkus-tabel">
  <table>
    <thead>
      <tr>
        <th>Barang</th>
        <th>Tipe</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
      <tr>
        <td data-label="Barang">
          <a href="detail.php?id=<?= (int)$row['id'] ?>"><?= e($row['nama_barang']) ?></a>
        </td>
        <td data-label="Tipe"><span class="label <?= e($row['tipe']) ?>"><?= e(ucfirst($row['tipe'])) ?></span></td>
        <td data-label="Tanggal"><?= e(tanggal_indo($row['tanggal'])) ?></td>
        <td data-label="Status">
          <?php if ($row['status'] === 'selesai'): ?>
            <span class="label selesai">Selesai</span>
          <?php else: ?>
            Aktif
          <?php endif; ?>
        </td>
        <td data-label="Aksi">
          <?php if ($row['status'] === 'aktif'): ?>
            <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-kecil">Edit</a>
            <a href="selesai.php?id=<?= (int)$row['id'] ?>" class="btn btn-kecil btn-selesai btn-garis">Selesai</a>
          <?php endif; ?>
          <a href="hapus.php?id=<?= (int)$row['id'] ?>" class="btn btn-kecil btn-hapus">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>