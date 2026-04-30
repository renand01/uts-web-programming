<?php
/**
 * ============================================================
 * File: update_artikel.php
 * Deskripsi: Mengupdate data artikel berdasarkan ID.
 * Method: POST (FormData dengan file upload opsional)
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

// ============================================================
// Validasi Input
// ============================================================
$id          = intval($_POST['id'] ?? 0);
$id_penulis  = intval($_POST['id_penulis'] ?? 0);
$id_kategori = intval($_POST['id_kategori'] ?? 0);
$judul       = trim($_POST['judul'] ?? '');
$isi         = trim($_POST['isi'] ?? '');
$tanggal     = trim($_POST['tanggal_publikasi'] ?? '');

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "ID artikel tidak valid."]);
    exit;
}

if ($id_penulis <= 0 || $id_kategori <= 0 || empty($judul) || empty($isi)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Semua field wajib diisi."]);
    exit;
}

// Cek apakah artikel ada
$cek = $koneksi->prepare("SELECT id, gambar FROM artikel WHERE id = ?");
$cek->bind_param("i", $id);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Artikel tidak ditemukan."]);
    $cek->close();
    exit;
}

$artikel_lama = $result->fetch_assoc();
$cek->close();

// ============================================================
// Upload Gambar Baru (Jika Ada)
// ============================================================
$nama_gambar = $artikel_lama['gambar'];

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $_FILES['gambar']['type'];
    $file_size = $_FILES['gambar']['size'];
    $max_size  = 5 * 1024 * 1024;

    if (!in_array($file_type, $allowed_types)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Tipe file tidak diizinkan."]);
        exit;
    }

    if ($file_size > $max_size) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Ukuran file maksimal 5MB."]);
        exit;
    }

    $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $nama_gambar = 'artikel_' . time() . '_' . uniqid() . '.' . $ext;
    $upload_dir = 'uploads_artikel/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $nama_gambar)) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Gagal mengupload gambar."]);
        exit;
    }

    // Hapus gambar lama jika ada
    if (!empty($artikel_lama['gambar']) && file_exists($upload_dir . $artikel_lama['gambar'])) {
        unlink($upload_dir . $artikel_lama['gambar']);
    }
}

// ============================================================
// Update Database
// ============================================================
if (!empty($tanggal)) {
    $stmt = $koneksi->prepare("UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=?, tanggal_publikasi=? WHERE id=?");
    $stmt->bind_param("iissssi", $id_penulis, $id_kategori, $judul, $isi, $nama_gambar, $tanggal, $id);
} else {
    $stmt = $koneksi->prepare("UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?");
    $stmt->bind_param("iisssi", $id_penulis, $id_kategori, $judul, $isi, $nama_gambar, $id);
}

if ($stmt->execute()) {
    echo json_encode([
        "status"  => "success",
        "message" => "Artikel berhasil diperbarui."
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal memperbarui artikel: " . $stmt->error
    ]);
}

$stmt->close();
$koneksi->close();
