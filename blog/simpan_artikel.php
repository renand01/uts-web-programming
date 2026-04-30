<?php
/**
 * ============================================================
 * File: simpan_artikel.php
 * Deskripsi: Menyimpan data artikel baru ke database.
 * Method: POST (FormData dengan file upload)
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
$id_penulis  = intval($_POST['id_penulis'] ?? 0);
$id_kategori = intval($_POST['id_kategori'] ?? 0);
$judul       = trim($_POST['judul'] ?? '');
$isi         = trim($_POST['isi'] ?? '');
$tanggal     = trim($_POST['tanggal_publikasi'] ?? date('Y-m-d H:i:s'));

if ($id_penulis <= 0 || $id_kategori <= 0 || empty($judul) || empty($isi)) {
    http_response_code(400);
    echo json_encode([
        "status"  => "error",
        "message" => "Semua field wajib diisi (penulis, kategori, judul, isi)."
    ]);
    exit;
}

// Validasi FK: Cek apakah penulis ada
$cek = $koneksi->prepare("SELECT id FROM penulis WHERE id = ?");
$cek->bind_param("i", $id_penulis);
$cek->execute();
if ($cek->get_result()->num_rows === 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Penulis tidak ditemukan."]);
    $cek->close();
    exit;
}
$cek->close();

// Validasi FK: Cek apakah kategori ada
$cek = $koneksi->prepare("SELECT id FROM kategori WHERE id = ?");
$cek->bind_param("i", $id_kategori);
$cek->execute();
if ($cek->get_result()->num_rows === 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Kategori tidak ditemukan."]);
    $cek->close();
    exit;
}
$cek->close();

// ============================================================
// Upload Gambar (Opsional)
// ============================================================
$nama_gambar = null;

if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $_FILES['gambar']['type'];
    $file_size = $_FILES['gambar']['size'];
    $max_size  = 5 * 1024 * 1024; // 5MB untuk gambar artikel

    if (!in_array($file_type, $allowed_types)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Tipe file tidak diizinkan. Gunakan JPG, PNG, GIF, atau WebP."]);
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
}

// ============================================================
// Simpan ke Database
// ============================================================
$stmt = $koneksi->prepare("INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, tanggal_publikasi) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iissss", $id_penulis, $id_kategori, $judul, $isi, $nama_gambar, $tanggal);

if ($stmt->execute()) {
    echo json_encode([
        "status"  => "success",
        "message" => "Artikel berhasil ditambahkan.",
        "id"      => $stmt->insert_id
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "status"  => "error",
        "message" => "Gagal menyimpan artikel: " . $stmt->error
    ]);
}

$stmt->close();
$koneksi->close();
