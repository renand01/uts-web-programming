<?php
/**
 * ============================================================
 * File: ambil_penulis.php
 * Deskripsi: Mengambil semua data penulis dari database.
 * Method: GET
 * Response: JSON array berisi data penulis
 * ============================================================
 */

header('Content-Type: application/json');
require_once 'koneksi.php';

// Query untuk mengambil semua penulis, diurutkan berdasarkan ID terbaru
$query = "SELECT id, nama_depan, nama_belakang, user_name, password, foto, created_at FROM penulis ORDER BY id DESC";
$result = $koneksi->query($query);

// Cek apakah query berhasil
if (!$result) {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal mengambil data penulis: " . $koneksi->error
    ]);
    exit;
}

// Kumpulkan data ke dalam array
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Kirim response sukses
echo json_encode([
    "status" => "success",
    "data"   => $data
]);

$koneksi->close();
