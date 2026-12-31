<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
require_once "../includes/fungsi.php";
wajib_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi,
    "SELECT l.*, u.nama AS pelapor
     FROM laporan l
     JOIN users u ON u.id = l.user_id
     WHERE l.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    flash('error', 'Laporan tidak ditemukan.');
    redirect('index.php');
}
?>
<?php include "../includes/header.php"; ?>

<article class="panel detail-lapor">
  <div class="detail-foto">
    <?php if ($data['foto']): ?>
      <img src="../uploads/<?= e($data['foto']) ?>" class="foto-detail"
           alt="Foto <?= e($data['nama_barang']) ?>">
    <?php else: ?>
      <div class="foto-detail foto-kosong">Pelapor tidak menyertakan foto</div>
    <?php endif; ?>
  </div>

  <div class="detail-isi">
    <div>
      <span class="label <?= e($data['tipe']) ?>"><?= e(ucfirst($data['tipe'])) ?></span>
      <?php if ($data['status'] === 'selesai'): ?>
        <span class="label selesai">Selesai</span>
      <?php endif; ?>
    </div>

    <h1><?= e($data['nama_barang']) ?></h1>
    <p><?= $data['deskripsi'] !== '' ? nl2br(e($data['deskripsi'])) : 'Tidak ada deskripsi.' ?></p>

    <div class="kontak">
      Kontak pelapor
      <strong><?= e($data['kontak']) ?></strong>
    </div>

    <dl class="detail">
      <div><dt>Lokasi</dt><dd><?= e($data['lokasi']) ?></dd></div>
      <div><dt>Tanggal kejadian</dt><dd><?= e(tanggal_indo($data['tanggal'])) ?></dd></div>
      <div><dt>Status</dt><dd><?= e(ucfirst($data['status'])) ?></dd></div>
      <div><dt>Dilaporkan oleh</dt><dd><?= e($data['pelapor']) ?></dd></div>
    </dl>

    <a href="../index.php" class="btn btn-garis">Kembali</a>
  </div>
</article>

<?php include "../includes/footer.php"; ?>