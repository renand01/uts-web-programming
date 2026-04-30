<?php
/**
 * ============================================================
 * File: ambil_satu_penulis.php
 * Deskripsi: Mengambil data satu penulis berdasarkan ID.
 * Method: GET
 * Parameter: id (via query string)
 * Response: JSON data penulis tunggal
 * ============================================================
 */

header('Content-Type: application/json');
require_once 'koneksi.php';

// Validasi parameter ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        "status"  => "error",
        "message" => "ID penulis tidak valid."
    ]);
    exit;
}

// Query dengan prepared statement untuk keamanan
$stmt = $koneksi->prepare("SELECT id, nama_depan, nama_belakang, user_name, foto, created_at FROM penulis WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "status"  => "error",
        "message" => "Penulis dengan ID $id tidak ditemukan."
    ]);
    $stmt->close();
    exit;
}

$data = $result->fetch_assoc();

echo json_encode([
    "status" => "success",
    "data"   => $data
]);

$stmt->close();
$koneksi->close();
