DROP DATABASE IF EXISTS db_lostfound;
CREATE DATABASE db_lostfound;
USE db_lostfound;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE laporan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  tipe ENUM('hilang','ditemukan') NOT NULL,
  nama_barang VARCHAR(100) NOT NULL,
  lokasi VARCHAR(150) NOT NULL,
  deskripsi TEXT,
  kontak VARCHAR(100) NOT NULL,
  foto VARCHAR(255) NULL,
  tanggal DATE NOT NULL,
  status ENUM('aktif','selesai') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX (tanggal)
);