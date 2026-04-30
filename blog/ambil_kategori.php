<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

$query = "SELECT id, nama_kategori, keterangan, created_at FROM kategori ORDER BY id DESC";
$result = $koneksi->query($query);

if (!$result) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal mengambil data: " . $koneksi->error]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(["status" => "success", "data" => $data]);
$koneksi->close();
