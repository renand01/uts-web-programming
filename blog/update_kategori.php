<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan."]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id            = intval($input['id'] ?? ($_POST['id'] ?? 0));
$nama_kategori = trim($input['nama_kategori'] ?? ($_POST['nama_kategori'] ?? ''));
$keterangan    = trim($input['keterangan'] ?? ($_POST['keterangan'] ?? ''));

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID tidak valid."]);
    exit;
}
if (empty($nama_kategori)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Nama kategori wajib diisi."]);
    exit;
}

$cek = $koneksi->prepare("SELECT id FROM kategori WHERE id = ?");
$cek->bind_param("i", $id);
$cek->execute();
if ($cek->get_result()->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Kategori tidak ditemukan."]);
    $cek->close(); exit;
}
$cek->close();

$cek2 = $koneksi->prepare("SELECT id FROM kategori WHERE nama_kategori = ? AND id != ?");
$cek2->bind_param("si", $nama_kategori, $id);
$cek2->execute();
if ($cek2->get_result()->num_rows > 0) {
    http_response_code(409);
    echo json_encode(["status" => "error", "message" => "Nama kategori sudah digunakan."]);
    $cek2->close(); exit;
}
$cek2->close();

$stmt = $koneksi->prepare("UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id = ?");
$stmt->bind_param("ssi", $nama_kategori, $keterangan, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Kategori berhasil diperbarui."]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal: " . $stmt->error]);
}
$stmt->close();
$koneksi->close();
