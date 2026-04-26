<?php
// hapus_penulis.php
require 'koneksi.php';

header('Content-Type: application/json');

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    echo json_encode(['sukses' => false, 'pesan' => 'ID tidak valid.']);
    exit;
}

// Cek apakah penulis masih punya artikel
$stmtCek = $koneksi->prepare("SELECT COUNT(*) AS jumlah FROM artikel WHERE id_penulis = ?");
$stmtCek->bind_param('i', $id);
$stmtCek->execute();
$jumlah = $stmtCek->get_result()->fetch_assoc()['jumlah'];
$stmtCek->close();

if ($jumlah > 0) {
    echo json_encode(['sukses' => false, 'pesan' => 'Penulis tidak dapat dihapus karena masih memiliki artikel.']);
    exit;
}

// Ambil nama foto sebelum hapus
$stmtFoto = $koneksi->prepare("SELECT foto FROM penulis WHERE id = ?");
$stmtFoto->bind_param('i', $id);
$stmtFoto->execute();
$baris = $stmtFoto->get_result()->fetch_assoc();
$stmtFoto->close();

$stmt = $koneksi->prepare("DELETE FROM penulis WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    // Hapus file foto jika bukan default
    if ($baris && $baris['foto'] !== 'default.png') {
        $path = 'uploads_penulis/' . $baris['foto'];
        if (file_exists($path)) unlink($path);
    }
    echo json_encode(['sukses' => true, 'pesan' => 'Penulis berhasil dihapus.']);
} else {
    echo json_encode(['sukses' => false, 'pesan' => 'Gagal menghapus data.']);
}

$stmt->close();
$koneksi->close();
