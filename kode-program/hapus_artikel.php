<?php
// hapus_artikel.php
require 'koneksi.php';

header('Content-Type: application/json');

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['sukses' => false, 'pesan' => 'ID tidak valid.']);
    exit;
}

// Ambil nama gambar sebelum dihapus
$stmtGambar = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmtGambar->bind_param('i', $id);
$stmtGambar->execute();
$baris = $stmtGambar->get_result()->fetch_assoc();
$stmtGambar->close();

$stmt = $koneksi->prepare("DELETE FROM artikel WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    // Hapus file gambar dari server
    if ($baris && $baris['gambar'] && file_exists('uploads_artikel/' . $baris['gambar'])) {
        unlink('uploads_artikel/' . $baris['gambar']);
    }
    echo json_encode(['sukses' => true, 'pesan' => 'Artikel berhasil dihapus.']);
} else {
    echo json_encode(['sukses' => false, 'pesan' => 'Gagal menghapus artikel.']);
}

$stmt->close();
$koneksi->close();
