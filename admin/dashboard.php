<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
require_once "../includes/fungsi.php";
wajib_admin();

// ---- ringkasan angka ----
$r = mysqli_query($koneksi,
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'aktif') AS aktif,
        SUM(status = 'selesai') AS selesai
     FROM laporan");
$ringkas = mysqli_fetch_assoc($r);

$total_laporan = (int)$ringkas['total'];
$total_aktif   = (int)$ringkas['aktif'];
$total_selesai = (int)$ringkas['selesai'];

$r = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users");
$total_user = (int)mysqli_fetch_assoc($r)['total'];

// ---- semua laporan + nama pelapor ----
$hasil = mysqli_query($koneksi,
    "SELECT l.id, l.tipe, l.nama_barang, l.tanggal, l.status, u.nama AS pelapor
     FROM laporan l
     JOIN users u ON u.id = l.user_id
     ORDER BY l.created_at DESC");
?>
<?php include "../includes/header.php"; ?>

<div class="judul-baris">
  <h1>Dashboard Admin</h1>
  <a href="users.php" class="btn btn-garis">Lihat Daftar User</a>
</div>

<div class="ringkasan">
  <div>
    <div class="angka"><?= $total_laporan ?></div>
    <p>Total Laporan</p>
  </div>
  <div>
    <div class="angka"><?= $total_aktif ?></div>
    <p>Aktif</p>
  </div>
  <div>
    <div class="angka"><?= $total_selesai ?></div>
    <p>Selesai</p>
  </div>
  <div>
    <div class="angka"><?= $total_user ?></div>
    <p>Total User</p>
  </div>
</div>

<h2>Semua Laporan</h2>

<?php if (mysqli_num_rows($hasil) === 0): ?>
  <p>Belum ada laporan.</p>
<?php else: ?>
<div class="bungkus-tabel">
  <table>
    <thead>
      <tr>
        <th>Barang</th>
        <th>Pelapor</th>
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
          <a href="../laporan/detail.php?id=<?= (int)$row['id'] ?>"><?= e($row['nama_barang']) ?></a>
        </td>
        <td data-label="Pelapor"><?= e($row['pelapor']) ?></td>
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
          <a href="hapus_laporan.php?id=<?= (int)$row['id'] ?>" class="btn btn-kecil btn-hapus">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>