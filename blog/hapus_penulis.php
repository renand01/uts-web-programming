<?php
/**
 * ============================================================
 * File: hapus_penulis.php
 * Deskripsi: Menghapus data penulis berdasarkan ID.
 * Method: POST
 * Parameter: id (via POST body)
 * Response: JSON status operasi
 * ============================================================
 */

header('Content-Type: application/json');
require_once 'koneksi.php';

// Pastikan method adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method tidak diizinkan."]);
    exit;
}

// Ambil data dari POST (bisa JSON atau form-data)
$input = json_decode(file_get_contents('php://input'), true);
$id = intval($input['id'] ?? ($_POST['id'] ?? 0));

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID penulis tidak valid."]);
    exit;
}

// Ambil data foto sebelum menghapus
$stmt = $koneksi->prepare("SELECT foto FROM penulis WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Penulis tidak ditemukan."]);
    $stmt->close();
    exit;
}

$penulis = $result->fetch_assoc();
$stmt->close();

// Hapus penulis dari database
$stmt = $koneksi->prepare("DELETE FROM penulis WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Hapus file foto jika ada
    if (!empty($penulis['foto'])) {
        $file_path = 'uploads_penulis/' . $penulis['foto'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    echo json_encode([
        "status"  => "success",
        "message" => "Penulis berhasil dihapus."
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal menghapus penulis: " . $stmt->error
    ]);
}

$stmt->close();
$koneksi->close();
