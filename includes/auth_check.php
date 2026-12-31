<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/lost-found-kampus');
}

function redirect($path) {
    header("Location: " . BASE_URL . "/" . $path);
    exit;
}

function sudah_login() {
    return isset($_SESSION['user_id']);
}

function adalah_admin() {
    return sudah_login() && ($_SESSION['role'] ?? '') === 'admin';
}

function wajib_login() {
    if (!sudah_login()) {
        flash('error', 'Silakan masuk dulu.');
        redirect('auth/login.php');
    }
}

function wajib_admin() {
    wajib_login();
    if (!adalah_admin()) {
        http_response_code(403);
        die("Akses ditolak. Halaman ini khusus admin.");
    }
}

// pesan sekali tampil (error/sukses) yang dibawa antar halaman
function flash($tipe, $pesan) {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampil_flash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="pesan ' . $f['tipe'] . '">'
           . htmlspecialchars($f['pesan']) . '</div>';
    }
}