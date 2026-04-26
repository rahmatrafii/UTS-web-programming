<?php
// simpan_penulis.php
require 'koneksi.php';

header('Content-Type: application/json');

$nama_depan    = trim($_POST['nama_depan']    ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name     = trim($_POST['user_name']     ?? '');
$password_raw  = $_POST['password']           ?? '';

if ($nama_depan === '' || $nama_belakang === '' || $user_name === '' || $password_raw === '') {
    echo json_encode(['sukses' => false, 'pesan' => 'Semua field wajib diisi.']);
    exit;
}

// Proses foto
$foto = 'default.png';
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
    $foto = $namaFile;
}

$password_hash = password_hash($password_raw, PASSWORD_BCRYPT);

$stmt = $koneksi->prepare(
    "INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param('sssss', $nama_depan, $nama_belakang, $user_name, $password_hash, $foto);

if ($stmt->execute()) {
    echo json_encode(['sukses' => true, 'pesan' => 'Penulis berhasil ditambahkan.']);
} else {
    // Cek duplicate username
    if ($koneksi->errno === 1062) {
        echo json_encode(['sukses' => false, 'pesan' => 'Username sudah digunakan.']);
    } else {
        echo json_encode(['sukses' => false, 'pesan' => 'Gagal menyimpan data.']);
    }
}

$stmt->close();
$koneksi->close();
