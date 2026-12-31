<?php
require_once "../includes/auth_check.php";
wajib_login();
?>
<?php include "../includes/header.php"; ?>

<div class="judul-baris">
  <h1>Buat Laporan</h1>
  <p>Kolom bertanda * wajib diisi.</p>
</div>

<div class="panel">

  <form id="form-laporan" class="form-dua" method="POST" action="proses_tambah.php" enctype="multipart/form-data">
    <label>Tipe *
      <select name="tipe" required>
        <option value="hilang">Barang Hilang</option>
        <option value="ditemukan">Barang Ditemukan</option>
      </select>
    </label>

    <label>Nama Barang * <span class="bantuan">(contoh: Dompet kulit hitam, Kunci motor Honda)</span>
      <input type="text" name="nama_barang" maxlength="100" required>
    </label>

    <label>Lokasi * <span class="bantuan">(tempat hilang / ditemukan)</span>
      <input type="text" name="lokasi" maxlength="150" required>
    </label>

    <label>Tanggal Kejadian *
      <input type="date" name="tanggal" required>
    </label>

    <label>Foto Barang <span class="bantuan">(opsional, JPG/PNG/WEBP, maks 2 MB)</span>
      <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
      <img id="pratinjau" class="pratinjau" alt="Pratinjau foto">
    </label>

    <label>Kontak yang bisa dihubungi * <span class="bantuan">(WA / email)</span>
      <input type="text" name="kontak" maxlength="100" required>
    </label>

    <label class="penuh">Deskripsi
      <textarea name="deskripsi" placeholder="Ciri-ciri barang, warna, merek..."></textarea>
    </label>

    <button type="submit" class="btn">Kirim Laporan</button>
  </form>
</div>

<?php include "../includes/footer.php"; ?>