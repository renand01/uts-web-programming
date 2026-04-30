<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan."]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$nama_kategori = trim($input['nama_kategori'] ?? ($_POST['nama_kategori'] ?? ''));
$keterangan    = trim($input['keterangan'] ?? ($_POST['keterangan'] ?? ''));

if (empty($nama_kategori)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Nama kategori wajib diisi."]);
    exit;
}

$cek = $koneksi->prepare("SELECT id FROM kategori WHERE nama_kategori = ?");
$cek->bind_param("s", $nama_kategori);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    http_response_code(409);
    echo json_encode(["status" => "error", "message" => "Kategori '$nama_kategori' sudah ada."]);
    $cek->close(); exit;
}
$cek->close();

$stmt = $koneksi->prepare("INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
$stmt->bind_param("ss", $nama_kategori, $keterangan);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "Kategori berhasil ditambahkan.", "id" => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan: " . $stmt->error]);
}
$stmt->close();
$koneksi->close();
