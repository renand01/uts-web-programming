<?php
/**
 * ============================================================
 * File: hapus_artikel.php
 * Deskripsi: Menghapus data artikel berdasarkan ID.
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
    echo json_encode(["status" => "error", "message" => "ID artikel tidak valid."]);
    exit;
}

// Ambil data gambar sebelum menghapus
$stmt = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Artikel tidak ditemukan."]);
    $stmt->close();
    exit;
}

$artikel = $result->fetch_assoc();
$stmt->close();

// Hapus artikel dari database
$stmt = $koneksi->prepare("DELETE FROM artikel WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Hapus file gambar jika ada
    if (!empty($artikel['gambar'])) {
        $file_path = 'uploads_artikel/' . $artikel['gambar'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    echo json_encode([
        "status"  => "success",
        "message" => "Artikel berhasil dihapus."
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal menghapus artikel: " . $stmt->error
    ]);
}

$stmt->close();
$koneksi->close();
