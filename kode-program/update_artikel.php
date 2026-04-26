<?php
// update_artikel.php
require 'koneksi.php';

header('Content-Type: application/json');

$id          = (int)($_POST['id']          ?? 0);
$id_penulis  = (int)($_POST['id_penulis']  ?? 0);
$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$judul       = trim($_POST['judul']        ?? '');
$isi         = trim($_POST['isi']          ?? '');

if ($id <= 0 || $id_penulis <= 0 || $id_kategori <= 0 || $judul === '' || $isi === '') {
    echo json_encode(['sukses' => false, 'pesan' => 'Data tidak lengkap.']);
    exit;
}

// Ambil gambar lama
$stmtLama = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmtLama->bind_param('i', $id);
$stmtLama->execute();
$lama = $stmtLama->get_result()->fetch_assoc();
$stmtLama->close();

if (!$lama) {
    echo json_encode(['sukses' => false, 'pesan' => 'Artikel tidak ditemukan.']);
    exit;
}

$gambar = $lama['gambar'];

// Proses gambar baru jika diupload
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $tmp  = $_FILES['gambar']['tmp_name'];
    $info = new finfo(FILEINFO_MIME_TYPE);
    $mime = $info->file($tmp);
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    if (!in_array($mime, $allowed)) {
        echo json_encode(['sukses' => false, 'pesan' => 'Tipe file tidak diizinkan.']);
        exit;
    }
    if ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
        echo json_encode(['sukses' => false, 'pesan' => 'Ukuran file melebihi 2 MB.']);
        exit;
    }
    $ekstensi = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $namaFile = uniqid('artikel_', true) . '.' . $ekstensi;
    move_uploaded_file($tmp, 'uploads_artikel/' . $namaFile);

    // Hapus gambar lama
    if ($lama['gambar'] && file_exists('uploads_artikel/' . $lama['gambar'])) {
        unlink('uploads_artikel/' . $lama['gambar']);
    }
    $gambar = $namaFile;
}

$stmt = $koneksi->prepare(
    "UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?"
);
$stmt->bind_param('iisssi', $id_penulis, $id_kategori, $judul, $isi, $gambar, $id);

if ($stmt->execute()) {
    echo json_encode(['sukses' => true, 'pesan' => 'Artikel berhasil diperbarui.']);
} else {
    echo json_encode(['sukses' => false, 'pesan' => 'Gagal memperbarui artikel.']);
}

$stmt->close();
$koneksi->close();
