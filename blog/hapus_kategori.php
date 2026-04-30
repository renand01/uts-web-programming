<?php
/**
 * ============================================================
 * File: hapus_kategori.php
 * Deskripsi: Menghapus data kategori berdasarkan ID.
 * Method: POST
 * Parameter: id (via POST body)
 * Response: JSON status operasi
 * ============================================================
 */

header('Content-Type: application/json');
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan."]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$id = intval($input['id'] ?? ($_POST['id'] ?? 0));

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID kategori tidak valid."]);
    exit;
}

// Cek apakah kategori ada
$cek = $koneksi->prepare("SELECT id FROM kategori WHERE id = ?");
$cek->bind_param("i", $id);
$cek->execute();
if ($cek->get_result()->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Kategori tidak ditemukan."]);
    $cek->close();
    exit;
}
$cek->close();

// Hapus kategori
$stmt = $koneksi->prepare("DELETE FROM kategori WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        "status"  => "success",
        "message" => "Kategori berhasil dihapus."
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal menghapus kategori: " . $stmt->error
    ]);
}

$stmt->close();
$koneksi->close();
