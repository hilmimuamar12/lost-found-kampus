<?php
require_once "config/koneksi.php";
require_once "includes/fungsi.php";

// ---- 1. ambil input dari URL ----
$cari    = trim($_GET['cari'] ?? '');
$tipe    = $_GET['tipe'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';
$hal     = max(1, (int)($_GET['hal'] ?? 1));

$per_halaman = 9;
$offset      = ($hal - 1) * $per_halaman;

// ---- 2. susun kondisi WHERE secara dinamis ----
$where  = ["status = 'aktif'"];
$tipe_param = "";
$param  = [];

if ($cari !== '') {
    $where[]  = "(nama_barang LIKE ? OR lokasi LIKE ?)";
    $like     = "%" . $cari . "%";
    $param[]  = $like;
    $param[]  = $like;
    $tipe_param .= "ss";
}

if (in_array($tipe, ['hilang', 'ditemukan'], true)) {
    $where[]  = "tipe = ?";
    $param[]  = $tipe;
    $tipe_param .= "s";
} else {
    $tipe = '';
}

$tgl = DateTime::createFromFormat('Y-m-d', $tanggal);
if ($tgl && $tgl->format('Y-m-d') === $tanggal) {
    $where[]  = "tanggal = ?";
    $param[]  = $tanggal;
    $tipe_param .= "s";
} else {
    $tanggal = '';
}

$sql_where = implode(" AND ", $where);

// ---- 3. hitung total data (untuk jumlah halaman) ----
$stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM laporan WHERE $sql_where");
if ($param) {
    mysqli_stmt_bind_param($stmt, $tipe_param, ...$param);
}
mysqli_stmt_execute($stmt);
$total = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
$jumlah_halaman = max(1, (int)ceil($total / $per_halaman));

if ($hal > $jumlah_halaman) {
    $hal    = $jumlah_halaman;
    $offset = ($hal - 1) * $per_halaman;
}

// ---- 4. ambil data satu halaman ----
$sql = "SELECT id, tipe, nama_barang, lokasi, tanggal, foto
        FROM laporan
        WHERE $sql_where
        ORDER BY created_at DESC
        LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($koneksi, $sql);
$param_data = array_merge($param, [$per_halaman, $offset]);
mysqli_stmt_bind_param($stmt, $tipe_param . "ii", ...$param_data);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

// ---- 5. bantu bikin link pagination yang mempertahankan filter ----
function link_halaman($nomor) {
    $q = $_GET;
    $q['hal'] = $nomor;
    return 'index.php?' . http_build_query($q);
}
?>
<?php include "includes/header.php"; ?>

<section class="kepala">
  <div class="kepala-atas">
    <div>
      <h1>Barang hilang atau ketemu di kampus?</h1>
      <p>Cari di daftar laporan dulu. Kalau belum ada, buat laporan baru.</p>
    </div>
    <a href="laporan/tambah.php" class="btn btn-terang">Buat Laporan</a>
  </div>

  <!-- Form cari & filter (nilai lama tetap terisi) -->
  <form class="bar-cari" method="GET" action="index.php" role="search">
    <input type="text" name="cari" value="<?= e($cari) ?>"
           placeholder="Cari nama barang atau lokasi" aria-label="Nama barang atau lokasi">

    <select name="tipe" aria-label="Tipe laporan">
      <option value="">Semua tipe</option>
      <option value="hilang" <?= $tipe === 'hilang' ? 'selected' : '' ?>>Hilang</option>
      <option value="ditemukan" <?= $tipe === 'ditemukan' ? 'selected' : '' ?>>Ditemukan</option>
    </select>

    <input type="date" name="tanggal" value="<?= e($tanggal) ?>" aria-label="Tanggal kejadian">

    <button type="submit" class="btn">Cari</button>
  </form>
</section>

<div class="judul-baris">
  <h2>Laporan terbaru</h2>
  <p>
    <?= $total ?> laporan
    <?php if ($cari !== '' || $tipe !== '' || $tanggal !== ''): ?>
      cocok. <a href="index.php">Reset filter</a>
    <?php else: ?>
      aktif
    <?php endif; ?>
  </p>
</div>

<?php if ($total === 0): ?>
  <div class="kosong">
    <p>Tidak ada laporan yang cocok. Coba kata kunci lain, atau buat laporan baru.</p>
    <a href="laporan/tambah.php" class="btn">Buat Laporan</a>
  </div>
<?php else: ?>
<div class="grid-kartu">
  <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
  <article class="kartu">
    <?php if ($row['foto']): ?>
      <img src="uploads/<?= e($row['foto']) ?>" class="foto-kartu"
           alt="Foto <?= e($row['nama_barang']) ?>">
    <?php else: ?>
      <div class="foto-kartu foto-kosong">Tanpa foto</div>
    <?php endif; ?>

    <div class="isi-kartu">
      <span class="label <?= e($row['tipe']) ?>"><?= e(ucfirst($row['tipe'])) ?></span>
      <h3><a href="laporan/detail.php?id=<?= (int)$row['id'] ?>"><?= e($row['nama_barang']) ?></a></h3>
      <p><?= e($row['lokasi']) ?></p>
      <p><?= e(tanggal_indo($row['tanggal'])) ?></p>
    </div>
  </article>
  <?php endwhile; ?>
</div>

<!-- Pagination -->
<?php if ($jumlah_halaman > 1): ?>
<div class="halaman">
  <?php if ($hal > 1): ?>
    <a href="<?= e(link_halaman($hal - 1)) ?>">&laquo; Sebelumnya</a>
  <?php endif; ?>

  <?php for ($i = 1; $i <= $jumlah_halaman; $i++): ?>
    <a href="<?= e(link_halaman($i)) ?>" class="<?= $i === $hal ? 'aktif' : '' ?>"><?= $i ?></a>
  <?php endfor; ?>

  <?php if ($hal < $jumlah_halaman): ?>
    <a href="<?= e(link_halaman($hal + 1)) ?>">Berikutnya &raquo;</a>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php include "includes/footer.php"; ?>