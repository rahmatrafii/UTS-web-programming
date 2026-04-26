<?php
// koneksi.php

$host     = 'localhost';
$user     = 'root';
$password = '';
$database = 'db_blog';

$koneksi = new mysqli($host, $user, $password, $database);
$koneksi->set_charset('utf8mb4');

if ($koneksi->connect_error) {
    http_response_code(500);
    echo json_encode(['sukses' => false, 'pesan' => 'Koneksi database gagal: ' . $koneksi->connect_error]);
    exit;
}