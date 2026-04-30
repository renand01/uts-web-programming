<?php
/**
 * ============================================================
 * File: ambil_satu_artikel.php
 * Deskripsi: Mengambil data satu artikel berdasarkan ID.
 * Method: GET
 * Parameter: id (via query string)
 * Response: JSON data artikel tunggal
 * ============================================================
 */

header('Content-Type: application/json');
require_once 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID artikel tidak valid."]);
    exit;
}

$stmt = $koneksi->prepare("SELECT 
    a.id, a.id_penulis, a.id_kategori, a.judul, a.isi, a.gambar, a.tanggal_publikasi,
    CONCAT(p.nama_depan, ' ', p.nama_belakang) AS nama_penulis,
    k.nama_kategori
    FROM artikel a
    LEFT JOIN penulis p ON a.id_penulis = p.id
    LEFT JOIN kategori k ON a.id_kategori = k.id
    WHERE a.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Artikel tidak ditemukan."]);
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
