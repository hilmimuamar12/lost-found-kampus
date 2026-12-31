<?php
require_once "../includes/auth_check.php";
require_once "../config/koneksi.php";
require_once "../includes/fungsi.php";
wajib_login();

$id      = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// ambil laporan HANYA kalau milik user yang login
$stmt = mysqli_prepare($koneksi,
    "SELECT * FROM laporan WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    flash('error', 'Laporan tidak ditemukan atau bukan milikmu.');
    redirect('laporan/saya.php');
}
?>
<?php include "../includes/header.php"; ?>

<div class="judul-baris">
  <h1>Edit Laporan</h1>
  <p>Kolom bertanda * wajib diisi.</p>
</div>

<div class="panel">

  <form id="form-laporan" class="form-dua" method="POST" action="proses_edit.php" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">

    <label>Tipe *
      <select name="tipe" required>
        <option value="hilang" <?= $data['tipe'] === 'hilang' ? 'selected' : '' ?>>Barang Hilang</option>
        <option value="ditemukan" <?= $data['tipe'] === 'ditemukan' ? 'selected' : '' ?>>Barang Ditemukan</option>
      </select>
    </label>

    <label>Nama Barang * <span class="bantuan">(contoh: Dompet kulit hitam, Kunci motor Honda)</span>
      <input type="text" name="nama_barang" maxlength="100" value="<?= e($data['nama_barang']) ?>" required>
    </label>

    <label>Lokasi * <span class="bantuan">(tempat hilang / ditemukan)</span>
      <input type="text" name="lokasi" maxlength="150" value="<?= e($data['lokasi']) ?>" required>
    </label>

    <label>Tanggal Kejadian *
      <input type="date" name="tanggal" value="<?= e($data['tanggal']) ?>" required>
    </label>

    <label>Foto Barang <span class="bantuan">(kosongkan kalau tidak ingin mengganti)</span>
      <?php if ($data['foto']): ?>
        <img src="../uploads/<?= e($data['foto']) ?>" class="foto-detail" alt="Foto saat ini">
      <?php endif; ?>
      <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
      <img id="pratinjau" class="pratinjau" alt="Pratinjau foto baru">
    </label>

    <label>Kontak yang bisa dihubungi * <span class="bantuan">(WA / email)</span>
      <input type="text" name="kontak" maxlength="100" value="<?= e($data['kontak']) ?>" required>
    </label>

    <label class="penuh">Deskripsi
      <textarea name="deskripsi" placeholder="Ciri-ciri barang, warna, merek..."><?= e($data['deskripsi']) ?></textarea>
    </label>

    <button type="submit" class="btn">Simpan Perubahan</button>
  </form>
</div>

<?php include "../includes/footer.php"; ?>