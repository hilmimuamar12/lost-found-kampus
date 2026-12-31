# Lost & Found Kampus

Aplikasi web untuk melaporkan dan mencari barang hilang atau ditemukan di kampus.
Projek Praktikum Pemrograman Web, Universitas Gunadarma, kelas 3IA08.

## Tim
- Hilmi Muamar Zakwan (frontend)
- Zaki Padantya Setiawan (backend)

## Fitur
- Daftar dan masuk dengan email kampus
- Buat, ubah, selesaikan, dan hapus laporan, dengan foto
- Cari dan filter laporan
- Halaman admin

## Teknologi
PHP, HTML, CSS, JavaScript, MariaDB/MySQL

## Cara menjalankan (XAMPP)
1. Simpan folder ini sebagai `C:\xampp\htdocs\lost-found-kampus`.
2. Nyalakan Apache dan MySQL.
3. Import `database/db_lostfound.sql` di phpMyAdmin. Perintah ini menghapus database `db_lostfound` lama.
4. Salin `config/koneksi.example.php` menjadi `config/koneksi.php`, lalu sesuaikan.
5. Buka http://localhost/lost-found-kampus/

Admin pertama: daftar akun, lalu ubah kolom `role` menjadi `admin` di phpMyAdmin.
