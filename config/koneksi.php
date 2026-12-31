<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_lostfound";

define('DOMAIN_KAMPUS', [
    'student.gunadarma.ac.id',
    'staff.gunadarma.ac.id'
]);

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");