<?php
// escape output supaya aman dari XSS
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// 2026-12-17 -> 17 Des 2026
function tanggal_indo($tgl) {
    $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
              'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tgl);
    return date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}

/*
 * Simpan foto upload.
 * Return: null   -> tidak ada file diupload (foto opsional)
 *         false  -> gagal, pesan ada di $error
 *         string -> nama file baru yang disimpan
 */
function simpan_foto($file, &$error) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = "Upload foto gagal, coba lagi.";
        return false;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $error = "Ukuran foto maksimal 2 MB.";
        return false;
    }

    // cek tipe dari ISI file, bukan dari nama/ekstensi
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    $boleh = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($boleh[$mime])) {
        $error = "Foto harus berformat JPG, PNG, atau WEBP.";
        return false;
    }

    // nama file diacak, nama asli dari user tidak dipakai
    $nama   = bin2hex(random_bytes(16)) . '.' . $boleh[$mime];
    $tujuan = __DIR__ . '/../uploads/' . $nama;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        $error = "Foto gagal disimpan di server.";
        return false;
    }
    return $nama;
}

function hapus_foto($nama) {
    if (!$nama) return;
    $path = __DIR__ . '/../uploads/' . basename($nama);
    if (is_file($path)) {
        unlink($path);
    }
}