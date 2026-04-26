<?php
// update_penulis.php
require 'koneksi.php';

header('Content-Type: application/json');

$id            = (int)($_POST['id']            ?? 0);
$nama_depan    = trim($_POST['nama_depan']     ?? '');
$nama_belakang = trim($_POST['nama_belakang']  ?? '');
$user_name     = trim($_POST['user_name']      ?? '');
$password_raw  = $_POST['password']            ?? '';

if ($id <= 0 || $nama_depan === '' || $nama_belakang === '' || $user_name === '') {
    echo json_encode(['sukses' => false, 'pesan' => 'Data tidak lengkap.']);
    exit;
}

// Ambil data lama
$stmtLama = $koneksi->prepare("SELECT foto, password FROM penulis WHERE id = ?");
$stmtLama->bind_param('i', $id);
$stmtLama->execute();
$lama = $stmtLama->get_result()->fetch_assoc();
$stmtLama->close();

if (!$lama) {
    echo json_encode(['sukses' => false, 'pesan' => 'Data tidak ditemukan.']);
    exit;
}

$foto = $lama['foto'];

// Proses foto baru jika ada
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $tmp  = $_FILES['foto']['tmp_name'];
    $info = new finfo(FILEINFO_MIME_TYPE);
    $mime = $info->file($tmp);
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mime, $allowed)) {
        echo json_encode(['sukses' => false, 'pesan' => 'Tipe file tidak diizinkan.']);
        exit;
    }
    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        echo json_encode(['sukses' => false, 'pesan' => 'Ukuran file melebihi 2 MB.']);
        exit;
    }
    $ekstensi = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $namaFile = uniqid('penulis_', true) . '.' . $ekstensi;
    move_uploaded_file($tmp, 'uploads_penulis/' . $namaFile);

    // Hapus foto lama jika bukan default
    if ($lama['foto'] !== 'default.png' && file_exists('uploads_penulis/' . $lama['foto'])) {
        unlink('uploads_penulis/' . $lama['foto']);
    }
    $foto = $namaFile;
}

// Password: gunakan hash baru jika diisi, lama jika kosong
if ($password_raw !== '') {
    $password_hash = password_hash($password_raw, PASSWORD_BCRYPT);
} else {
    $password_hash = $lama['password'];
}

$stmt = $koneksi->prepare(
    "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?"
);
$stmt->bind_param('sssssi', $nama_depan, $nama_belakang, $user_name, $password_hash, $foto, $id);

if ($stmt->execute()) {
    echo json_encode(['sukses' => true, 'pesan' => 'Penulis berhasil diperbarui.']);
} else {
    if ($koneksi->errno === 1062) {
        echo json_encode(['sukses' => false, 'pesan' => 'Username sudah digunakan.']);
    } else {
        echo json_encode(['sukses' => false, 'pesan' => 'Gagal memperbarui data.']);
    }
}

$stmt->close();
$koneksi->close();
