<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID kategori tidak valid."]);
    exit;
}

$stmt = $koneksi->prepare("SELECT id, nama_kategori, keterangan, created_at FROM kategori WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Kategori tidak ditemukan."]);
    $stmt->close(); exit;
}

echo json_encode(["status" => "success", "data" => $result->fetch_assoc()]);
$stmt->close();
$koneksi->close();
