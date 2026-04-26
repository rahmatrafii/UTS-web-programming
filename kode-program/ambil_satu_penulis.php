<?php
// ambil_satu_penulis.php
require 'koneksi.php';

header('Content-Type: application/json');

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['sukses' => false, 'pesan' => 'ID tidak valid.']);
    exit;
}

$stmt = $koneksi->prepare(
    "SELECT id, nama_depan, nama_belakang, user_name, password, foto FROM penulis WHERE id = ?"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$hasil = $stmt->get_result();
$data  = $hasil->fetch_assoc();

if ($data) {
    echo json_encode(['sukses' => true, 'data' => $data]);
} else {
    echo json_encode(['sukses' => false, 'pesan' => 'Data tidak ditemukan.']);
}

$stmt->close();
$koneksi->close();
